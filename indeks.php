<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Handphone</title>
</head>
<body>
    <h2>Daftar Handphone</h2>
    <a href="tambah.php">+ Tambah Handphone</a>
    <br><br>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Merk</th>
            <th>Tipe</th>
            <th>RAM</th>
            <th>Storage</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = mysqli_query($koneksi, "SELECT * FROM handpone");
        while ($data = mysqli_fetch_assoc($sql)) {
            echo "<tr>
                <td>".$data['id_hp']."</td>
                <td>".$data['merk']."</td>
                <td>".$data['tipe']."</td>
                <td>".$data['ram']."</td>
                <td>".$data['storage']."</td>
                <td>".$data['harga']."</td>
                <td>
                    <a href='ubah.php?id_hp=".$data['id_hp']."'>Ubah</a> | 
                    <a href='hapus.php?id_hp=".$data['id_hp']."' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
