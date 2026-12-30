<?php
declare(strict_types=1);

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function require_valid_csrf(): void
{
    $expected = $_SESSION['csrf'] ?? '';
    if ($expected === '' || !hash_equals($expected, field($_POST, 'csrf'))) {
        audit('csrf_rejected');
        abort(403, 'This form has expired. Reload the page and try again.');
    }
}
