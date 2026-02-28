<?php
$people = ["Taro", "Jiro", "Saburo"];
array_push($people,"Siro");
var_dump($people). "<br>";
$ninzu = count($people);
echo "現在の人数は" . $ninzu . "人です";
$people[1] = "Hanako";
var_dump($people);
$people = [
    "person1" => "Taro",
    "person2" => "Jiro",
    "person3" => "Saburo"
];
var_dump($people);
$user = [
    "name" => "太郎",
    "age" => 25,
    "gender" => "男性"
];
echo $user["name"] . "さんの年齢は" . $user["age"] . "歳です。";
$score  = [
    "math" => 80,
    "english" => 90
];
echo "数学の点数は" . $score["math"] . "点です";
$people = [
    [
        "last_name" => "山田",
        "first_name" => "太郎",
        "age" => 29,
        "gender" => "男性"

    ],
    [
        "last_name" => "鈴木",
        "first_name" => "次郎",
        "age" => 25,
        "gender" => "男性"
    ],
    [
        "last_name" => "佐藤",
        "first_name" => "花子",
        "age" => 20,
        "gender" => "女性"
    ] 
];
echo $people[0]["last_name"];

$score = [
    "math" => 80,
    "english" => 90,
    "Japanese_language" => 70
    ];
$score["science"] = 75;
$total = 0;
foreach ($score as $subject => $point){
    echo $subject .  "の点数は" . $point . "点です<br>";
    $total += $point;
}
$ave = $total / count($score);
echo "全教科の合計点は" . $total . "です。<br>" . "平均点は" . $ave . "です。<br>";

$people =["Taro","Jiro","Saburo"];
foreach ($people as $person){
    echo $person . "<br>";
}
$people  = [
    ["Taro",25,"men"],
    ["Jiro",20,"men"],
    ["hanako",16,"women"]
];
foreach ($people as $person){
    echo $person[0] . "(" . $person[1] . "歳" . $person[2] . ")<br>";
}
