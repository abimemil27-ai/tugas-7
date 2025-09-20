<?php
// cek apakah ada data GET yang dikirim
$nama = isset($_GET['nama']) ? $_GET['nama'] : "";
$usia = isset($_GET['usia']) ? $_GET['usia'] : "";

if (!empty($nama) && !empty($usia)) {
    echo "Selamat datang, " . $nama . "<br>";
    echo "Usia anda sekarang adalah " . $usia . " tahun.";
} else {
    echo "Data belum lengkap. Silakan isi form terlebih dahulu.";
}
?>
