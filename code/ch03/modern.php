<?php
declare(strict_types=1);

// Read from left to right: each result is passed to the next function.
$code = '  Computer Lab 3 '
    |> trim(...)
    |> strtolower(...)
    |> (fn (string $s): string => str_replace(' ', '-', $s));
echo $code, PHP_EOL;                              // computer-lab-3

// Keep a number inside limits.
echo clamp(75, min: 1, max: 40), PHP_EOL;         // 40

// Leave one argument open and fill it later.
$roomLabel = sprintf('Room %s has %d seats', ?, 8);
echo $roomLabel('A'), PHP_EOL;                    // Room A has 8 seats

// Read an address by the same rules that browsers use.
$url = new Uri\WhatWg\Url('https://ROOMS.example.edu:443/list?day=mon');
echo $url->getAsciiHost(), PHP_EOL;               // rooms.example.edu
