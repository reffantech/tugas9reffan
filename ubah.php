<?php
include "koneksi.php";

$id_hp = $_GET['id_hp'];
$sql = mysqli_query($koneksi, "SELECT * FROM handpone WHERE id_hp='$id_hp'");
$data = mysqli_fetch_assoc($sql);

if (isset($_POST['update'])) {
    $merk    = $_POST['merk'];
    $tipe    = $_POST['tipe'];
    $ram     = $_POST['ram'];
    $storage = $_POST['storage'];
    $harga   = $_POST['harga'];

    $query = mysqli_query($koneksi, "UPDATE handpone SET 
                merk='$merk', tipe='$tipe', ram='$ram', storage='$storage', harga='$harga' 
                WHERE id_hp='$id_hp'");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "Gagal mengubah data!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Handphone</title>
</head>
<body>
    <h2>Ubah Handphone</h2>
    <form method="post">
        <label>Merk:</label><br>
        <input type="text" name="merk" value="<?= $data['merk']; ?>" required><br><br>

        <label>Tipe:</label><br>
        <input type="text" name="tipe" value="<?= $data['tipe']; ?>" required><br><br>

        <label>RAM:</label><br>
        <input type="text" name="ram" value="<?= $data['ram']; ?>" required><br><br>

        <label>Storage:</label><br>
        <input type="text" name="storage" value="<?= $data['storage']; ?>" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" value="<?= $data['harga']; ?>" required><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
