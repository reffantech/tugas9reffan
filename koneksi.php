<?php
$host = "localhost";
$user = "root"; // ganti sesuai user mysql
$pass = "";     // ganti sesuai password mysql
$db   = "db_handpone";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
