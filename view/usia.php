<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Cek kategori Usia Mahasiswa</h2>
<?php
// Sintaks dasar: output sederhana
echo "<p>Hello World! Selamat datang di dunia PHP.</p>";
?>
<hr>

<hr>
<form method="POST">
    <input type="text" placeholder="Masukkan nama Anda" name="nama" required>
    <input type="number" placeholder="Masukkan umur Anda" name="umur" required>
    <button type="submit" name="submit">Cek Status</button>
</form>
<?php
if (isset($_POST['submit'])) {
    $name = $_POST['nama'];
    $age = (int) $_POST['umur'];
if ($age < 13) {
    echo "Nama : $name <br>";
    echo "Umur : $age tahun <br>";
    echo "Kategori Usia : Anak-anak";
} elseif ($age <= 17) {
    echo "Nama : $name <br>";
    echo "Umur : $age tahun <br>";
    echo "Kategori Usia : Remaja";
} elseif ($age <= 59) {
    echo "Nama : $name <br>";
    echo "Umur : $age tahun <br>";
    echo "Kategori Usia : Dewasa";
} else {
    echo "Nama : $name <br>";
    echo "Umur : $age tahun <br>";
    echo "Kategori Usia : Lansia";
}
}
?>
</body>
</html>