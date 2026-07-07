<?php

function RouteRandomPass($length) {
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $password = "";
    $charsLength = strlen($chars);

    for ($i = 0; $i < $length; $i++) {
        $randomIndex = rand(0, $charsLength - 1);
        $password .= $chars[$randomIndex];
    }

    return $password;
}

echo "Random Password (9 chars): " . RouteRandomPass(9);
echo "<br>";
echo "Random Password (14 chars): " . RouteRandomPass(14);

?>