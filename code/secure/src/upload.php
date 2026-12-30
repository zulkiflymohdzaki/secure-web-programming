<?php
declare(strict_types=1);

const UPLOAD_DIR = __DIR__ . '/../storage/uploads/';   // outside public/
const MAX_BYTES = 2 * 1024 * 1024;
const TYPES = ['application/pdf' => 'pdf', 'image/png' => 'png',
               'image/jpeg' => 'jpg'];

/** Store an uploaded file and return its new name. */
function store_upload(array $file): array
{
    if (!is_int($file['error'] ?? null) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('The file did not arrive.');
    }
    if ($file['size'] < 1 || $file['size'] > MAX_BYTES) {
        throw new InvalidArgumentException('The file is empty or over 2 MB.');
    }

    // Look at the content. The browser's own claim is not evidence.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!is_string($mime) || !isset(TYPES[$mime])) {
        throw new InvalidArgumentException('Only PDF, PNG and JPEG are allowed.');
    }

    // We choose the name, so the user cannot choose a path or extension.
    $stored = bin2hex(random_bytes(16)) . '.' . TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $stored)) {
        throw new RuntimeException('Could not store the upload.');
    }
    chmod(UPLOAD_DIR . $stored, 0640);

    $original = mb_substr(mb_scrub($file['name'], 'UTF-8'), 0, 150, 'UTF-8');
    return ['stored' => $stored, 'original' => $original, 'mime' => $mime];
}
