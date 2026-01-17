<?php
declare(strict_types=1);

function getUserEmails(array $users): array {
    return array_column($users, 'email');
}

//$users = [
//    ['id' => 1, 'name' => 'Alice', 'email' => 'alice@example.com'],
//    ['id' => 2, 'name' => 'Bob', 'email' => 'bob@example.com'],
//];

//print_r(getUserEmails($users));
