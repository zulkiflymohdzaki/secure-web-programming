<?php
require __DIR__ . '/lab.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target = __DIR__ . '/files/' . basename($_FILES['file']['name']);
    move_uploaded_file($_FILES['file']['tmp_name'], $target);        // VULNERABLE
    echo 'Saved.';
}
?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="file"><button>Upload</button>
</form>
