<?php
declare(strict_types=1);

// region: hash
const HASH_ALGO = PASSWORD_ARGON2ID;
const HASH_OPTIONS = ['memory_cost' => 19456, 'time_cost' => 2, 'threads' => 1];

function hash_password(string $password): string
{
    return password_hash($password, HASH_ALGO, HASH_OPTIONS);
}
// endregion
// region: throttle
const MAX_PER_EMAIL = 5;
const MAX_PER_IP = 30;

function too_many_attempts(string $email, string $ip): bool
{
    $row = one(
        'SELECT COALESCE(SUM(email = ?), 0) AS by_email,
                COALESCE(SUM(ip = ?), 0)    AS by_ip
         FROM login_attempts
         WHERE attempted_at > NOW() - INTERVAL 15 MINUTE
           AND (email = ? OR ip = ?)',
        [$email, $ip, $email, $ip]
    );
    return $row['by_email'] >= MAX_PER_EMAIL || $row['by_ip'] >= MAX_PER_IP;
}
// endregion
// region: login
/** Return true and start a logged-in session, or return false. */
function log_in(string $email, string $password): bool
{
    // Hash of a random value. It keeps the timing equal for unknown users.
    static $dummy = null;
    $dummy ??= hash_password(bin2hex(random_bytes(16)));

    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (too_many_attempts($email, $ip)) {
        audit('login_throttled', ['email' => $email]);
        return false;
    }

    $user = one('SELECT id, role, password_hash FROM users WHERE email = ?',
                [$email]);
    $hash = $user['password_hash'] ?? $dummy;

    if (!password_verify($password, $hash) || $user === null) {
        run('INSERT INTO login_attempts (email, ip) VALUES (?, ?)', [$email, $ip]);
        audit('login_failed', ['email' => $email]);
        return false;
    }

    if (password_needs_rehash($hash, HASH_ALGO, HASH_OPTIONS)) {
        run('UPDATE users SET password_hash = ? WHERE id = ?',
            [hash_password($password), $user['id']]);
    }

    run('DELETE FROM login_attempts WHERE email = ?', [$email]);
    session_regenerate_id(true);          // stops session fixation
    $_SESSION = [
        'user_id'      => $user['id'],
        'logged_in_at' => time(),
        'last_seen'    => time(),
    ];
    audit('login_ok');
    return true;
}
// endregion
// region: guard
function current_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    // Read the role on every request, so a change takes effect at once.
    return one('SELECT id, full_name, email, role FROM users WHERE id = ?',
               [$_SESSION['user_id']]);
}

function require_login(): array
{
    return current_user() ?? redirect('login.php');
}

function require_role(string ...$roles): array
{
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        audit('access_denied', ['page' => $_SERVER['SCRIPT_NAME']]);
        abort(403, 'You do not have permission to open this page.');
    }
    return $user;
}
// endregion
// region: owner
/** Load a booking only if this user may manage it. */
function booking_for(array $user, int $id): array
{
    $booking = one('SELECT * FROM bookings WHERE id = ?', [$id]);
    $allowed = $booking !== null
        && ($booking['user_id'] === $user['id'] || $user['role'] === 'admin');

    if (!$allowed) {
        audit('access_denied', ['booking' => $id]);
        abort(404, 'Booking not found.');
    }
    return $booking;
}
// endregion
