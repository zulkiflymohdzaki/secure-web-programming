<?php
declare(strict_types=1);

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function abort(int $status, string $message): never
{
    http_response_code($status);
    page_top('Error');
    echo '<p class="error">', e($message), '</p>';
    page_bottom();
    exit;
}

function send_security_headers(): void
{
    header("Content-Security-Policy: default-src 'self'; object-src 'none'; "
         . "base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cross-Origin-Opener-Policy: same-origin');
    header_remove('X-Powered-By');
    if (is_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

function is_https(): bool
{
    return ($_SERVER['HTTPS'] ?? 'off') !== 'off';
}

function page_top(string $title): void
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">',
         '<meta name="viewport" content="width=device-width, initial-scale=1">',
         '<title>', e($title), '</title>',
         '<link rel="stylesheet" href="style.css"></head><body>',
         '<h1>', e($title), '</h1>';
}

function page_bottom(): void
{
    echo '</body></html>';
}
