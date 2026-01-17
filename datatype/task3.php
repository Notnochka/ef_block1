<?php
declare(strict_types=1);

function calculateTax(float $price, float $taxRate): float {
    return round($price * (1 + $taxRate), 2);
}

//echo calculateTax(100, 0.2);
//echo calculateTax(50, 0.15);
//echo calculateTax(99.99, 0.05);
