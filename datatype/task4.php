<?php
declare(strict_types=1);

function getNamesLength(array $names): array {
    return array_map(fn($name) => strlen($name), $names);
}

//print_r(getNamesLength(["Alice", "Bob", "Charlie"])); 
//rint_r(getNamesLength([123, "Bob", "Charlie"])); 
