<!DOCTYPE html>
<html>
<head>
    <title>Validasi Form</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>

<?php
// Inisialisasi variabel error dan input
$nameErr = $emailErr = $phoneErr = "";
$name = $email = $phone = $address = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi Nama
    if (empty($_POST["name"])) {
        $nameErr = "Tidak boleh kosong";
    } else {
        $name = test_input($_POST["name"]);
    }

    // Validasi Email
    if (empty($_POST["email"])) {
        $emailErr = "Tidak boleh kosong";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Format email salah";
    } else {
        $email = test_input($_POST["email"]);
    }

    // Validasi Telepon
    if (empty($_POST["phone"])) {
        $phoneErr = "Tidak boleh kosong";
    } elseif (!is_numeric($_POST["phone"])) {
        $phoneErr = "Nomor HP hanya boleh angka";
    } else {
        $phone = test_input($_POST["phone"]);
    }

    // Alamat (boleh kosong)
    if (!empty($_POST["address"])) {
        $address = test_input($_POST["address"]);
    }
}

// Fungsi membersihkan input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<h2>Form Input dengan Validasi</h2>
<p><span class="error">* wajib diisi</span></p>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Nama: <input type="text" name="name" value="<?php echo $name; ?>">
    <span class="error">* <?php echo $nameErr;?></span>
    <br><br>

    Email: <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error">* <?php echo $emailErr;?></span>
    <br><br>

    Telepon: <input type="text" name="phone" value="<?php echo $phone; ?>">
    <span class="error">* <?php echo $phoneErr;?></span>
    <br><br>

    Alamat: <textarea name="address" rows="3" cols="40"><?php echo $address; ?></textarea>
    <br><br>

    <input type="submit" value="Submit">
</form>

<?php
// Jika tidak ada error, tampilkan input user
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($nameErr) && empty($emailErr) && empty($phoneErr)) {
    echo "<h2>Data Anda:</h2>";
    echo "Nama: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Telepon: " . $phone . "<br>";
    echo "Alamat: " . $address . "<br>";
}
?>

</body>
</html>
