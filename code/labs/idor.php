<?php
require __DIR__ . '/lab.php';

$_SESSION['user_id'] = 1;      // pretend that Aisyah has logged in
$row = $db->execute_query('SELECT * FROM bookings WHERE id = ?',
                          [$_GET['id'] ?? 0])->fetch_assoc();
// VULNERABLE: nobody checks that the booking belongs to this user
echo 'Purpose: ', htmlspecialchars($row['purpose'] ?? 'none');
