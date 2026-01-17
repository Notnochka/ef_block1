<?php

function checkNumber(int $number): string {
    if ($number > 0) {
        return "Положительное";
    } else if ($number < 0) {
        return "Отрицательное";
    } else {
        return "Ноль";
    }
}

//echo checkNumber(10);
//echo checkNumber(-5);
//echo checkNumber(0);
