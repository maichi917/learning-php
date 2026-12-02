<?php
$associative_array1 = [ "name" => "Alice", "age" => 30 ];
$associative_array2 = [ "city" => "Wonderland" ];
$associative_array3 = [ "name" => "Bob", "age" => 20 ];

# array_mergeで連想配列を結合する
$merged_associative_array = array_merge($associative_array1, $associative_array2);
print_r($merged_associative_array);

# array_mergeでキーが重複する場合、後の配列の値で上書きされる
$merged_associative_array_with_conflict = array_merge($associative_array1, $associative_array3);
print_r($merged_associative_array_with_conflict);
