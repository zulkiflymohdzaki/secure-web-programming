<?php
require __DIR__ . '/lab.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->execute_query('INSERT INTO comments (body) VALUES (?)', [$_POST['body']]);
}
foreach ($db->query('SELECT body FROM comments') as $row) {
    echo '<p>' . $row['body'] . '</p>';                              // VULNERABLE
}
?>
<form method="post">
  <textarea name="body"></textarea><button>Comment</button>
</form>
