<?php
/** app/pages/register.php */

if (Auth::check()) redirect('/dashboard');

$errors = [];
$old    = [];

/* ═══════════════════════════════════════════════════════════════
   Country dataset — used to validate the dial code and to
   rebuild the full phone number server-side.
   Keep in sync with the same list in the view's JavaScript.
   ═══════════════════════════════════════════════════════════════ */
$COUNTRY_DIALS = [
    'ET' => '251',  // Ethiopia (default)
    'ER' => '291',  // Eritrea
    'DJ' => '253',  // Djibouti
    'SO' => '252',  // Somalia
    'SS' => '211',  // South Sudan
    'SD' => '249',  // Sudan
    'KE' => '254',  // Kenya
    'UG' => '256',  // Uganda
    'TZ' => '255',  // Tanzania
    'RW' => '250',  // Rwanda
    'BI' => '257',  // Burundi
    'EG' => '20',   // Egypt
    'SA' => '966',  // Saudi Arabia
    'AE' => '971',  // UAE
    'QA' => '974',  // Qatar
    'KW' => '965',  // Kuwait
    'BH' => '973',  // Bahrain
    'OM' => '968',  // Oman
    'JO' => '962',  // Jordan
    'LB' => '961',  // Lebanon
    'IL' => '972',  // Israel
    'TR' => '90',   // Turkey
    'YE' => '967',  // Yemen
    'ZA' => '27',   // South Africa
    'NG' => '234',  // Nigeria
    'GH' => '233',  // Ghana
    'US' => '1',    // United States
    'CA' => '1',    // Canada
    'GB' => '44',   // United Kingdom
    'IE' => '353',  // Ireland
    'DE' => '49',   // Germany
    'FR' => '33',   // France
    'IT' => '39',   // Italy
    'ES' => '34',   // Spain
    'NL' => '31',   // Netherlands
    'BE' => '32',   // Belgium
    'SE' => '46',   // Sweden
    'NO' => '47',   // Norway
    'DK' => '45',   // Denmark
    'FI' => '358',  // Finland
    'CH' => '41',   // Switzerland
    'AT' => '43',   // Austria
    'PT' => '351',  // Portugal
    'GR' => '30',   // Greece
    'PL' => '48',   // Poland
    'RU' => '7',    // Russia
    'UA' => '380',  // Ukraine
    'IN' => '91',   // India
    'PK' => '92',   // Pakistan
    'BD' => '880',  // Bangladesh
    'CN' => '86',   // China
    'JP' => '81',   // Japan
    'KR' => '82',   // South Korea
    'AU' => '61',   // Australia
    'NZ' => '64',   // New Zealand
    'BR' => '55',   // Brazil
    'AR' => '54',   // Argentina
    'MX' => '52',   // Mexico
    'OTHER' => '0', // Fallback — user types their own dial code
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    keep_old($old);

    // ═══════════════════════════════════════════════════════════
    // VALIDATION
    // ═══════════════════════════════════════════════════════════
    $v = new Validator($_POST);
    
    $v->required('first_name', 'First name')->alpha('first_name', 'First name')->max('first_name', 60)
      ->required('father_name', 'Father name')->alpha('father_name', 'Father name')->max('father_name', 60)
      ->alpha('grandfather_name', 'Grandfather name')->max('grandfather_name', 60)
      ->required('sex', 'Sex')->in('sex', ['M', 'F'])
      ->required('dob', 'Date of birth')->date('dob')
      ->required('email', 'Email')->email('email')->unique('email', 'users', 'email')
      ->required('password', 'Password')->min('password', 8, 'Password')
      ->matches('password_confirm', 'password', 'Password confirmation')
      ->required('batch_year', 'Batch year')->numeric('batch_year', 'Batch year');

    /* ── Phone assembly ──────────────────────────────────── */
    $countryCode = strtoupper(trim($_POST['phone_country'] ?? 'ET'));
    $localPhone  = preg_replace('/\D+/', '', $_POST['phone_local'] ?? '');
    $customDial  = preg_replace('/\D+/', '', $_POST['phone_dial_custom'] ?? '');

    // Resolve dial code
    if ($countryCode === 'OTHER') {
        $dial = $customDial;
        if ($dial === '') {
            $errors['phone'] = 'Please enter your country dial code (e.g. 251 for Ethiopia).';
        }
    } elseif (isset($COUNTRY_DIALS[$countryCode])) {
        $dial = $COUNTRY_DIALS[$countryCode];
    } else {
        $dial = '';
        $errors['phone'] = 'Please choose a valid country.';
    }

    // Validate local number length (E.164-ish: total 7–15 digits, local part 6–14)
    if ($dial !== '' && $localPhone !== '') {
        $localLen = strlen($localPhone);
        $totalLen = strlen($dial) + $localLen;

        if ($localLen < 6 || $localLen > 14) {
            $errors['phone'] = 'Please enter a valid phone number (6–14 digits).';
        } elseif ($totalLen > 15) {
            $errors['phone'] = 'The full phone number is too long (max 15 digits).';
        } else {
            // Ethiopian local numbers should start with 9 or 7 (mobile) or 1-5 (landline).
            // Strip leading zero for storage.
            $localPhone = ltrim($localPhone, '0');

            // Basic sanity for ET
            if ($dial === '251' && !preg_match('/^[1-9]\d{6,13}$/', $localPhone)) {
                $errors['phone'] = 'Please enter a valid Ethiopian phone number.';
            }
        }
    }

    $fullPhone = $dial !== '' && $localPhone !== ''
        ? '+' . $dial . $localPhone
        : '';

    if ($fullPhone === '' && !isset($errors['phone'])) {
        $errors['phone'] = 'Phone number is required.';
    } elseif ($fullPhone !== '' && !isset($errors['phone'])) {
        // Uniqueness check
        if (Database::value("SELECT 1 FROM users WHERE phone = ? LIMIT 1", [$fullPhone])) {
            $errors['phone'] = 'This phone number is already registered.';
        }
    }

    /* ── Consent ─────────────────────────────────────────── */
    if (empty($_POST['consent'])) {
        $v->required('consent', 'Data-protection consent');
    }

    // Merge validator errors with our phone errors
    $errors = array_merge($v->errors(), $errors);

    // ═══════════════════════════════════════════════════════════
    // DATABASE INSERTION
    // ═══════════════════════════════════════════════════════════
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
                'role'          => 'member',
                'status'        => 'pending',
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
                'batch_year'  => (int) $_POST['batch_year'],
            ]);

            Database::insert('consents', [
                'member_id'      => $memberId,
                'purpose'        => 'membership, directory, communication',
                'policy_version' => '1.0',
                'granted'        => 1,
            ]);

            Database::insert('audit_logs', [
                'user_id'    => $userId,
                'action'     => 'register',
                'entity'     => 'users',
                'entity_id'  => $userId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            $pdo->commit();

            // AUTO-LOGIN — but the middleware will redirect to the pending page
            Auth::login([
                'id'     => $userId,
                'email'  => $email,
                'role'   => 'member',
                'name'   => trim($_POST['first_name']),
                'status' => 'pending',           // ⬅️ store status in session
            ]);

            clear_old();
            flash('success', 'Welcome, ' . trim($_POST['first_name']) . '! Your account is now under review.');
            redirect('/pending-approval');       // ⬅️ land on the waiting page, not the dashboard

        } catch (Throwable $e) {
            $pdo->rollBack();
            if (APP_DEBUG) error_log('[register] ' . $e->getMessage());
            $errors['_global'] = 'Registration failed. Please try again.';
        }
    }

    if ($errors) flash('error', reset($errors));
}

View::render('pages/register', [
    'title'  => 'Create Account',
    'errors' => $errors,
    'old'    => $old,
]);