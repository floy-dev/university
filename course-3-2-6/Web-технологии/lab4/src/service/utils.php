<?php

function stringCase(int $n, string $first, string $second, string $third): string
{
    $base = $n;
    $n = abs($n) % 100;
    $n1 = $n % 10;

    if ($n > 10 && $n < 20) {
        return "$base $first";
    } elseif ($n1 > 1 && $n1 < 5) {
        return "$base $second";
    } elseif ($n1 === 1) {
        return "$base $third";
    }

    return "$base $first";
}