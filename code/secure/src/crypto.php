<?php
declare(strict_types=1);

/** Encrypt with XChaCha20-Poly1305. $key must hold 32 random bytes. */
function encrypt_value(string $plain, string $key, string $context): string
{
    $size = SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES;
    $nonce = random_bytes($size);                 // new for every message
    $cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
        $plain, $context, $nonce, $key);
    return base64_encode($nonce . $cipher);
}

function decrypt_value(string $stored, string $key, string $context): string
{
    $size = SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES;
    $raw = base64_decode($stored, true);
    if ($raw === false || strlen($raw) < $size) {
        throw new RuntimeException('Damaged ciphertext.');
    }
    $plain = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
        substr($raw, $size), $context, substr($raw, 0, $size), $key);
    if ($plain === false) {
        throw new RuntimeException('Ciphertext was changed, or wrong key.');
    }
    return $plain;
}
