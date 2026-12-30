<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/upload.php';

$user = require_login();
$doc = one('SELECT stored_name, original_name FROM documents
            WHERE id = ? AND user_id = ?',
           [(int) field($_GET, 'id'), $user['id']]);
if ($doc === null) {
    audit('access_denied', ['document' => field($_GET, 'id')]);
    abort(404, 'Document not found.');
}

$path = UPLOAD_DIR . $doc['stored_name'];
header('Content-Type: application/octet-stream');
header('Content-Length: ' . filesize($path));
header("Content-Disposition: attachment; filename*=UTF-8''"
     . rawurlencode($doc['original_name']));
readfile($path);
