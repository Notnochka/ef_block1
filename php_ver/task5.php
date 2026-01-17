<?php

function getUserEmail(object $user): string {
    return isset($user->profile) && $user->profile instanceof stdClass && isset($user->profile->email)
        ? $user->profile->email
        : 'Email не найден';
}

//$user = (object)[
//    'profile' => (object)[
//        'email' => 'test@example.com'
//    ]
//];
//echo getUserEmail($user);

//$user = (object)[
//    'profile' => null
//];
//echo getUserEmail($user);
