<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$user = require_login();
$bookings = all(
    'SELECT b.id, r.name AS room, b.booking_date, b.slot, b.purpose
     FROM bookings b JOIN rooms r ON r.id = b.room_id
     WHERE b.user_id = ? ORDER BY b.booking_date, b.slot',
    [$user['id']]
);

page_top('My bookings');
?>
<p>Logged in as <?= e($user['full_name']) ?>.
   <a href="book.php">New booking</a> | <a href="documents.php">Documents</a>
   <?php if ($user['role'] === 'admin'): ?>
     | <a href="admin.php">All bookings</a>
   <?php endif; ?></p>
<table>
  <tr><th>Room</th><th>Date</th><th>Slot</th><th>Purpose</th><th></th></tr>
  <?php foreach ($bookings as $b): ?>
    <tr>
      <td><?= e($b['room']) ?></td>
      <td><?= e($b['booking_date']) ?></td>
      <td><?= e($b['slot']) ?></td>
      <td><?= e($b['purpose']) ?></td>
      <td>
        <form method="post" action="cancel.php">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= e($b['id']) ?>">
          <button type="submit">Cancel</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
<form method="post" action="logout.php">
  <?= csrf_field() ?>
  <p><button type="submit">Log out</button></p>
</form>
<?php page_bottom();
