<?php
$number = 113321;
$str = (string)$number;
$length = strlen($str);
$half = $length / 2;

$sumFirst = 0;
$sumLast = 0;

for ($i = 0; $i < $length; $i++) {
    if ($i < $half) {
        $sumFirst += $str[$i];
    } else {
        $sumLast += $str[$i];
    }
}

echo ($sumFirst == $sumLast) ? "Равны" : "Не равны";
?>