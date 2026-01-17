<?php

function calculateDiscount(int $price, int $discount = 10): int {
    return $price * (100 - $discount) / 100;
}

//echo calculateDiscount(price: 1000);
//echo calculateDiscount(price: 2000, discount: 20);
