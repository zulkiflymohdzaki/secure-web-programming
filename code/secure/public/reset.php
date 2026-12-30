<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/reset.php';

header('Referrer-Policy: no-referrer');   // keep the token out of Referer
$token = field($_POST, 'token') ?: field($_GET, 'token');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $error = password_problem($password) ?? '';
    if ($error === '') {
        if (reset_password($token, $password)) {
            redirect('login.php');
        }
        $error = 'This link is not valid any more. Request a new one.';
    }
}

page_top('Choose a new password');
if ($error !== '') {
    echo '<p class="error">', e($error), '</p>';
}
?>
<form method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <p><label for="password">New password (at least 15 characters)</label>
     <input type="password" id="password" name="password" required
            autocomplete="new-password"></p>
  <button type="submit">Change password</button>
</form>
<?php page_bottom();
