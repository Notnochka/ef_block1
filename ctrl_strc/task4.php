<?php

function factorial(int $n): int {
    $result = 1;
    $i = 1;
    while ($i <= $n) {
        $result *= $i;
        $i++;
    }
    return $result;
}

//echo factorial(5);
//echo factorial(3);
//echo factorial(1);
//echo factorial(0);
