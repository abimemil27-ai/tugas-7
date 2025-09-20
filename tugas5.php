<?php
// Program menghitung sisi miring, luas, dan keliling segitiga siku-siku

// input alas dan tinggi
$a = 3; 
$b = 4; 

// hitung sisi miring dengan pythagoras
$c = sqrt(($a * $a) + ($b * $b));

echo "Menghitung sisi miring segitiga siku-siku<br>";
echo "Rumus: c = √(a² + b²)<br>";
echo "a = $a, b = $b<br>";
echo "c = √(($a*$a) + ($b*$b)) = $c<br><br>";

// hitung luas segitiga
$luas = 0.5 * $a * $b;
echo "Menghitung luas segitiga<br>";
echo "Rumus: L = 1/2 × a × b<br>";
echo "L = 1/2 × $a × $b = $luas<br><br>";

// hitung keliling segitiga
$keliling = $a + $b + $c;
echo "Menghitung keliling segitiga<br>";
echo "Rumus: K = a + b + c<br>";
echo "K = $a + $b + $c = $keliling<br>";
?>
