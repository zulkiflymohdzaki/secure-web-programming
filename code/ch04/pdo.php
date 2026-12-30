<?php
declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'localhost';
$pdo = new PDO(
    "mysql:host=$host;dbname=booking_demo;charset=utf8mb4",
    getenv('DB_USER'),
    getenv('DB_PASS'),
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

$stmt = $pdo->prepare('SELECT id, name FROM rooms WHERE capacity >= :min');
$stmt->execute(['min' => 10]);

foreach ($stmt as $room) {
    echo $room['id'], ' ', $room['name'], PHP_EOL;
}
