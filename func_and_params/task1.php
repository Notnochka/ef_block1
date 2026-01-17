<?php

function greetUser(string $name, string $lang = 'ru'): string {
    $prefix = match($lang) {
        'en' => "Hello",
        'ru' => "Привет"
    };
    return "$prefix, $name!";
}

//echo greetUser("Иван");
//echo greetUser("John", "en");
