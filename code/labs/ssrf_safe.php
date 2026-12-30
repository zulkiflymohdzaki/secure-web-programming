<?php
declare(strict_types=1);

const ALLOWED_HOSTS = ['calendar.example.edu'];

function fetch_calendar(string $url): string
{
    $u = Uri\WhatWg\Url::parse($url);      // null if the address is not valid
    $ok = $u !== null
        && $u->getScheme() === 'https'
        && in_array($u->getAsciiHost(), ALLOWED_HOSTS, true)
        && $u->getPort() === null
        && $u->getUsername() === null && $u->getPassword() === null;
    if (!$ok) {
        throw new InvalidArgumentException('That address is not allowed.');
    }

    $curl = curl_init($u->toAsciiString());
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,   // a redirect could leave the list
        CURLOPT_PROTOCOLS_STR  => 'https',
        CURLOPT_TIMEOUT        => 5,
    ]);
    $body = curl_exec($curl);
    if ($body === false || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) {
        throw new RuntimeException('The calendar is not available.');
    }
    return $body;
}
