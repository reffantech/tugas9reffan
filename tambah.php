<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $merk    = $_POST['merk'];
    $tipe    = $_POST['tipe'];
    $ram     = $_POST['ram'];
    $storage = $_POST['storage'];
    $harga   = $_POST['harga'];

    $query = mysqli_query($koneksi, "INSERT INTO handpone (merk, tipe, ram, storage, harga) 
                                     VALUES ('$merk','$tipe','$ram','$storage','$harga')");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "Gagal menambahkan data!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Handphone</title>
</head>
<body>
    <h2>Tambah Handphone</h2>
    <form method="post">
        <label>Merk:</label><br>
        <input type="text" name="merk" required><br><br>

        <label>Tipe:</label><br>
        <input type="text" name="tipe" required><br><br>

        <label>RAM:</label><br>
        <input type="text" name="ram" required><br><br>

        <label>Storage:</label><br>
        <input type="text" name="storage" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>
