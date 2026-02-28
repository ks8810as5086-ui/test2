<?php
$a = 5;
if ( $a > 1 ){
echo "\$aは5です";
}
echo "<br>";
$a = 7;
if ($a === 5){
    echo "\$aは5です";
}else{
    echo "\$aは5以外です";
}
echo "<br>";
if ($a === 7){
    echo "\$aは7です";
}elseif ($a > 7){
    echo "\$aは7より大きいです";
}else {
    echo "\$aは7より小さいです";
}
echo "<br>";
$people = "Saburo";
switch ($people){
    case "Saburo":
        echo "三郎です";
        break;
    case "Jiro":
        echo "次郎です";
        break;
    case "Ichiro":
        echo "一郎です";
        break;
    default:
        echo "太郎です";
        break;
}
echo "<br>";
$a = 7;
$result = ($a === 7) ? "TRUE" : "FALSE";
echo $result;