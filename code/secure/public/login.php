<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (log_in(field($_POST, 'email'), $password)) {
        redirect('index.php');
    }
    // One message for every cause: wrong email, wrong password, throttled.
    $error = 'Login failed. Check your details, or try again in 15 minutes.';
}

page_top('Log in');
if ($error !== '') {
    echo '<p class="error">', e($error), '</p>';
}
?>
<form method="post">
  <?= csrf_field() ?>
  <p><label for="email">Email</label>
     <input type="email" id="email" name="email" required
            autocomplete="username"></p>
  <p><label for="password">Password</label>
     <input type="password" id="password" name="password" required
            autocomplete="current-password"></p>
  <button type="submit">Log in</button>
</form>
<p><a href="register.php">Create an account</a> |
   <a href="forgot.php">Forgot password</a></p>
<?php page_bottom();
