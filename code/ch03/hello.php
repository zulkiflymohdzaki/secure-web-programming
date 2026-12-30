<?php
declare(strict_types=1);

$name = 'Aisyah';
$hour = (int) date('G');

if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 19) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Hello</title></head>
<body>
  <h1><?= $greeting ?>, <?= $name ?></h1>
</body>
</html>
