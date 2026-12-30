<?php
declare(strict_types=1);

// region: password
/** Return an error message, or null if the password is acceptable. */
function password_problem(string $password): ?string
{
    $length = mb_strlen($password, 'UTF-8');
    if ($length < 15) {
        return 'Use at least 15 characters. A short sentence works well.';
    }
    if ($length > 128) {
        return 'Use at most 128 characters.';
    }
    $blocked = file(__DIR__ . '/../config/common-passwords.txt',
                    FILE_IGNORE_NEW_LINES);
    if (in_array(mb_strtolower($password, 'UTF-8'), $blocked, true)) {
        return 'That password is on a list of common passwords.';
    }
    return null;
}
// endregion

/** @return array<string, string> */
function booking_errors(array $in): array
{
    $errors = [];
    $room = filter_var($in['room'], FILTER_VALIDATE_INT);
    if ($room === false
        || one('SELECT id FROM rooms WHERE id = ?', [$room]) === null) {
        $errors['room'] = 'Choose a room from the list.';
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $in['date']);
    $today = new DateTimeImmutable('today');
    if ($date === false || $date->format('Y-m-d') !== $in['date']) {
        $errors['date'] = 'Enter a real date.';
    } elseif ($date < $today || $date > $today->modify('+90 days')) {
        $errors['date'] = 'Choose a date in the next 90 days.';
    }
    if (!in_array($in['slot'], ['am', 'pm'], true)) {
        $errors['slot'] = 'Choose morning or afternoon.';
    }
    $length = mb_strlen($in['purpose'], 'UTF-8');
    if ($length < 1 || $length > 200) {
        $errors['purpose'] = 'Describe the purpose in 1 to 200 characters.';
    }
    return $errors;
}
