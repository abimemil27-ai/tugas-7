<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["nama"])) {
        echo "Nama tidak boleh kosong!";
    } else {
        $nama = htmlspecialchars($_POST["nama"]);
        echo "Input valid. Halo, $nama!";
    }
}
?>
