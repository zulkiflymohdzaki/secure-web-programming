<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$user = require_login();
const MAX_UPCOMING = 3;   // business rule: nobody may hoard rooms

$in = ['room' => '', 'date' => '', 'slot' => '', 'purpose' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($in) as $key) {
        $in[$key] = field($_POST, $key);
    }
    $errors = booking_errors($in);
    $upcoming = one('SELECT COUNT(*) AS n FROM bookings
                     WHERE user_id = ? AND booking_date >= CURDATE()',
                    [$user['id']])['n'];
    if ($upcoming >= MAX_UPCOMING) {
        $errors['limit'] = 'You already have three upcoming bookings.';
    }
    if ($errors === []) {
        try {
            run('INSERT INTO bookings
                   (user_id, room_id, booking_date, slot, purpose)
                 VALUES (?, ?, ?, ?, ?)',
                [$user['id'], (int) $in['room'], $in['date'], $in['slot'],
                 $in['purpose']]);
            audit('booking_created');
            redirect('index.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) {
                throw $ex;
            }
            $errors['slot'] = 'That slot is already taken.';
        }
    }
}

page_top('New booking');
foreach ($errors as $message) {
    echo '<p class="error">', e($message), '</p>';
}
?>
<form method="post">
  <?= csrf_field() ?>
  <p><label for="room">Room</label>
     <select id="room" name="room" required>
       <option value="">Choose a room</option>
       <?php foreach (all('SELECT id, name FROM rooms ORDER BY name') as $r): ?>
         <option value="<?= e($r['id']) ?>"
           <?= $in['room'] === (string) $r['id'] ? 'selected' : '' ?>>
           <?= e($r['name']) ?></option>
       <?php endforeach; ?>
     </select></p>
  <p><label for="date">Date</label>
     <input type="date" id="date" name="date" required
            value="<?= e($in['date']) ?>"></p>
  <p><label for="slot">Slot</label>
     <select id="slot" name="slot">
       <option value="am">Morning</option>
       <option value="pm" <?= $in['slot'] === 'pm' ? 'selected' : '' ?>>
         Afternoon</option>
     </select></p>
  <p><label for="purpose">Purpose</label>
     <input type="text" id="purpose" name="purpose" required maxlength="200"
            value="<?= e($in['purpose']) ?>"></p>
  <button type="submit">Book</button>
</form>
<?php page_bottom();
