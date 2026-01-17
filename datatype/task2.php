<?php
declare(strict_types=1);

function isAdult(int $age): bool {
    return $age >= 18;
}

//echo isAdult(20);
//echo isAdult(17);
//echo isAdult('20');
