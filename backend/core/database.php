<?php
final class Database {
    public static function run(string $sql, array $p = []): PDOStatement {
        $st = DB::pdo()->prepare($sql); $st->execute($p); return $st;
    }
    public static function all(string $sql, array $p = []): array {
        return self::run($sql, $p)->fetchAll();
    }
    public static function one(string $sql, array $p = []): ?array {
        $r = self::run($sql, $p)->fetch(); return $r ?: null;
    }
    public static function value(string $sql, array $p = []): mixed {
        return self::run($sql, $p)->fetchColumn();
    }
    public static function insert(string $table, array $data): int {
        $cols = implode(',', array_keys($data));
        $ph   = implode(',', array_fill(0, count($data), '?'));
        self::run("INSERT INTO $table ($cols) VALUES ($ph)", array_values($data));
        return (int) DB::pdo()->lastInsertId();
    }

    /**
     * Smart paginate: pass the *data* SQL and the *count* SQL.
     * Returns ['rows'=>[], 'total'=>int, 'page'=>int, 'per_page'=>int, 'pages'=>int].
     */
    public static function paginate(
        string $dataSql, string $countSql, array $params = [],
        int $perPage = 15, int $page = 1
    ): array {
        $page    = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset  = ($page - 1) * $perPage;

        $total = (int) self::value($countSql, $params);
        $rows  = self::all($dataSql . " LIMIT $perPage OFFSET $offset", $params);

        return [
            'rows'     => $rows,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) max(1, ceil($total / $perPage)),
        ];
    }
}