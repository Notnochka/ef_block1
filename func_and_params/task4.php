<?php

function formatText(string $text, bool $uppercase = false): string {
    return $uppercase ? strtoupper($text) : $text;
}

//echo formatText("hello");
//echo formatText("hello", true);
