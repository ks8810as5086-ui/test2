<?php
for ($i = 2; $i <= 10; $i += 2) {
    echo $i . "<br>";
}
for ($num = 5; $num >= 1; $num--) {
    if ($num === 3) {
        echo "ラッキー<br>";
    }else{
    echo $num . "<br>";
    }
}
$count = 0;
while ($count <= 100){
    if ($count == 20) {
        break;
    }if ($count % 3 == 0) {
        $count++;
        continue;
    }
    echo $count . "<br>";
    $count++;
}
$i = 0;
do {
    echo $i . "<br>";
    $i++;
}while ($i < 5);
$num = 0;
do {
    echo "num =" . $num . "<br>";
    $num++;
}while($num < 3);

$Fizz = "Fizz";
$Buzz = "Buzz";
$FizzBuzz = "FizzBuzz";
for ($i = 1; $i <= 50; $i += 1){
    if ($i % 15 === 0){
        echo $FizzBuzz . "<br>";
    }elseif ($i % 3 === 0){
        echo $Fizz . "<br>";
    }elseif ($i % 5 === 0){
        echo $Buzz . "<br>";
    }else{
        echo $i . "<br>";
    }
}
for ($dan = 1; $dan <= 9; $dan++){
    for ($j = 1; $j <= 9; $j++){
        $result = $dan * $j;
        echo $dan . "×" . $j . "=" . $result . "|";
    }
    echo "<br>";
}
for ($i = 1; $i <= 5; $i += 1){
    for ($j = 1; $j <= $i; $j += 1){
        echo "*";
    }
    echo "<br>";
}
for ($i = 5; $i >= 1; $i -= 1){
    for ($j = 1; $j <= $i; $j += 1){
        echo "●";
    }
    echo "<br>";
}
for ($i = 1; $i < 6; $i++) {
  for ($j = 1; $j < 6; $j++) {
    echo "●";
  }
  echo "<br />";
}

