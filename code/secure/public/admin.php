<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

require_role('admin');
$rows = all('SELECT b.id, u.full_name, r.name AS room, b.booking_date, b.slot
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN rooms r ON r.id = b.room_id
             ORDER BY b.booking_date, b.slot');

page_top('All bookings');
echo '<table><tr><th>Name</th><th>Room</th><th>Date</th><th>Slot</th></tr>';
foreach ($rows as $row) {
    echo '<tr><td>', e($row['full_name']), '</td><td>', e($row['room']),
         '</td><td>', e($row['booking_date']), '</td><td>', e($row['slot']),
         '</td></tr>';
}
echo '</table><p><a href="index.php">Back</a></p>';
page_bottom();
