<?php

$input = file(__DIR__."/input.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$count = array_count_values($input);

arsort($count);

$top3 = array_slice(array_keys($count), 0 , 3);

echo array_product($top3);

?>