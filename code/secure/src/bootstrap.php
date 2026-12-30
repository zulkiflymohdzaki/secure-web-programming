<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/errors.php';
require __DIR__ . '/http.php';
require __DIR__ . '/db.php';
require __DIR__ . '/session.php';
require __DIR__ . '/csrf.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/validate.php';

send_security_headers();
start_secure_session();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
}
