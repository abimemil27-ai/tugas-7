<?php
    $nilai = 10; // global scope

    function myTest() {
        // menggunakan $nilai di dalam fungsi ini akan menghasilkan error
        echo "<p>Variabel nilai di dalam fungsi adalah: $nilai</p>";
    }
    myTest();

    echo "<p>Variabek nilai di luar fungsi adalah: $nilai</p>";
?>