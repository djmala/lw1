<?php
$num = 33;

if (($num % 3 === 0 && $num % 5 === 0) && $num !== 0) {
    echo "Делится на 3 и на 5 одновременно" . PHP_EOL;
} elseif ($num % 3 === 0 && $num !== 0) {
    echo "Делится на 3" . PHP_EOL;
} elseif ($num % 5 === 0 && $num !== 0) {
    echo "Делится на 5" . PHP_EOL;
} else {
    echo "Не делится ни на 3, ни на 5";
}