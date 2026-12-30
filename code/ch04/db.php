<?php
declare(strict_types=1);
require_once __DIR__ . '/../ch03/functions.php';

function db(): mysqli
{
    static $db = null;
    if ($db === null) {
        // Throw exceptions instead of returning false (default since PHP 8.1)
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli(
            getenv('DB_HOST') ?: 'localhost',
            getenv('DB_USER') ?: '',
            getenv('DB_PASS') ?: '',
            getenv('DB_NAME') ?: 'booking_demo'
        );
        $db->set_charset('utf8mb4');
    }
    return $db;
}
