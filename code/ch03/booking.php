<?php
declare(strict_types=1);
require __DIR__ . '/functions.php';

const ROOMS = [1 => 'Discussion Room A', 2 => 'Discussion Room B',
               3 => 'Computer Lab 3'];

// region: validate
/** @return array<string, string> field name => message */
function validate_booking(array $in): array
{
    $errors = [];

    if (filter_var($in['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }

    $room = filter_var($in['room'], FILTER_VALIDATE_INT);
    if ($room === false || !array_key_exists($room, ROOMS)) {
        $errors['room'] = 'Choose a room from the list.';
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $in['date']);
    if ($date === false || $date->format('Y-m-d') !== $in['date']) {
        $errors['date'] = 'Enter a real date.';
    } elseif ($date < new DateTimeImmutable('today')) {
        $errors['date'] = 'The date cannot be in the past.';
    }

    if (!in_array($in['slot'], ['am', 'pm'], true)) {
        $errors['slot'] = 'Choose morning or afternoon.';
    }

    return $errors;
}
// endregion
// region: combined
$in = ['email' => '', 'room' => '', 'date' => '', 'slot' => ''];
$errors = [];
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($in) as $key) {
        $in[$key] = field($_POST, $key);
    }
    $errors = validate_booking($in);
    $done = $errors === [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book a room</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Book a room</h1>
<?php if ($done): ?>
  <p class="ok">Booked <?= e(ROOMS[(int) $in['room']]) ?>
     on <?= e($in['date']) ?>.</p>
<?php else: ?>
  <?php foreach ($errors as $message): ?>
    <p class="error"><?= e($message) ?></p>
  <?php endforeach; ?>
  <form method="post">
    <p><label for="email">Email</label>
       <input type="email" id="email" name="email"
              value="<?= e($in['email']) ?>"></p>
    <p><label for="room">Room</label>
       <select id="room" name="room">
         <option value="">Choose a room</option>
         <?php foreach (ROOMS as $id => $name): ?>
           <option value="<?= $id ?>"
             <?= $in['room'] === (string) $id ? 'selected' : '' ?>>
             <?= e($name) ?></option>
         <?php endforeach; ?>
       </select></p>
    <p><label for="date">Date</label>
       <input type="date" id="date" name="date"
              value="<?= e($in['date']) ?>"></p>
    <p><label><input type="radio" name="slot" value="am"
         <?= $in['slot'] === 'am' ? 'checked' : '' ?>> Morning</label>
       <label><input type="radio" name="slot" value="pm"
         <?= $in['slot'] === 'pm' ? 'checked' : '' ?>> Afternoon</label></p>
    <button type="submit">Book</button>
  </form>
<?php endif; ?>
</body>
</html>
<?php // endregion
