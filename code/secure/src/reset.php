<?php
declare(strict_types=1);

// region: create
/** Create a single-use token. Only its hash is stored. */
function create_reset_token(int $userId): string
{
    $token = bin2hex(random_bytes(32));
    run('INSERT INTO password_resets (user_id, token_hash, expires_at)
         VALUES (?, ?, NOW() + INTERVAL 30 MINUTE)',
        [$userId, hash('sha256', $token)]);
    return $token;
}
// endregion
// region: use
/** Change the password if the token is valid, unused and in time. */
function reset_password(string $token, string $newPassword): bool
{
    $hash = hash('sha256', $token);
    db()->begin_transaction();
    try {
        $used = run('UPDATE password_resets SET used_at = NOW()
                     WHERE token_hash = ? AND used_at IS NULL
                       AND expires_at > NOW()', [$hash]);
        if ($used === 1) {
            run('UPDATE users u JOIN password_resets r ON r.user_id = u.id
                 SET u.password_hash = ? WHERE r.token_hash = ?',
                [hash_password($newPassword), $hash]);
        }
        db()->commit();
    } catch (Throwable $ex) {
        db()->rollback();
        throw $ex;
    }
    audit($used === 1 ? 'password_reset' : 'password_reset_failed');
    return $used === 1;
}
// endregion
