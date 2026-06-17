<?php
// proses simpan data formulir sponsor ke tabel profil
require_once "includes/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil & bersihkan input
    $nama_bisnis   = mysqli_real_escape_string($koneksi, $_POST['nama_bisnis']);
    $nama_depan    = mysqli_real_escape_string($koneksi, $_POST['nama_depan']);
    $nama_belakang = mysqli_real_escape_string($koneksi, $_POST['nama_belakang']);
    $email         = mysqli_real_escape_string($koneksi, $_POST['email']);
    $kode_area     = mysqli_real_escape_string($koneksi, $_POST['kode_area']);
    $nomor_telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);

    // Validasi sederhana
    if (empty($nama_bisnis) || empty($nama_depan) || empty($nama_belakang) ||
        empty($email) || empty($kode_area) || empty($nomor_telepon)) {

        echo "<script>alert('Semua field wajib diisi!'); window.location.href='index.php';</script>";
        exit;
    }

    // Query insert menggunakan prepared statement (lebih aman)
    $query = "INSERT INTO profil (nama_bisnis, nama_depan, nama_belakang, email, kode_area, nomor_telepon)
              VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssssss",
        $nama_bisnis, $nama_depan, $nama_belakang, $email, $kode_area, $nomor_telepon
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Formulir berhasil dikirim!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "'); window.location.href='index.php';</script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
}
?>
