<?php
// koneksi ke database sponsor
// kalo password mysql kamu beda, ganti disini

$host     = "localhost";
$username = "root";
$password = "";
$database = "sponsor";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
