<?php
/** app/pages/admin_users.php */
require_role('super_admin');

$uid       = Auth::id();
$myUserId  = $uid;

/* Country dial map — kept in sync with the view. */
$COUNTRY_DIALS = [
    'ET'=>'251','ER'=>'291','DJ'=>'253','SO'=>'252','SS'=>'211','SD'=>'249','KE'=>'254',
    'UG'=>'256','TZ'=>'255','RW'=>'250','BI'=>'257','EG'=>'20','SA'=>'966','AE'=>'971',
    'QA'=>'974','KW'=>'965','BH'=>'973','OM'=>'968','JO'=>'962','LB'=>'961','IL'=>'972',
    'TR'=>'90','YE'=>'967','ZA'=>'27','NG'=>'234','GH'=>'233','US'=>'1','CA'=>'1',
    'GB'=>'44','IE'=>'353','DE'=>'49','FR'=>'33','IT'=>'39','ES'=>'34','NL'=>'31',
    'BE'=>'32','SE'=>'46','NO'=>'47','DK'=>'45','FI'=>'358','CH'=>'41','AT'=>'43',
    'PT'=>'351','GR'=>'30','PL'=>'48','RU'=>'7','UA'=>'380','IN'=>'91','PK'=>'92',
    'BD'=>'880','CN'=>'86','JP'=>'81','KR'=>'82','AU'=>'61','NZ'=>'64','BR'=>'55',
    'AR'=>'54','MX'=>'52','OTHER'=>'0',
];

// ═══════════════════════════════════════════════════════════
// POST ACTIONS
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    /* ══════════════════════════════════════════════════════
       CREATE NEW USER — mirrors register.php
       ══════════════════════════════════════════════════════ */
    if ($action === 'create_user') {
        $errors = [];
        $old    = $_POST;

        $v = new Validator($_POST);
        $v->required('first_name','First name')->max('first_name', 60)
          ->required('father_name','Father name')->max('father_name', 60)
          ->max('grandfather_name', 60)
          ->required('sex','Sex')->in('sex', ['M','F'])
          ->required('dob','Date of birth')->date('dob')
          ->required('email','Email')->email('email')->unique('email', 'users', 'email')
          ->required('password','Password')->min('password', 8, 'Password')
          ->matches('password_confirm', 'password', 'Password confirmation')
          ->required('batch_year','Batch year');

        // Role — admin may set any role, defaults to member
        $role = $_POST['role'] ?? 'member';
        if (!in_array($role, ['member','work_manager','accountant','board','super_admin'], true)) {
            $role = 'member';
        }

        // ── Phone assembly (identical to register.php) ───
        $countryCode = strtoupper(trim($_POST['phone_country'] ?? 'ET'));
        $localPhone  = preg_replace('/\D+/', '', $_POST['phone_local'] ?? '');
        $customDial  = preg_replace('/\D+/', '', $_POST['phone_dial_custom'] ?? '');

        if ($countryCode === 'OTHER') {
            $dial = $customDial;
            if ($dial === '') {
                $errors['phone'] = 'Please enter the country dial code.';
            }
        } elseif (isset($COUNTRY_DIALS[$countryCode])) {
            $dial = $COUNTRY_DIALS[$countryCode];
        } else {
            $dial = '';
            $errors['phone'] = 'Invalid country.';
        }

        if ($dial !== '' && $localPhone !== '') {
            $localLen = strlen($localPhone);
            $totalLen = strlen($dial) + $localLen;

            if ($localLen < 6 || $localLen > 14) {
                $errors['phone'] = 'Phone must be 6–14 digits.';
            } elseif ($totalLen > 15) {
                $errors['phone'] = 'Full phone number is too long (max 15 digits).';
            } else {
                $localPhone = ltrim($localPhone, '0');
                if ($dial === '251' && !preg_match('/^[1-9]\d{6,13}$/', $localPhone)) {
                    $errors['phone'] = 'Invalid Ethiopian phone number.';
                }
            }
        }

        $fullPhone = ($dial !== '' && $localPhone !== '') ? '+' . $dial . $localPhone : '';

        if ($fullPhone === '' && !isset($errors['phone'])) {
            $errors['phone'] = 'Phone number is required.';
        } elseif ($fullPhone !== '' && !isset($errors['phone'])) {
            if (Database::value("SELECT 1 FROM users WHERE phone = ? LIMIT 1", [$fullPhone])) {
                $errors['phone'] = 'This phone number is already registered.';
            }
        }

        // Consent required (admin is creating on behalf; consent still logged)
        if (empty($_POST['consent'])) {
            $errors['consent'] = 'Consent checkbox is required.';
        }

        // Merge validator + our errors
        $errors = array_merge($v->errors(), $errors);

        if (empty($errors)) {
            $pdo = DB::pdo();
            $pdo->beginTransaction();
            try {
                $email = strtolower(trim($_POST['email']));
                $hash  = password_hash($_POST['password'], PASSWORD_BCRYPT);

                $userId = Database::insert('users', [
                    'email'         => $email,
                    'phone'         => $fullPhone,
                    'password_hash' => $hash,
                    'role'          => $role,
                    'status'        => 'active',
                    'email_verified'=> 0,
                ]);

                $memberId = Database::insert('members', [
                    'user_id'         => $userId,
                    'first_name'      => trim($_POST['first_name']),
                    'father_name'     => trim($_POST['father_name']),
                    'grandfather_name'=> trim($_POST['grandfather_name'] ?? ''),
                    'sex'             => $_POST['sex'],
                    'dob'             => $_POST['dob'],
                ]);

                Database::insert('secondary_education', [
                    'member_id'   => $memberId,
                    'school_name' => 'Deder High School',
                    'batch_year'  => (int)$_POST['batch_year'],
                ]);

                Database::insert('consents', [
                    'member_id'      => $memberId,
                    'purpose'        => 'membership, directory, communication',
                    'policy_version' => '1.0',
                    'granted'        => 1,
                ]);

                Database::insert('audit_logs', [
                    'user_id'    => $myUserId,
                    'action'     => 'user_created_by_admin',
                    'entity'     => 'users',
                    'entity_id'  => $userId,
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                ]);

                $pdo->commit();

                flash('success', sprintf(
                    'User %s created as %s.',
                    $email,
                    ucwords(str_replace('_', ' ', $role))
                ));
            } catch (Throwable $e) {
                $pdo->rollBack();
                if (APP_DEBUG) error_log('[admin create user] ' . $e->getMessage());
                flash('error', APP_DEBUG ? $e->getMessage() : 'Could not create user.');
            }
            redirect('/admin/users');
        }

        // Validation failed — keep errors + old input in session, reopen modal
        keep_old($old);
        $_SESSION['_create_user_errors'] = $errors;
        flash('error', 'Please fix the highlighted fields.' . ' ' . reset($errors));
        redirect('/admin/users?modal=create');
    }

    /* ══════════════════════════════════════════════════════
       OTHER ACTIONS — need a target user
       ══════════════════════════════════════════════════════ */
    $target = (int)($_POST['user_id'] ?? 0);

    $targetUser = Database::one("SELECT * FROM users WHERE id = ? LIMIT 1", [$target]);
    if (!$targetUser) {
        flash('error', 'User not found.');
        redirect('/admin/users');
    }

    switch ($action) {

        case 'change_role':
            $newRole = $_POST['role'] ?? '';
            $allowed = ['member','work_manager','accountant','board','super_admin'];

            if (!in_array($newRole, $allowed, true)) {
                flash('error', 'Invalid role.');
                break;
            }
            if ($target === $myUserId && $newRole !== 'super_admin') {
                flash('error', 'You cannot remove your own Super Admin access.');
                break;
            }
            if ($targetUser['role'] === $newRole) {
                flash('error', 'User already has that role.');
                break;
            }

            DB::pdo()->prepare("UPDATE users SET role = ? WHERE id = ?")
                ->execute([$newRole, $target]);

            Database::insert('audit_logs', [
                'user_id'    => $myUserId,
                'action'     => 'user_role_change',
                'entity'     => 'users',
                'entity_id'  => $target,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            flash('success', sprintf(
                'Role of %s changed to %s.',
                $targetUser['email'],
                ucwords(str_replace('_', ' ', $newRole))
            ));
            break;

        case 'set_status':
            $newStatus = $_POST['status'] ?? '';
            if (!in_array($newStatus, ['active','suspended','pending'], true)) {
                flash('error', 'Invalid status.');
                break;
            }
            if ($target === $myUserId && $newStatus !== 'active') {
                flash('error', 'You cannot suspend your own account.');
                break;
            }

            DB::pdo()->prepare("UPDATE users SET status = ? WHERE id = ?")
                ->execute([$newStatus, $target]);

            Database::insert('audit_logs', [
                'user_id'    => $myUserId,
                'action'     => 'user_status_change',
                'entity'     => 'users',
                'entity_id'  => $target,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            flash('success', sprintf(
                'Account %s is now %s.',
                $targetUser['email'],
                $newStatus
            ));
            break;

        case 'reset_password':
            $newPass = trim($_POST['new_password'] ?? '');
            if (mb_strlen($newPass) < 8) {
                flash('error', 'Password must be at least 8 characters.');
                break;
            }
            $hash = password_hash($newPass, PASSWORD_BCRYPT);
            DB::pdo()->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
                ->execute([$hash, $target]);

            Database::insert('audit_logs', [
                'user_id'    => $myUserId,
                'action'     => 'user_password_reset',
                'entity'     => 'users',
                'entity_id'  => $target,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            flash('success', 'Password reset for ' . $targetUser['email'] . '.');
            break;

        case 'verify_email':
            DB::pdo()->prepare("UPDATE users SET email_verified = 1 WHERE id = ?")
                ->execute([$target]);
            Database::insert('audit_logs', [
                'user_id'    => $myUserId,
                'action'     => 'user_email_verify',
                'entity'     => 'users',
                'entity_id'  => $target,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
            flash('success', 'Email verified for ' . $targetUser['email'] . '.');
            break;

        default:
            flash('error', 'Unknown action.');
    }

    redirect('/admin/users' . ($_POST['return_qs'] ?? ''));
}

// ═══════════════════════════════════════════════════════════
// GET — LIST, FILTER, PAGINATE
// ═══════════════════════════════════════════════════════════
$q      = trim($_GET['q']      ?? '');
$role   = $_GET['role']   ?? '';
$status = $_GET['status'] ?? '';
$sort   = $_GET['sort']   ?? 'recent';
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['per'] ?? 25);
if (!in_array($perPage, [10,25,50,100], true)) $perPage = 25;

$where  = ['1=1'];
$params = [];

if ($q !== '') {
    $where[] = "(u.email LIKE ? OR u.phone LIKE ?
                 OR m.first_name LIKE ? OR m.father_name LIKE ?
                 OR m.membership_no LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like, $like, $like);
}
if ($role !== '')   { $where[] = "u.role = ?";   $params[] = $role; }
if ($status !== '') { $where[] = "u.status = ?"; $params[] = $status; }

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$orderBy = match ($sort) {
    'name_asc'  => "m.first_name ASC, m.father_name ASC",
    'name_desc' => "m.first_name DESC",
    'role'      => "FIELD(u.role,'super_admin','board','accountant','work_manager','member'), u.email ASC",
    'oldest'    => "u.created_at ASC",
    'login'     => "u.last_login DESC",
    default     => "u.created_at DESC",
};

$total = (int) Database::value("
    SELECT COUNT(*) FROM users u
      LEFT JOIN members m ON m.user_id = u.id
      $whereSQL", $params);

$offset = ($page - 1) * $perPage;
$users  = Database::all("
    SELECT u.id, u.email, u.phone, u.role, u.status, u.email_verified,
           u.last_login, u.created_at,
           m.id AS member_id,
           m.membership_no,
           m.first_name, m.father_name,
           m.photo,
           (SELECT s.batch_year FROM secondary_education s WHERE s.member_id = m.id LIMIT 1) AS batch_year
      FROM users u
      LEFT JOIN members m ON m.user_id = u.id
      $whereSQL
      ORDER BY $orderBy
      LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

$counts = Database::one("
    SELECT
      SUM(u.role='member')        AS n_member,
      SUM(u.role='work_manager')  AS n_work_manager,
      SUM(u.role='accountant')    AS n_accountant,
      SUM(u.role='board')         AS n_board,
      SUM(u.role='super_admin')   AS n_super_admin,
      SUM(u.status='active')      AS n_active,
      SUM(u.status='suspended')   AS n_suspended,
      SUM(u.status='pending')     AS n_pending,
      SUM(u.email_verified=0)     AS n_unverified,
      COUNT(*)                    AS n_total
    FROM users u");

// Pull pending create-user errors out of session (one-shot)
$createErrors = $_SESSION['_create_user_errors'] ?? [];
unset($_SESSION['_create_user_errors']);

View::render('pages/admin_users', [
    'title'        => 'User Management',
    'users'        => $users,
    'total'        => $total,
    'page'         => $page,
    'pages'        => $pages,
    'perPage'      => $perPage,
    'sort'         => $sort,
    'counts'       => $counts,
    'filters'      => ['q'=>$q, 'role'=>$role, 'status'=>$status],
    'me'           => $myUserId,
    'createErrors' => $createErrors,
    'reopenCreate' => ($_GET['modal'] ?? '') === 'create' || !empty($createErrors),
]);