<?php
$associative_array = [
    "name" => "Alice",
    "age" => 30,
    "city" => "Wonderland"
];

# keyとvalueを繰り返し取得する
foreach ($associative_array as $key => $value) {
    echo "{$key}: {$value}" . PHP_EOL;
}
