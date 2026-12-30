<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

// region: create
function add_booking(int $room, string $email, string $date, string $slot): int
{
    $stmt = db()->prepare(
        'INSERT INTO bookings (room_id, email, booking_date, slot)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param('isss', $room, $email, $date, $slot);
    $stmt->execute();
    return $stmt->insert_id;
}
// endregion
// region: read
/** @return list<array<string, mixed>> */
function bookings_for(string $email): array
{
    $sql = 'SELECT b.id, r.name AS room, b.booking_date, b.slot
            FROM bookings b JOIN rooms r ON r.id = b.room_id
            WHERE b.email = ?
            ORDER BY b.booking_date, b.slot';

    return db()->execute_query($sql, [$email])->fetch_all(MYSQLI_ASSOC);
}
// endregion
// region: update
function move_booking(int $id, string $date, string $slot): bool
{
    db()->execute_query(
        'UPDATE bookings SET booking_date = ?, slot = ? WHERE id = ?',
        [$date, $slot, $id]
    );
    return db()->affected_rows === 1;
}
// endregion
// region: delete
function delete_booking(int $id): bool
{
    db()->execute_query('DELETE FROM bookings WHERE id = ?', [$id]);
    return db()->affected_rows === 1;
}
// endregion
// region: sort
/** @return list<array<string, mixed>> */
function rooms_sorted(string $sort): array
{
    $column = match ($sort) {
        'capacity' => 'capacity',
        default    => 'name',
    };
    return db()->query("SELECT id, name, capacity FROM rooms ORDER BY $column")
               ->fetch_all(MYSQLI_ASSOC);
}
// endregion
// region: duplicate
function try_booking(int $room, string $email, string $date, string $slot): string
{
    try {
        add_booking($room, $email, $date, $slot);
        return 'Your booking is confirmed.';
    } catch (mysqli_sql_exception $ex) {
        if ($ex->getCode() === 1062) {          // duplicate key
            return 'That slot is already taken. Choose another.';
        }
        error_log($ex->getMessage());           // for the administrator
        return 'Sorry, something went wrong.';  // for the user
    }
}
// endregion
