<?php

function getAgeCategory(int $age): string {
    return match (true) {
        $age <= 12 => 'Ребенок',
        $age <= 17 => 'Подросток',
        $age <= 64 => 'Взрослый',
        $age > 64  => 'Пожилой'
    };
}

//echo getAgeCategory(8);
//echo getAgeCategory(15);
//echo getAgeCategory(30);
//echo getAgeCategory(70);
