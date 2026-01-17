<?php

function generatePassword(int $length = 8, bool $includeNumbers = true, bool $includeSpecialChars = false): string {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    if ($includeNumbers) {
        $chars .= '0123456789';
    }
    if ($includeSpecialChars) {
        $chars .= '!@#$%^&*()';
    }
    $password = '';
    $max = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, $max)];
    }
    return $password;
}

//echo generatePassword();
//echo generatePassword(length: 12, includeSpecialChars: true);