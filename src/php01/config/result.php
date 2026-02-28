<?php
$user_name = htmlspecialchars($_POST["user_name"], ENT_QUOTES);
print "私の名前は、" . $user_name . "<br>";
$set = htmlspecialchars($_POST["set"], ENT_QUOTES);
print "ご希望の商品は、" . $set . "<br>";
$orders =htmlspecialchars($_POST["orders"],ENT_QUOTES);
print "注文数は、" . $orders;