<?php
final class Throttle {
    public static function tooMany(string $email, int $max = 5, int $windowMin = 15): bool {
        $stmt = DB::pdo()->prepare(
            "SELECT COUNT(*) FROM login_attempts
              WHERE (email = ? OR ip_address = ?)
                AND attempted_at >= (NOW() - INTERVAL ? MINUTE)"
        );
        $stmt->execute([$email, $_SERVER['REMOTE_ADDR'] ?? '', $windowMin]);
        return (int) $stmt->fetchColumn() >= $max;
    }
    public static function record(string $email): void {
        DB::pdo()->prepare("INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)")
            ->execute([$email, $_SERVER['REMOTE_ADDR'] ?? '']);
    }
    public static function clear(string $email): void {
        DB::pdo()->prepare("DELETE FROM login_attempts WHERE email = ? AND ip_address = ?")
            ->execute([$email, $_SERVER['REMOTE_ADDR'] ?? '']);
    }
}