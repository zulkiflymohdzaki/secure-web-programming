<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/reset.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = one('SELECT id, email FROM users WHERE email = ?',
                [field($_POST, 'email')]);
    if ($user !== null) {
        $token = create_reset_token($user['id']);
        // A real site sends this link by email. In the lab we write it to
        // a file that stands in for the user's mailbox.
        file_put_contents(__DIR__ . '/../storage/logs/mailbox.txt',
            "To: {$user['email']}\nreset.php?token=$token\n\n", FILE_APPEND);
    }
    audit('password_reset_requested');
    $sent = true;
}

page_top('Forgot password');
if ($sent) {
    // The same words whether or not the account exists.
    echo '<p class="ok">If the account exists, we have sent a link.</p>';
}
?>
<form method="post">
  <?= csrf_field() ?>
  <p><label for="email">Email</label>
     <input type="email" id="email" name="email" required></p>
  <button type="submit">Send reset link</button>
</form>
<?php page_bottom();
