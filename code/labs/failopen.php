<?php
// region: open
function is_blocked_open(callable $lookup, string $email): bool
{
    try {
        return $lookup($email);
    } catch (Throwable) {
        return false;          // VULNERABLE: an error means "not blocked"
    }
}
// endregion
// region: closed
function is_blocked_closed(callable $lookup, string $email): bool
{
    try {
        return $lookup($email);
    } catch (Throwable $ex) {
        error_log((string) $ex);
        return true;           // an error means "stop and investigate"
    }
}
// endregion
