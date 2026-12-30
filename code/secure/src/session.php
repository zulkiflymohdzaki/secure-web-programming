<?php
declare(strict_types=1);

const IDLE_LIMIT = 30 * 60;           // 30 minutes without a request
const ABSOLUTE_LIMIT = 8 * 60 * 60;   // 8 hours after login

function start_secure_session(): void
{
    ini_set('session.use_strict_mode', '1');
    session_name(is_https() ? '__Host-session' : 'session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    $now = time();
    $idle = $now - ($_SESSION['last_seen'] ?? $now);
    $age = $now - ($_SESSION['logged_in_at'] ?? $now);
    if ($idle > IDLE_LIMIT || $age > ABSOLUTE_LIMIT) {
        end_session();
        redirect('login.php');
    }
    $_SESSION['last_seen'] = $now;
}

function end_session(): void
{
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => 1, 'path' => $p['path'], 'secure' => $p['secure'],
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_destroy();
}
