<?php
$randomVar = mt_rand(100, 999);
$sum_index = array_sum(str_split($randomVar));
$rvrs = strrev($randomVar);
$digits = str_split((string)$randomVar);
arsort($digits);
$maxNum = implode($digits);

echo "Число - $randomVar, 
Сума цифр - $sum_index,
Цифри в зворотній послідовності - $rvrs, 
максимальне значення - $maxNum";
?>
