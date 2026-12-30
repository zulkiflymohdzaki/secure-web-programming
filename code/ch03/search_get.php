<?php
declare(strict_types=1);
require __DIR__ . '/functions.php';

$room = field($_GET, 'room');
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Find a room</title></head>
<body>
  <form method="get">
    <label for="room">Room name</label>
    <input type="text" id="room" name="room" value="<?= e($room) ?>">
    <button type="submit">Search</button>
  </form>
  <?php if ($room !== ''): ?>
    <p>You searched for <strong><?= e($room) ?></strong>.</p>
  <?php endif; ?>
</body>
</html>
