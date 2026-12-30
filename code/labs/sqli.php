<?php
require __DIR__ . '/lab.php';

$name = $_GET['name'] ?? '';
$sql = "SELECT id, name, capacity FROM rooms WHERE name = '$name'";  // VULNERABLE

foreach ($db->query($sql) as $row) {
    echo '<p>', implode(' | ', array_map('htmlspecialchars', $row)), '</p>';
}
