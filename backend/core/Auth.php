<?php
final class Auth {
    private static ?array $user = null;

    /** Re-hydrate user from session on every request. */
    public static function boot(): void {
        self::$user = $_SESSION['user'] ?? null;
    }

    public static function check(): bool  { return self::$user !== null; }
    public static function user(): ?array { return self::$user; }
    public static function id(): ?int     { return self::$user['id'] ?? null; }
    public static function role(): string { return self::$user['role'] ?? 'guest'; }

    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'name'  => $user['name'] ?? $user['email'],
            'status'=> $user['status'] ?? 'active',
        ];
        self::$user = $_SESSION['user'];
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            setcookie(session_name(), '', time() - 42000, '/');
        }
        session_destroy();
        self::$user = null;
    }

    /** Route-level gate. */
    public static function allows(array $roles): bool {
        if (in_array('guest', $roles, true) && !self::check()) return true;
        if (!self::check()) return false;
        return in_array(self::role(), $roles, true);
    }
}