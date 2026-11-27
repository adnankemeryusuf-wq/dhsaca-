<?php
/** Escape for HTML — use on EVERY output. */
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirect and stop. */
function redirect(string $to): never {
    header('Location: ' . base_url($to));
    exit;
}

/** Set a one-shot flash message. */
function flash(string $key, ?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['_flash'][$key] = $msg; return null; }
    $v = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $v;
}

/** Remember form input for redisplay after validation error. */
function old(string $key, mixed $default = ''): mixed {
    return $_SESSION['_old'][$key] ?? $default;
}

function keep_old(array $data): void {
    unset($data['password'], $data['password_confirm']);
    $_SESSION['_old'] = $data;
}

function clear_old(): void {
    unset($_SESSION['_old']);
}

/** JSON response helper. */
function json_out(mixed $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/** Encrypt sensitive fields with APP_KEY (AES-256-GCM). */
function encrypt_field(string $plain): string {
    $key = hex2bin(APP_KEY);
    $iv  = random_bytes(12);
    $ct  = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return base64_encode($iv . $tag . $ct);
}
function decrypt_field(string $blob): string {
    $raw = base64_decode($blob, true);
    $key = hex2bin(APP_KEY);
    $iv  = substr($raw, 0, 12);
    $tag = substr($raw, 12, 16);
    $ct  = substr($raw, 28);
    return openssl_decrypt($ct, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag) ?: '';
}

/**
 * Build a URL that respects the /dhsaca subfolder on XAMPP.
 *   url('/login')      → /dhsaca/login
 *   url('/register')   → /dhsaca/register
 *   url('/')           → /dhsaca/
 */
function base_url(string $path = '/'): string {
    static $base = null;
    if ($base === null) {
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $dir    = str_replace('\\', '/', dirname($script));
        $base   = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
    }
    return $base . '/' . ltrim($path, '/');
}

function url(string $path = '/'): string {
    return e(base_url($path));
}

function is_active(string $path): bool {
    $uri = $GLOBALS['current_uri'] ?? '/';
    if ($path === '/') return $uri === '/';
    return $uri === $path || str_starts_with($uri, $path . '/');
}

/**
 * Compute profile completion for a member.
 */
function profile_progress(int $memberId): array {
    $sections = [
        'birth'     => (bool) Database::value("SELECT 1 FROM birth_place         WHERE member_id = ?", [$memberId]),
        'primary'   => (bool) Database::value("SELECT 1 FROM primary_education   WHERE member_id = ? LIMIT 1", [$memberId]),
        'secondary' => (bool) Database::value("SELECT 1 FROM secondary_education WHERE member_id = ? AND join_year IS NOT NULL LIMIT 1", [$memberId]),
        'higher'    => (bool) Database::value("SELECT 1 FROM higher_education    WHERE member_id = ? LIMIT 1", [$memberId]),
        'employ'    => (bool) Database::value("SELECT 1 FROM employment          WHERE member_id = ? LIMIT 1", [$memberId]),
        'contact'   => (bool) Database::value("SELECT 1 FROM contacts            WHERE member_id = ?", [$memberId]),
    ];
    $total = count($sections);
    $done  = count(array_filter($sections));
    $next  = 'done';
    foreach ($sections as $k => $v) { if (!$v) { $next = $k; break; } }
    return [
        'sections' => $sections,
        'done'     => $done,
        'total'    => $total,
        'percent'  => (int) round($done / $total * 100),
        'next'     => $next,
    ];
}

/** Initials avatar fallback when no photo */
function initials(string $first, string $last = ''): string {
    $a = mb_substr(trim($first), 0, 1);
    $b = mb_substr(trim($last), 0, 1);
    return mb_strtoupper($a . $b) ?: '?';
}

/** Colour from a string — used for avatar background */
function avatar_color(string $seed): string {
    $palette = ['#0d3d7a','#198754','#c97a1a','#6f42c1','#d63384','#0dcaf0','#fd7e14'];
    return $palette[abs(crc32($seed)) % count($palette)];
}

/** Build a query string preserving current filters */
function qs(array $overrides = []): string {
    $q = array_merge($_GET, $overrides);
    $q = array_filter($q, fn($v) => $v !== '' && $v !== null);
    return $q ? '?' . http_build_query($q) : '';
}

/** Generate a unique receipt number */
function next_receipt_no(): string {
    $year = date('Y');
    $last = Database::value("SELECT receipt_no FROM payments
                              WHERE receipt_no LIKE ? ORDER BY id DESC LIMIT 1",
                              ["DHSACA-$year-%"]);
    $n = $last ? ((int) substr($last, -5)) + 1 : 1;
    return sprintf('DHSACA-%s-%05d', $year, $n);
}

/**
 * Generate the next unique membership card number for a given batch.
 *
 * Format: DHSACA-<batch>-<5-digit-sequence>
 * Example: DHSACA-2015-00001
 *
 * @param int $batch  Graduation/batch year (e.g. 2015)
 * @return string     A unique card number
 */
function next_membership_card_no(int $batch): string {
    if ($batch <= 0) {
        $batch = (int) date('Y');
    }

    $prefix = 'DHSACA-' . $batch . '-';

    $last = Database::value(
        "SELECT membership_card_no
           FROM members
          WHERE membership_card_no LIKE ?
          ORDER BY id DESC
          LIMIT 1",
        [$prefix . '%']
    );

    $seq = $last ? ((int) substr($last, -5)) + 1 : 1;

    return $prefix . sprintf('%05d', $seq);
}

/** Total paid for a specific dues schedule */
function dues_paid(int $memberId, int $scheduleId): float {
    return (float) Database::value(
        "SELECT COALESCE(SUM(amount),0) FROM payments
          WHERE member_id = ? AND dues_schedule_id = ? AND status = 'paid'",
        [$memberId, $scheduleId]);
}

/** Is the member caught up on dues for the current year? */
function dues_status(int $memberId): array {
    $schedule = Database::one("SELECT * FROM dues_schedule
                                WHERE is_active = 1 ORDER BY year DESC LIMIT 1");
    if (!$schedule) return ['status'=>'no-schedule','schedule'=>null,'paid'=>0,'due'=>0,'balance'=>0];
    $paid    = dues_paid($memberId, (int)$schedule['id']);
    $balance = max(0, (float)$schedule['amount'] - $paid);
    $overdue = $balance > 0 && strtotime($schedule['due_date']) < time();
    return [
        'status'   => $balance <= 0 ? 'paid' : ($overdue ? 'overdue' : 'pending'),
        'schedule' => $schedule,
        'paid'     => $paid,
        'due'      => (float)$schedule['amount'],
        'balance'  => $balance,
    ];
}

/** Recompute a campaign's raised_amount from payments */
function campaign_recompute(int $campaignId): void {
    $total = (float) Database::value(
        "SELECT COALESCE(SUM(amount),0) FROM payments
          WHERE campaign_id = ? AND status = 'paid'", [$campaignId]);
    DB::pdo()->prepare("UPDATE donation_campaigns SET raised_amount = ? WHERE id = ?")
        ->execute([$total, $campaignId]);
}

function payment_method_label(string $m): string {
    return [
        'cash'         => 'Cash',
        'bank'         => 'Bank transfer',
        'telebirr'     => 'Telebirr',
        'cbe_birr'     => 'CBE Birr',
        'chapa'        => 'Chapa',
        'stripe'       => 'Card',
    ][$m] ?? ucfirst($m);
}
function payment_status_class(string $s): string {
    return ['paid'=>'text-bg-success','pending'=>'text-bg-warning','failed'=>'text-bg-danger'][$s] ?? 'text-bg-secondary';
}

/** Format a number as ETB */
function etb(float|int|string $n, bool $decimals = true): string {
    return number_format((float)$n, $decimals ? 2 : 0) . ' ETB';
}

/** Send CSV headers and stream an array of associative rows */
function csv_download(string $filename, array $rows): never {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');

    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");

    if (!empty($rows)) {
        fputcsv($out, array_keys($rows[0]));
        foreach ($rows as $r) fputcsv($out, $r);
    }
    fclose($out);
    exit;
}

/** Percent for progress bars; safe from div-by-zero */
function pct(float $part, float $whole): int {
    return $whole > 0 ? (int) round($part / $whole * 100) : 0;
}

/** Colour class by value against a threshold */
function heat(int $value, int $max): string {
    if ($max <= 0) return 'heat-0';
    $r = $value / $max;
    return match(true) {
        $r >= .75 => 'heat-4',
        $r >= .50 => 'heat-3',
        $r >= .25 => 'heat-2',
        $r >  0   => 'heat-1',
        default   => 'heat-0',
    };
}

/** Require the visitor to be logged in. */
function require_login(): void {
    if (!Auth::check()) {
        flash('error', 'Please log in to continue.');
        redirect('/login');
    }
}

/** Require one or more roles. */
function require_role(string|array $roles): void {
    require_login();
    $roles = (array) $roles;
    if (!in_array(Auth::role(), $roles, true)) {
        http_response_code(403);
        View::render('pages/404', ['message' => 'Access denied.']);
        exit;
    }
}

function can_approve_payments(): bool {
    return in_array(Auth::role(), ['work_manager','accountant','board','super_admin'], true);
}

function can_view_finance(): bool {
    return in_array(Auth::role(), ['work_manager','accountant','board','super_admin'], true);
}

function is_finance_role(): bool {
    return Auth::role() === 'accountant';
}

function can_approve_payment_row(array $payment): array {
    $uid = Auth::id();
    if ((int)($payment['recorded_by'] ?? 0) === $uid) {
        return [false, 'You recorded this payment — another approver must confirm it.'];
    }
    if ((int)($payment['approved_by'] ?? 0) === $uid) {
        return [false, 'You already processed this payment.'];
    }
    if ($payment['status'] !== 'pending') {
        return [false, 'Only pending payments can be approved or rejected.'];
    }
    return [true, ''];
}

function days_pending(string $createdAt): int {
    return (int) floor((time() - strtotime($createdAt)) / 86400);
}

function aging_class(int $days): string {
    return match(true) {
        $days >= 14 => 'text-bg-danger',
        $days >= 7  => 'text-bg-warning',
        $days >= 3  => 'text-bg-info',
        default     => 'text-bg-secondary',
    };
}

/** Generate a unique slug for the given table. */
function unique_slug(string $table, string $title, ?int $ignoreId = null): string {
    $base = slugify($title);
    $slug = $base;
    $i = 1;
    while (true) {
        $sql = "SELECT id FROM $table WHERE slug = ?";
        $p   = [$slug];
        if ($ignoreId) { $sql .= " AND id <> ?"; $p[] = $ignoreId; }
        if (!Database::value($sql, $p)) return $slug;
        $slug = $base . '-' . (++$i);
    }
}

/** Upload an image and return the filename. */
function upload_image(array $file, string $folder, ?string &$error = null, int $maxBytes = 2097152): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File exceeds the upload limit.',
            UPLOAD_ERR_PARTIAL                        => 'Upload was interrupted.',
            UPLOAD_ERR_NO_FILE                        => null,
            default                                   => 'Upload failed.',
        };
        return null;
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $tmp     = $file['tmp_name'];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $tmp) ?: '';
    finfo_close($finfo);

    if (!isset($allowed[$mime]))               { $error = 'Only JPG, PNG or WebP allowed.'; return null; }
    if ((int)$file['size'] > $maxBytes)        { $error = 'File must be under ' . round($maxBytes/1048576,1) . ' MB.'; return null; }
    if (!@getimagesize($tmp))                  { $error = 'File is not a valid image.'; return null; }

    $ext      = $allowed[$mime];
    $filename = $folder . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destDir  = STORAGE_PATH . '/uploads/' . $folder;
    $dest     = $destDir . '/' . $filename;

    if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
    if (!move_uploaded_file($tmp, $dest))      { $error = 'Could not save the file.'; return null; }

    return $filename;
}

/** Block all actions for members whose account is not 'active'. */
function enforce_member_approval(string $uri): void {
    if (!Auth::check()) return;
    if (Auth::role() !== 'member') return;

    $status = Auth::user()['status'] ?? 'pending';
    if ($status === 'active') return;

    $allowed = [
        '/pending-approval',
        '/logout',
        '/',
        '/about',
        '/privacy',
        '/terms',
        '/contact',
    ];

    if (in_array($uri, $allowed, true)) return;

    redirect('/pending-approval');
}

/**
 * Issue (or renew) the member's badge after a confirmed annual payment.
 *
 * @param int $paymentId  The payment row that was just confirmed
 * @return string|null    The member's card number
 */
function issue_membership_badge(int $paymentId): ?string {
    $p = Database::one("SELECT * FROM payments WHERE id = ? LIMIT 1", [$paymentId]);
    if (!$p || $p['type'] !== 'due' || $p['status'] !== 'paid') {
        return null;
    }

    $member = Database::one(
        "SELECT id, membership_card_no, valid_until
           FROM members WHERE id = ? LIMIT 1",
        [$p['member_id']]
    );
    if (!$member) return null;

    $paidAt = $p['paid_at'] ?: date('Y-m-d H:i:s');

    // No card yet → issue one.
    if (empty($member['membership_card_no'])) {
        $batch = (int) Database::value(
            "SELECT batch_year FROM secondary_education WHERE member_id = ? LIMIT 1",
            [$p['member_id']]
        );
        if ($batch <= 0) $batch = (int) date('Y');

        $cardNo = next_membership_card_no($batch);
        $valid  = date('Y-m-d', strtotime($paidAt . ' +12 months'));

        DB::pdo()->prepare("
            UPDATE members
               SET membership_card_no = ?,
                   member_since       = CURDATE(),
                   valid_until        = ?
             WHERE id = ?
        ")->execute([$cardNo, $valid, $p['member_id']]);

        Database::insert('audit_logs', [
            'user_id'    => Auth::check() ? Auth::id() : null,
            'action'     => 'badge_issued',
            'entity'     => 'members',
            'entity_id'  => $p['member_id'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        return $cardNo;
    }

    // Already has a card → renewal: extend valid_until by 12 months
    $base  = !empty($member['valid_until']) && strtotime($member['valid_until']) > time()
           ? $member['valid_until']
           : date('Y-m-d');

    $newValid = date('Y-m-d', strtotime($base . ' +12 months'));

    DB::pdo()->prepare("
        UPDATE members
           SET valid_until = ?
         WHERE id = ?
    ")->execute([$newValid, $p['member_id']]);

    Database::insert('audit_logs', [
        'user_id'    => Auth::check() ? Auth::id() : null,
        'action'     => 'badge_renewed',
        'entity'     => 'members',
        'entity_id'  => $p['member_id'],
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    return $member['membership_card_no'];
}
function auto_issue_badge_if_due(int $memberId): ?string {
    if ($memberId <= 0) return null;

    $m = Database::one(
        "SELECT membership_card_no, valid_until
           FROM members WHERE id = ? LIMIT 1", [$memberId]
    );
    if (!$m) return null;

    $hasCard    = !empty($m['membership_card_no']);
    $stillValid = $hasCard && (!empty($m['valid_until']) && strtotime($m['valid_until']) >= time());

    $payment = Database::one("
        SELECT id, paid_at
          FROM payments
         WHERE member_id = ?
           AND type = 'due'
           AND status = 'paid'
         ORDER BY paid_at DESC, id DESC
         LIMIT 1", [$memberId]);

    if (!$payment) return $hasCard ? $m['membership_card_no'] : null;

    if ($stillValid) {
        $paidTs = strtotime($payment['paid_at'] ?? '1970-01-01');
        $validFrom = !empty($m['valid_until']) ? strtotime($m['valid_until']) - (365 * 86400) : 0;
        if ($validFrom >= $paidTs) return $m['membership_card_no'];
    }

    return issue_membership_badge((int)$payment['id']);
}

/** Create a password reset row; returns the RAW token (never stored). */
function password_reset_create(int $userId, string $method = 'security', int $ttlMinutes = 30): string {
    $raw  = bin2hex(random_bytes(32));
    $hash = hash('sha256', $raw);
    $now  = date('Y-m-d H:i:s');                          // PHP clock

    // Invalidate any previous unused tokens for this user
    DB::pdo()->prepare("UPDATE password_resets SET used_at = ?
                         WHERE user_id = ? AND used_at IS NULL")
        ->execute([$now, $userId]);

    Database::insert('password_resets', [
        'user_id'    => $userId,
        'token_hash' => $hash,
        'method'     => $method,
        'expires_at' => date('Y-m-d H:i:s', time() + $ttlMinutes * 60),
    ]);

    return $raw;
}

/** Look up a reset row by raw token. Uses PHP time, not MySQL NOW(). */
function password_reset_find(string $rawToken): ?array {
    $row = Database::one(
        "SELECT * FROM password_resets
          WHERE token_hash = ? AND used_at IS NULL AND expires_at > ?
          LIMIT 1",
        [hash('sha256', $rawToken), date('Y-m-d H:i:s')]   // ← PHP clock
    );
    return $row ?: null;
}

/** Mark a reset row as used. */
function password_reset_consume(int $id): void {
    DB::pdo()->prepare("UPDATE password_resets SET used_at = ? WHERE id = ?")
        ->execute([date('Y-m-d H:i:s'), $id]);
}


/** Update a user's password. Adjust column name if yours differs. */
function password_set(int $userId, string $plain): void {
    DB::pdo()->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
        ->execute([password_hash($plain, PASSWORD_BCRYPT), $userId]);
}

/**
 * Fetch the security-answer fields for a user.
 *   users.id  →  members.user_id
 *   members.id → secondary_education.member_id
 *
 * Returns ['father_name' => string, 'dob' => 'YYYY-MM-DD', 'batch_year' => int]
 * or null if the user has no member profile.
 */
function password_security_fields(int $userId): ?array {
    $m = Database::one(
        "SELECT id, father_name, dob
           FROM members
          WHERE user_id = ?
          LIMIT 1",
        [$userId]
    );
    if (!$m) return null;

    $batch = Database::value(
        "SELECT batch_year
           FROM secondary_education
          WHERE member_id = ?
          ORDER BY id DESC
          LIMIT 1",
        [(int)$m['id']]
    );

    return [
        'father_name' => trim((string)($m['father_name'] ?? '')),
        'dob'         => (string)($m['dob'] ?? ''),   // already Y-m-d from the DATE column
        'batch_year'  => (int)($batch ?? 0),
    ];
}

/** Case- and whitespace-insensitive string comparison. */
function safe_eq(string $a, string $b): bool {
    $norm = fn($s) => mb_strtolower(trim(preg_replace('/\s+/', ' ', $s)));
    return hash_equals($norm($b), $norm($a));
}
/**
 * Verify the CSRF token of the current POST request.
 * Works with whichever method your Csrf class actually exposes.
 */
function csrf_check(): void {
    // 1. Use the Csrf class if it has a recognised verifier
    foreach (['verify', 'validate', 'check', 'isValid'] as $m) {
        if (method_exists('Csrf', $m)) {
            // Some return bool, some exit on failure — call it either way.
            $ok = Csrf::$m();
            if ($ok === false) {
                http_response_code(419);
                exit('CSRF token mismatch.');
            }
            return;
        }
    }

    // 2. Fallback: manual compare against the session token
    $token = $_POST['_token'] ?? $_POST['csrf_token'] ?? $_POST['_csrf'] ?? '';
    $sess  = $_SESSION['_csrf']
          ?? $_SESSION['csrf_token']
          ?? $_SESSION['_token']
          ?? '';

    if (!$token || !$sess || !hash_equals($sess, $token)) {
        http_response_code(419);
        exit('CSRF token mismatch.');
    }
}

/**
 * Emit the hidden CSRF input — mirrors your Csrf::field() but tolerant.
 */
function csrf_field(): string {
    if (method_exists('Csrf', 'field')) return Csrf::field();

    // Fallback: build it ourselves
    $token = $_SESSION['_csrf']
          ?? $_SESSION['csrf_token']
          ?? $_SESSION['_token']
          ?? '';

    return '<input type="hidden" name="_token" value="' . e($token) . '">';
}

/**
 * Find a user id by email, tolerant of case / whitespace and
 * of which table actually stores the email.
 */

/**
 * Find a user id by email. Email lives only in users.email.
 */
function find_user_by_email(string $email): ?int {
    $email = mb_strtolower(trim($email));
    if ($email === '') return null;

    $u = Database::one(
        "SELECT id FROM users WHERE LOWER(TRIM(email)) = ? LIMIT 1",
        [$email]
    );
    return $u ? (int)$u['id'] : null;
}

/** Dev helper — is this email registered at all? */
function debug_email_location(string $email): string {
    $email = mb_strtolower(trim($email));
    $hit = Database::value(
        "SELECT 1 FROM users WHERE LOWER(TRIM(email)) = ? LIMIT 1",
        [$email]
    );
    return $hit ? 'users' : 'nowhere';
}