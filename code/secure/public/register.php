<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

$name = field($_POST, 'full_name');
$email = field($_POST, 'email');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    // Letters and marks of any script, plus the punctuation names use.
    if (preg_match("/^[\p{L}\p{M}'@.\/ -]{2,100}$/u", $name) !== 1) {
        $errors[] = 'Enter your name in 2 to 100 characters.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Enter a valid email address.';
    }
    $problem = password_problem($password);
    if ($problem !== null) {
        $errors[] = $problem;
    }

    if ($errors === []) {
        try {
            // The role is never read from the form.
            run('INSERT INTO users (full_name, email, password_hash)
                 VALUES (?, ?, ?)', [$name, $email, hash_password($password)]);
            audit('registered', ['email' => $email]);
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) {
                throw $ex;
            }
            // See Chapter 10 for a version that does not reveal this.
            $errors[] = 'This email cannot be registered.';
        }
    }
}

page_top('Create an account');
foreach ($errors as $message) {
    echo '<p class="error">', e($message), '</p>';
}
?>
<form method="post">
  <?= csrf_field() ?>
  <p><label for="full_name">Full name</label>
     <input type="text" id="full_name" name="full_name" required
            autocomplete="name" value="<?= e($name) ?>"></p>
  <p><label for="email">Email</label>
     <input type="email" id="email" name="email" required
            autocomplete="username" value="<?= e($email) ?>"></p>
  <p><label for="password">Password (at least 15 characters)</label>
     <input type="password" id="password" name="password" required
            autocomplete="new-password"></p>
  <button type="submit">Create account</button>
</form>
<?php page_bottom();
