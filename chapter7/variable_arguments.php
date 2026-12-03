<?php
# 可変長引数(...$args)で任意の数の引数を関数に渡す
function greet(...$names) {
    foreach ($names as $name) {
        echo "Hello, $name!\n";
    }
}

greet("Alice", "Bob", "Carol");
