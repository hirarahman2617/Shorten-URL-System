<?php

function generateShortCode($length = 6)
{
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    $shortCode = '';

    for ($i = 0; $i < $length; $i++) {

        $shortCode .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $shortCode;
}

?>