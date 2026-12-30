<?php
// Shared by the vulnerable labs. Refuse every visitor except this computer.
// Inside the lab container, compose.yaml publishes the port on 127.0.0.1 only.
if (getenv('LAB_CONTAINER') !== '1'
    && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Labs run on localhost only.');
}
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli(getenv('DB_HOST') ?: 'localhost', getenv('LAB_USER') ?: 'root',
                 getenv('LAB_PASS') ?: '', 'booking_lab');
echo '<link rel="stylesheet" href="style.css">';
