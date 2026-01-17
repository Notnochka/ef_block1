<?php
declare(strict_types=1);

function squareNumbers(array $numbers): array {
    return array_map(fn($num) => $num ** 2, $numbers);
}

//print_r(squareNumbers([1, 2, 3, 4])); 
//print_r(squareNumbers([-2, 5, 10])); 
