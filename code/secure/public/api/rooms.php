<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

if (current_user() === null) {
    http_response_code(401);      // a script cannot use a login page
    exit;
}
header('Content-Type: application/json');
echo json_encode(all('SELECT id, name, capacity FROM rooms ORDER BY name'),
                 JSON_THROW_ON_ERROR);
