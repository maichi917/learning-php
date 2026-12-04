<?php
class Person {
    public function greet() {
        return "Hello!";
    }
}

# クラスのインスタンスを作成
$person = new Person();
# Personクラスのインスタンスに対してgreetメソッドを呼び出す
echo $person->greet() . "\n";

# 実行結果
# Hello!