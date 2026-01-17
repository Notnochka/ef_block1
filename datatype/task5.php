<?php

declare(strict_types=1);

function formatValue(int|float|string $line): string {
    return (string)$line;
}

//echo formatValue(100);
//echo formatValue(99.99);
//echo formatValue("hello");
//echo formatValue(true);
