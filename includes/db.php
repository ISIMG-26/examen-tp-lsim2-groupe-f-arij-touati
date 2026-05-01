<?php
require_once __DIR__ . '/config.php';

// ── PDO singleton connection ────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('<h2 class="error">
                 ⚠️ Database connection failed.<br>
                 <small>' . htmlspecialchars($e->getMessage()) . '</small><br><br>
                 Make sure XAMPP is running and you imported <code>database.sql</code>.
                 </h2>');
        }
    }
    return $pdo;
}

// ── Convenience wrappers ────────────────────────────────────

/** Run a query and return all rows */
function dbAll(string $sql, array $params = []): array {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

/** Run a query and return one row */
function dbOne(string $sql, array $params = []): ?array {
    $st = db()->prepare($sql);
    $st->execute($params);
    $row = $st->fetch();
    return $row ?: null;
}

/** Run INSERT / UPDATE / DELETE, return affected rows */
function dbRun(string $sql, array $params = []): int {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->rowCount();
}

/** Run INSERT, return last insert id */
function dbInsert(string $sql, array $params = []): int {
    $st = db()->prepare($sql);
    $st->execute($params);
    return (int) db()->lastInsertId();
}
