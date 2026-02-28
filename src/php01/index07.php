<?php
function sayHello($name){
    echo "こんにちは" . $name . "さん!<br>";
}
sayHello("太郎");
function outoputNumber($a){
    echo "引数の値は" . $a . "です";
    return;
}
outoputNumber(2);
function outputHello(){
    echo "Hello world<br>";
}
outputHello();
function getTaxPrice($price){
    return $price * 1.1;
}
$totla = getTaxPrice(1000);
echo $totla + 500 . "<br>";
function text($number1, $number2){
    $value = $number1 + $number2;
    return $value;
}
$total = text(2, 4);
echo $total . "<br>";
function checkSize($n1, $n2){
    $sum = $n1 + $n2;
    if ($sum >= 10){
        return "大きい";
    }else{
        return "小さい";
    }
}
$result = checkSize(5 , 7);
echo $result . "<br>";
$userPoint = 12;
$bonusPoint = 5;
function judge($userPoint, $bonusPoint){
    $sum = $userPoint + $bonusPoint;
    if ($sum >= 20){
        return "合格";
    }
    return "不合格";
}
$result = judge($userPoint, $bonusPoint);
echo $result . "<br>";
$userPoint = 2;
$bonusPoint = 3;
function checkcount($userPoint , $bonusPoint){
    $sum = $userPoint + $bonusPoint;
    return $sum;
}
$result = checkcount($userPoint , $bonusPoint);
echo "結果は" . $result . "<br>";
function checkPoint($n1,$n2){
    $sum = $n1 + $n2;
    if($sum >= 10000){
        return $sum . "：送料無料";
    }else{
        return $sum . "：送料別";
    }
}
$totalamount = checkPoint(5000, 6000);
echo $totalamount;
$myAge = 18;
function checkAge($myAge){
    if($myAge >= 65){
        return "シニア料金です";
    }elseif($myAge >= 20){
        return "大人料金です";
    }else{
        return "子ども料金です";
    }
}
$Ageconfirmation = checkAge($myAge);
echo $Ageconfirmation;
function score($score1,$score2,$score3){
    $sum = $score1 + $score2 + $score3;
        if ($sum >= 210){
            return "合計点は" . $sum . "なので合格です";
        }else{
            return "合計点は" . $sum . "なので不合格です";
        }
    }
$totalscore = score(90, 70, 50);
echo $totalscore . "<br>";
