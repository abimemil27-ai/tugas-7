<?php
// Deteksi apakah dijalankan di CLI atau web browser
$is_cli = (php_sapi_name() === 'cli');
$nl = $is_cli ? PHP_EOL : '<br>';

// Fungsi bantu: tampilkan angka tanpa .0 bila bilangan bulat
function fmt($n) {
    if (is_float($n) && floor($n) == $n) return (int)$n;
    return $n;
}

/* ============================
   1) Menghitung luas persegi
   ============================ */
$sisi = 5;                        // contoh input
$luas_persegi = $sisi * $sisi;   // logika: sisi × sisi

echo "Menghitung luas persegi:{$nl}";
echo "Rumus: luas = sisi × sisi{$nl}";
echo "Langkah: sisi = {$sisi} → {$sisi} × {$sisi} = " . fmt($luas_persegi) . "{$nl}{$nl}";

/* ===========================================
   2) Menghitung sisi miring segitiga siku2
   (menggunakan Teorema Pythagoras: c = √(a² + b²))
   =========================================== */
$a = 3;   // alas (contoh)
$b = 4;   // tinggi (contoh)

$a_sq = $a * $a;       // a²
$b_sq = $b * $b;       // b²
$sum   = $a_sq + $b_sq;
$sisi_miring = sqrt($sum);

echo "Menghitung sisi miring segitiga siku-siku:{$nl}";
echo "Rumus: sisi_miring = √(a² + b²){$nl}";
echo "Langkah detail:{$nl}";
echo " - a = {$a} → a² = {$a} × {$a} = " . fmt($a_sq) . "{$nl}";
echo " - b = {$b} → b² = {$b} × {$b} = " . fmt($b_sq) . "{$nl}";
echo " - Jumlah = " . fmt($a_sq) . " + " . fmt($b_sq) . " = " . fmt($sum) . "{$nl}";
echo " - √" . fmt($sum) . " = " . fmt($sisi_miring) . "{$nl}";
?>
