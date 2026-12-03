<?php
function greet() {
    $message = "Hello, PHP!";
    echo $message . "\n";
}

greet();
# 関数外で呼び出そうとするとエラーになる
echo $message;
