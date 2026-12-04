<?php
class Person {
    # データを保持するためのプロパティを定義
    private $name;
    private $age;

    # __constructでnameとageの初期値を設定
    public function __construct($name, $age) {
        # プロパティに引数の値を代入
        $this->name = $name;
        $this->age = $age;
    }

    # infoメソッドでnameとageを返す
    public function info() {
        return "{$this->name}, {$this->age}歳";
    }
}

$person = new Person("太郎", 30);   // インスタンス生成（__constructが呼ばれ、name・ageがセットされる）
var_dump($person);                  // 中身を確認

echo $person->info() . "\n";        // info()を呼んで「太郎, 30歳」を表示

# 実行結果
# object(Person)#1 (2) {
#   ["name":"Person":private]=>
#   string(6) "太郎"
#   ["age":"Person":private]=>
#   int(30)
# }
#
# 太郎, 30歳
