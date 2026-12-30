<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    abort(405, 'Use the Cancel button.');
}

$user = require_login();
$booking = booking_for($user, (int) field($_POST, 'id'));
run('DELETE FROM bookings WHERE id = ?', [$booking['id']]);
audit('booking_cancelled', ['booking' => $booking['id']]);
redirect('index.php');
