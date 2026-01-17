<?php

function calculatePrice(int $basePrice, int $discount, int $tax) {
    $afterDiscount = $basePrice * (100 - $discount) / 100;
    return $afterDiscount * (100 + $tax) / 100;
}

//echo calculatePrice(basePrice: 1000, discount: 10, tax: 5);
//echo calculatePrice(tax: 5, discount: 10, basePrice: 2000);
