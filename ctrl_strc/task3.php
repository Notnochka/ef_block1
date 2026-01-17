<?php

function printNumbers(int $n): void {
    for ($i = 1; $i <= $n; $i++) {
        echo $i . PHP_EOL;
    }
}

//printNumbers(5);