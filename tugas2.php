<?php
$siswa = array(
    array(135410154, "Abim", "Teknik Kendaraan ringan"),
    array(135410155, "Farel", "Teknik Kendaraan ringan"),
    array(135410156, "Danil", "multi media"),
    array(135410157, "teknik", "komputer dam jaringan"),
);

for ($row = 0; $row < 4; $row++) {
    echo "<p><b>Siswa Index Ke-$row</b></p>";
    echo "<ul>";
    for ($col = 0; $col < 3; $col++) {
        echo "<li>".$siswa[$row][$col]."</li>";
    }
    echo "</ul>";
}
?>


