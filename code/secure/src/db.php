<?php
declare(strict_types=1);

function db(): mysqli
{
    static $db = null;
    if ($db === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli(config('DB_HOST'), config('DB_USER'),
                         config('DB_PASS'), config('DB_NAME'));
        $db->set_charset('utf8mb4');
    }
    return $db;
}

/** First row of a SELECT, or null. */
function one(string $sql, array $params = []): ?array
{
    return db()->execute_query($sql, $params)->fetch_assoc() ?: null;
}

/** All rows of a SELECT. */
function all(string $sql, array $params = []): array
{
    return db()->execute_query($sql, $params)->fetch_all(MYSQLI_ASSOC);
}

/** Run INSERT, UPDATE or DELETE and return the number of rows changed. */
function run(string $sql, array $params = []): int
{
    db()->execute_query($sql, $params);
    return (int) db()->affected_rows;
}
