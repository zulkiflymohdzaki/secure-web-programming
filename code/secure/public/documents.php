<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/upload.php';

$user = require_login();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $f = store_upload($_FILES['document'] ?? []);
        run('INSERT INTO documents (user_id, stored_name, original_name, mime)
             VALUES (?, ?, ?, ?)',
            [$user['id'], $f['stored'], $f['original'], $f['mime']]);
        audit('document_uploaded', ['file' => $f['stored']]);
        redirect('documents.php');
    } catch (InvalidArgumentException $ex) {
        audit('upload_rejected', ['reason' => $ex->getMessage()]);
        $error = $ex->getMessage();
    }
}

page_top('My documents');
if ($error !== '') {
    echo '<p class="error">', e($error), '</p>';
}
$docs = all('SELECT id, original_name FROM documents WHERE user_id = ?',
            [$user['id']]);
foreach ($docs as $d): ?>
  <p><a href="download.php?id=<?= e($d['id']) ?>">
     <?= e($d['original_name']) ?></a></p>
<?php endforeach; ?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <p><label for="document">PDF, PNG or JPEG, up to 2 MB</label>
     <input type="file" id="document" name="document" required
            accept=".pdf,.png,.jpg,.jpeg"></p>
  <button type="submit">Upload</button>
</form>
<p><a href="index.php">Back</a></p>
<?php page_bottom();
