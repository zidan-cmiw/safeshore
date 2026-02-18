<?php
// KONFIGURASI KONEKSI DATABASE
// CARA PAKAI:
// 1. Copy file ini dan rename menjadi "koneksi.php"
// 2. Sesuaikan konfigurasi database di bawah dengan setting kamu

$host = "localhost";           // host database kamu
$user = "root";                // username database kamu
$pass = "";                    // password database kamu
$db   = "safeshore_db";        // nama database kamu

// BUAT KONEKSI KE DATABASE
$conn = mysqli_connect($host, $user, $pass, $db);

// CEK KONEKSI
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
