<?php
/** app/pages/profile.php */
$uid = Auth::id();
$member = Database::one("SELECT * FROM members WHERE user_id = ? LIMIT 1", [$uid]);
if (!$member) { Auth::logout(); redirect('/register'); }
$memberId = (int) $member['id'];
$currentYear = (int)date('Y');

$photoError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? 'save_profile';

    /* ═══ CHANGE PASSWORD ═══ */
    if ($action === 'change_password') {
        $v = new Validator($_POST);
        $v->required('new_password', 'New password')->min('new_password', 8, 'New password')
          ->matches('confirm_password', 'new_password', 'Password confirmation');

        $current = (string)($_POST['current_password'] ?? '');
        $new     = (string)($_POST['new_password']     ?? '');
        $u       = Database::one("SELECT password_hash FROM users WHERE id = ? LIMIT 1", [$uid]);

        if (!$u || !password_verify($current, $u['password_hash'])) {
            flash('error', 'Your current password is incorrect.');
            redirect('/profile?tab=account');
        }
        if ($new === $current) {
            $v->required('new_password', 'New password'); // trigger fails
            $errors = $v->errors();
            $errors['new_password'] = 'New password must be different from the current one.';
            flash('error', reset($errors));
            redirect('/profile?tab=account');
        }
        if (!preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) {
            flash('error', 'Password must contain at least one letter and one number.');
            redirect('/profile?tab=account');
        }
        if ($v->fails()) {
            flash('error', reset($v->errors()));
            redirect('/profile?tab=account');
        }

        DB::pdo()->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
            ->execute([password_hash($new, PASSWORD_BCRYPT), $uid]);

        Database::insert('audit_logs', [
            'user_id'=>$uid, 'action'=>'password_change',
            'entity'=>'users', 'entity_id'=>$uid,
            'ip_address'=>$_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        session_regenerate_id(true);
        flash('success', 'Your password has been changed.');
        redirect('/profile?tab=account');
    }

    /* ═══ UPDATE PRIVACY ═══ */
    if ($action === 'update_privacy') {
        DB::pdo()->prepare("
            UPDATE members
               SET privacy_phone   = ?, privacy_email   = ?, privacy_employ  = ?,
                   privacy_address = ?, directory_optin = ?
             WHERE id = ?
        ")->execute([
            isset($_POST['privacy_phone'])   ? 1 : 0,
            isset($_POST['privacy_email'])   ? 1 : 0,
            isset($_POST['privacy_employ'])  ? 1 : 0,
            isset($_POST['privacy_address']) ? 1 : 0,
            isset($_POST['directory_optin']) ? 1 : 0,
            $memberId,
        ]);

        Database::insert('audit_logs', [
            'user_id'=>$uid, 'action'=>'privacy_update',
            'entity'=>'members', 'entity_id'=>$memberId,
            'ip_address'=>$_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash('success', 'Privacy settings updated.');
        redirect('/profile?tab=account');
    }

    /* ═══ UPDATE EMAIL / PHONE ═══ */
    if ($action === 'update_account_contact') {
        $v = new Validator($_POST);
        $v->required('account_email', 'Email')->email('account_email');

        $newEmail = strtolower(trim($_POST['account_email'] ?? ''));
        $newPhone = preg_replace('/\s+/', '', $_POST['account_phone'] ?? '');
        $errors = [];

        if (!$v->fails() && Database::value("SELECT 1 FROM users WHERE email = ? AND id <> ? LIMIT 1", [$newEmail, $uid])) {
             $errors['account_email'] = 'That email is already in use.';
        }

        if ($newPhone !== '' && !preg_match('/^(\+?251|0)?[79]\d{8}$/', $newPhone)) {
            $errors['account_phone'] = 'Invalid Ethiopian phone number.';
        } elseif ($newPhone !== '' && Database::value("SELECT 1 FROM users WHERE phone = ? AND id <> ? LIMIT 1", [$newPhone, $uid])) {
            $errors['account_phone'] = 'That phone is already in use.';
        }

        $allErrors = array_merge($v->errors(), $errors);

        if (!empty($allErrors)) {
            flash('error', reset($allErrors));
            redirect('/profile?tab=account');
        }

        DB::pdo()->prepare("UPDATE users SET email = ?, phone = ?, email_verified = 0 WHERE id = ?")
            ->execute([$newEmail, $newPhone ?: null, $uid]);

        Database::insert('audit_logs', [
            'user_id'=>$uid, 'action'=>'account_contact_update',
            'entity'=>'users', 'entity_id'=>$uid,
            'ip_address'=>$_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash('success', 'Contact information updated.');
        redirect('/profile?tab=account');
    }

    /* ═══ DEFAULT: PROFILE SAVE ═══ */
    keep_old($_POST);

    /* ───── 1. General Validations (Flat Fields) ───── */
    $v = new Validator($_POST);
    $v->max('region', 100)->max('zone', 100)->max('woreda', 100)->max('town', 100)
      ->max('p_school', 150)->max('p_region', 100)->max('p_town', 100)
      ->max('s_section', 50)->max('s_student_id', 50)
      ->max('c_country', 100)->max('c_city', 100)->max('c_address', 255)
      ->email('c_alt_email')->max('c_social', 255);

    /* ───── 2. Strict Year & Array Validations ───── */
    $arrayErrors = [];

    // Helper to validate years
    $checkYear = function($year, $label) use ($currentYear, &$arrayErrors) {
        if (!empty($year)) {
            if (!ctype_digit((string)$year)) {
                $arrayErrors[] = "$label must be a valid number.";
            } elseif ((int)$year > $currentYear) {
                $arrayErrors[] = "$label cannot be greater than $currentYear.";
            } elseif ((int)$year < 1900) {
                $arrayErrors[] = "$label seems too old (before 1900).";
            }
        }
    };

    // Primary
    $checkYear($_POST['p_start'] ?? '', 'Primary start year');
    $checkYear($_POST['p_end'] ?? '', 'Primary end year');
    if (!empty($_POST['p_start']) && !empty($_POST['p_end']) && $_POST['p_start'] > $_POST['p_end']) {
        $arrayErrors[] = "Primary end year cannot be before the start year.";
    }

    // Secondary
    $checkYear($_POST['s_join'] ?? '', 'Join year');
    $checkYear($_POST['s_grad'] ?? '', 'Graduation year');
    $checkYear($_POST['s_batch'] ?? '', 'Batch year');
    if (!empty($_POST['s_join']) && !empty($_POST['s_grad']) && $_POST['s_join'] > $_POST['s_grad']) {
        $arrayErrors[] = "Graduation year cannot be before join year.";
    }

    // Higher Education Loop
    $inst = $_POST['h_institution'] ?? [];
    $hst  = $_POST['h_start'] ?? [];
    $hen  = $_POST['h_end'] ?? [];
    foreach ($inst as $i => $val) {
        if (mb_strlen($val) > 150) $arrayErrors[] = "Higher Ed institution name is too long.";
        $checkYear($hst[$i] ?? '', 'Higher Ed start year');
        $checkYear($hen[$i] ?? '', 'Higher Ed end year');
        if (!empty($hst[$i]) && !empty($hen[$i]) && $hst[$i] > $hen[$i]) {
            $arrayErrors[] = "Higher Ed end year cannot be before start year.";
        }
    }

    // Employment Loop
    $org = $_POST['e_organization'] ?? [];
    $est = $_POST['e_start'] ?? [];
    $een = $_POST['e_end'] ?? [];
    foreach ($org as $i => $val) {
        if (mb_strlen($val) > 150) $arrayErrors[] = "Employment organization name is too long.";
        $checkYear($est[$i] ?? '', 'Employment start year');
        $checkYear($een[$i] ?? '', 'Employment end year');
        if (!empty($est[$i]) && !empty($een[$i]) && $est[$i] > $een[$i] && empty($_POST['e_current'][$i])) {
            $arrayErrors[] = "Employment end year cannot be before start year.";
        }
    }

    // Merge all errors
    $allErrors = array_merge($v->errors(), $arrayErrors);

    if (!empty($allErrors)) {
        flash('error', reset($allErrors));
        redirect('/profile');
    }

    /* ───── 3. Handle photo upload ───── */
    $photoNew = null;
    $photoDel = !empty($_POST['remove_photo']);

    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowedMime = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $tmp  = $_FILES['photo']['tmp_name'];
        $size = (int) $_FILES['photo']['size'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $tmp) ?: '';
        finfo_close($finfo);

        if (!isset($allowedMime[$mime])) {
            $photoError = 'Only JPG, PNG or WebP images are allowed.';
        } elseif ($size > 2 * 1024 * 1024) {
            $photoError = 'Photo must be smaller than 2 MB.';
        } elseif (!@getimagesize($tmp)) {
            $photoError = 'The uploaded file is not a valid image.';
        } else {
            $ext      = $allowedMime[$mime];
            $filename = 'member_' . $memberId . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $destDir  = STORAGE_PATH . '/uploads/photos';
            $dest     = $destDir . '/' . $filename;

            if (!is_dir($destDir)) @mkdir($destDir, 0775, true);

            if (move_uploaded_file($tmp, $dest)) {
                $photoNew = $filename;
            } else {
                $photoError = 'Could not save the photo. Please try again.';
            }
        }

        if ($photoError) flash('error', $photoError);
    } elseif (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $msg = match ($_FILES['photo']['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Photo exceeds the upload limit.',
            UPLOAD_ERR_PARTIAL                        => 'Photo upload was interrupted.',
            default                                   => 'Photo upload failed.',
        };
        flash('error', $msg);
    }

    /* ───── 4. Save all profile sections in one transaction ───── */
    $pdo = DB::pdo();
    $pdo->beginTransaction();
    try {
        /* BIRTH */
        $pdo->prepare("INSERT INTO birth_place (member_id, region, zone, woreda, town)
                       VALUES (?,?,?,?,?)
                       ON DUPLICATE KEY UPDATE region=VALUES(region), zone=VALUES(zone),
                                               woreda=VALUES(woreda), town=VALUES(town)")
            ->execute([$memberId, trim($_POST['region']??''), trim($_POST['zone']??''),
                      trim($_POST['woreda']??''), trim($_POST['town']??'')]);

        /* PRIMARY */
        $pdo->prepare("DELETE FROM primary_education WHERE member_id = ?")->execute([$memberId]);
        if (!empty($_POST['p_school'])) {
            Database::insert('primary_education', [
                'member_id'=>$memberId,'school_name'=>trim($_POST['p_school']),
                'region'=>trim($_POST['p_region']??''),'town'=>trim($_POST['p_town']??''),
                'start_year'=>($_POST['p_start']??'') !== '' ? (int)$_POST['p_start'] : null,
                'end_year'  =>($_POST['p_end']  ??'') !== '' ? (int)$_POST['p_end']   : null,
            ]);
        }

        /* SECONDARY */
        $existsSecondary = Database::value("SELECT id FROM secondary_education WHERE member_id = ? LIMIT 1", [$memberId]);
        if ($existsSecondary) {
            $pdo->prepare("UPDATE secondary_education 
                SET join_year = ?, graduation_year = ?, batch_year = ?, stream = ?, section = ?, student_id = ?
                WHERE member_id = ?")
                ->execute([
                    ($_POST['s_join'] ?? '') !== '' ? (int)$_POST['s_join'] : null,
                    ($_POST['s_grad'] ?? '') !== '' ? (int)$_POST['s_grad'] : null,
                    ($_POST['s_batch'] ?? '') !== '' ? (int)$_POST['s_batch'] : null,
                    $_POST['s_stream'] ?? null,
                    trim($_POST['s_section'] ?? ''),
                    trim($_POST['s_student_id'] ?? ''),
                    $memberId
                ]);
        } else {
            if (!empty($_POST['s_join']) || !empty($_POST['s_batch'])) {
                Database::insert('secondary_education', [
                    'member_id'       => $memberId,
                    'school_name'     => 'Deder High School',
                    'join_year'       => ($_POST['s_join'] ?? '') !== '' ? (int)$_POST['s_join'] : null,
                    'graduation_year' => ($_POST['s_grad'] ?? '') !== '' ? (int)$_POST['s_grad'] : null,
                    'batch_year'      => ($_POST['s_batch'] ?? '') !== '' ? (int)$_POST['s_batch'] : null,
                    'stream'          => $_POST['s_stream'] ?? null,
                    'section'         => trim($_POST['s_section'] ?? ''),
                    'student_id'      => trim($_POST['s_student_id'] ?? ''),
                ]);
            }
        }

        /* HIGHER ED */
        $pdo->prepare("DELETE FROM higher_education WHERE member_id = ?")->execute([$memberId]);
        $fld  = $_POST['h_field'] ?? [];
        $lvl  = $_POST['h_level'] ?? [];
        $spc  = $_POST['h_specialization'] ?? [];
        $lic  = $_POST['h_license'] ?? [];
        $instCountry = $_POST['h_country'] ?? [];
        
        foreach ($inst as $i => $val) {
            if (empty($val) || empty($lvl[$i])) continue;
            Database::insert('higher_education', [
                'member_id'           => $memberId,
                'institution'         => trim($val),
                'institution_country' => trim($instCountry[$i] ?? '') ?: null,
                'field'               => trim($fld[$i] ?? ''),
                'specialization'      => trim($spc[$i] ?? '') ?: null,
                'license_no'          => trim($lic[$i] ?? '') ?: null,
                'level'               => $lvl[$i],
                'start_year'          => !empty($hst[$i]) ? (int)$hst[$i] : null,
                'end_year'            => !empty($hen[$i]) ? (int)$hen[$i] : null,
            ]);
        }

        /* EMPLOYMENT */
        $pdo->prepare("DELETE FROM employment WHERE member_id = ?")->execute([$memberId]);
        $pos=$_POST['e_position']??[]; $sec=$_POST['e_sector']??[];
        $cn =$_POST['e_country']??[];  $ct =$_POST['e_city']??[]; 
        $cur=$_POST['e_current']??[];
        
        foreach ($org as $i => $val) {
            if (empty($val) || empty($pos[$i])) continue;
            Database::insert('employment', [
                'member_id'=>$memberId,
                'organization'=>trim($val),
                'position'=>trim($pos[$i]),
                'sector'=>trim($sec[$i]??''),
                'country'=>trim($cn[$i]??''),
                'city'=>trim($ct[$i]??''),
                'start_year'=>!empty($est[$i]) ? (int)$est[$i] : null,
                'end_year'  =>!empty($een[$i]) && !isset($cur[$i]) ? (int)$een[$i] : null,
                'is_current'=>isset($cur[$i]) ? 1 : 0,
            ]);
        }

        /* CONTACTS */
        $altDial  = preg_replace('/\D+/', '', $_POST['c_alt_dial'] ?? '');
        $altLocal = preg_replace('/\D+/', '', $_POST['c_alt_phone_local'] ?? '');
        $altPhone = ($altDial !== '' && $altLocal !== '')
                    ? '+' . $altDial . ltrim($altLocal, '0')
                    : trim($_POST['c_alt_phone'] ?? '');

        $pdo->prepare("INSERT INTO contacts (member_id, country, city, address, alt_phone, alt_email, social_link)
                       VALUES (?,?,?,?,?,?,?)
                       ON DUPLICATE KEY UPDATE country=VALUES(country), city=VALUES(city),
                                               address=VALUES(address), alt_phone=VALUES(alt_phone),
                                               alt_email=VALUES(alt_email), social_link=VALUES(social_link)")
            ->execute([$memberId, trim($_POST['c_country']??''), trim($_POST['c_city']??''),
                      trim($_POST['c_address']??''), $altPhone ?: null,
                      trim($_POST['c_alt_email']??''), trim($_POST['c_social']??'')]);

        /* PHOTO */
        if ($photoNew) {
            if (!empty($member['photo']) && $member['photo'] !== $photoNew) {
                @unlink(STORAGE_PATH . '/uploads/photos/' . $member['photo']);
            }
            $pdo->prepare("UPDATE members SET photo = ? WHERE id = ?")->execute([$photoNew, $memberId]);
        } elseif ($photoDel) {
            if (!empty($member['photo'])) {
                @unlink(STORAGE_PATH . '/uploads/photos/' . $member['photo']);
            }
            $pdo->prepare("UPDATE members SET photo = NULL WHERE id = ?")->execute([$memberId]);
        }

        Database::insert('audit_logs', [
            'user_id'=>$uid,'action'=>'profile_update','entity'=>'members',
            'entity_id'=>$memberId,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
        ]);

        $pdo->commit();
        clear_old();

        $next = $_POST['next'] ?? 'dashboard';
        $prog = profile_progress($memberId);

        if ($next === 'done' || $next === 'dashboard' || $prog['percent'] === 100) {
            flash('success', 'Profile saved. ' . ($prog['percent'] === 100 ? 'Your profile is complete! 🎉' : ''));
            redirect('/dashboard');
        } else {
            flash('success', 'Saved. Continue with the next section.');
            redirect('/profile?tab=' . urlencode($next));
        }

    } catch (Throwable $e) {
        $pdo->rollBack();
        if ($photoNew) @unlink(STORAGE_PATH . '/uploads/photos/' . $photoNew);
        if (APP_DEBUG) error_log('[profile] ' . $e->getMessage());
        flash('error', APP_DEBUG ? $e->getMessage() : 'Could not save profile.');
        redirect('/profile');
    }
}

/* ─────── LOAD for GET ─────── */
$birth     = Database::one("SELECT * FROM birth_place         WHERE member_id = ?", [$memberId]) ?? [];
$primary   = Database::one("SELECT * FROM primary_education   WHERE member_id = ? LIMIT 1", [$memberId]) ?? [];
$secondary = Database::one("SELECT * FROM secondary_education WHERE member_id = ? LIMIT 1", [$memberId]) ?? [];

// Fetch ALL Higher Ed degrees
$higherList= Database::all ("SELECT * FROM higher_education    WHERE member_id = ? ORDER BY end_year DESC, start_year DESC", [$memberId]);

$employList= Database::all ("SELECT * FROM employment          WHERE member_id = ? ORDER BY is_current DESC, start_year DESC", [$memberId]);
$contact   = Database::one("SELECT * FROM contacts            WHERE member_id = ?", [$memberId]) ?? [];
$progress  = profile_progress($memberId);

$validTabs   = ['birth','primary','secondary','higher','employ','contact'];
$requested   = $_GET['tab'] ?? '';
$showAccount = ($requested === 'account');
$activeTab   = in_array($requested, $validTabs, true) ? $requested : $progress['next'];

View::render('pages/profile', [
    'title'       => 'My Profile',
    'member'      => $member,
    'birth'       => $birth,
    'primary'     => $primary,
    'secondary'   => $secondary,
    'higherList'  => $higherList, 
    'employList'  => $employList,
    'contact'     => $contact,
    'progress'    => $progress,
    'activeTab'   => $activeTab,
    'showAccount' => $showAccount,
]);