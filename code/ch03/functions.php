<?php
declare(strict_types=1);

/** Escape a value for HTML text or a quoted HTML attribute. */
function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Read one text field. Arrays and missing fields become ''. */
function field(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
