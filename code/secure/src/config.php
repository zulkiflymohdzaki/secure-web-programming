<?php
declare(strict_types=1);

/** Read a setting from the environment, or from config/.env on a dev machine. */
function config(string $key): string
{
    static $file = null;
    $value = getenv($key);
    if ($value !== false) {
        return $value;
    }
    if ($file === null) {
        $path = __DIR__ . '/../config/.env';
        $file = is_file($path)
            ? (parse_ini_file($path, false, INI_SCANNER_RAW) ?: [])
            : [];
    }
    return $file[$key] ?? throw new RuntimeException("Missing setting: $key");
}
