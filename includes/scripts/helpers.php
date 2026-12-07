<?php

function isTextLengthInvalid($text, $min, $max)
{
    $length = strlen(trim((string) $text));

    return $length < $min || $length > $max;
}