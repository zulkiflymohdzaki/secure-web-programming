<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Turn warnings into exceptions so that nothing fails silently.
set_error_handler(function (int $no, string $msg, string $file, int $line) {
    if ((error_reporting() & $no) === 0) {
        return false;
    }
    throw new ErrorException($msg, 0, $no, $file, $line);
});

set_exception_handler(function (Throwable $ex): void {
    $ref = bin2hex(random_bytes(4));
    error_log("[$ref] " . $ex);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo "Sorry, something went wrong. Reference: $ref";
});

/** Write one security event as a line of JSON. */
function audit(string $event, array $context = []): void
{
    $line = json_encode([
        'time'  => gmdate('c'),
        'event' => $event,
        'user'  => $_SESSION['user_id'] ?? null,
        'ip'    => $_SERVER['REMOTE_ADDR'] ?? null,
    ] + $context, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);

    file_put_contents(
        __DIR__ . '/../storage/logs/audit.log',
        $line . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}
