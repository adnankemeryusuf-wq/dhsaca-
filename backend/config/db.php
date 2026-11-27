<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

final class DB {
    private static ?PDO $pdo = null;

    public static function pdo(): PDO {
        if (self::$pdo instanceof PDO) return self::$pdo;

        $host = trim((string) env('DB_HOST', ''));
        $port = trim((string) env('DB_PORT', '3306'));
        $name = trim((string) env('DB_NAME', ''));
        $user = trim((string) env('DB_USER', ''));
        $pass = (string) env('DB_PASS', '');

        if ($host === '' || $name === '' || $user === '' || $pass === '') {
            throw new RuntimeException('Database is not configured. Set DB_HOST, DB_NAME, DB_USER and DB_PASS in the server environment.');
        }
        if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
            throw new RuntimeException('DB_PORT must be a valid TCP port.');
        }

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);

        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 15,
                PDO::ATTR_PERSISTENT => false,
            ]);
        } catch (PDOException $e) {
            error_log('[DB CONNECT ERROR] ' . $e->getMessage());
            throw new RuntimeException(
                APP_DEBUG ? 'Database connection failed: ' . $e->getMessage() : 'Database connection failed. Please try again later.'
            );
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    public static function one(string $sql, array $params = []): ?array {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }
    public static function row(string $sql, array $params = []): ?array { return self::one($sql, $params); }
    public static function all(string $sql, array $params = []): array { return self::query($sql, $params)->fetchAll(); }
    public static function value(string $sql, array $params = []): mixed {
        $value = self::query($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }
    public static function exec(string $sql, array $params = []): int { return self::query($sql, $params)->rowCount(); }
    public static function lastId(): string { return self::pdo()->lastInsertId(); }
    public static function insert(string $table, array $data): int|string {
        if (!$data) throw new InvalidArgumentException('Insert data cannot be empty.');
        $cols = array_keys($data);
        $placeholders = array_fill(0, count($cols), '?');
        $sql = sprintf('INSERT INTO `%s` (`%s`) VALUES (%s)', $table, implode('`,`', $cols), implode(',', $placeholders));
        self::query($sql, array_values($data));
        $id = self::pdo()->lastInsertId();
        return $id !== '' && $id !== '0' ? $id : (int) self::query('SELECT ROW_COUNT()')->fetchColumn();
    }
    public static function update(string $table, array $data, string $where, array $whereParams = []): int {
        if (!$data) return 0;
        $set = [];
        foreach (array_keys($data) as $col) $set[] = "`$col` = ?";
        $sql = sprintf('UPDATE `%s` SET %s WHERE %s', $table, implode(', ', $set), $where);
        return self::exec($sql, array_merge(array_values($data), $whereParams));
    }
    public static function delete(string $table, string $where = '1', array $whereParams = []): int {
        return self::exec(sprintf('DELETE FROM `%s` WHERE %s', $table, $where), $whereParams);
    }
    public static function count(string $table, string $where = '1', array $params = []): int {
        return (int) self::value("SELECT COUNT(*) FROM `$table` WHERE $where", $params);
    }
    public static function exists(string $table, string $where = '1', array $params = []): bool { return self::count($table, $where, $params) > 0; }
    public static function begin(): void { self::pdo()->beginTransaction(); }
    public static function commit(): void { self::pdo()->commit(); }
    public static function rollback(): void { if (self::pdo()->inTransaction()) self::pdo()->rollBack(); }
}

// Load the original DHSACA Database facade, which delegates to this PDO connector.
require_once __DIR__ . '/../core/database.php';
