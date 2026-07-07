<?php

function sortMyArray($arr) {
    sort($arr);
    
    foreach ($arr as $num) {
        echo $num . " ";
    }
}

$tests = array(6, 54, 9, 17, 12, 9, 1);

echo "Output: <br>";
sortMyArray($tests);

?>