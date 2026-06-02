<?php
$host = "localhost";
$user = "root";       // Default XAMPP
$pass = "";           // Default XAMPP (kosong)
$db   = "db_himahei"; // Nama database Anda

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>