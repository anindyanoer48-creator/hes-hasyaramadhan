<?php
session_start();
session_unset();
session_destroy(); // Menghapus semua session

header("Location: login.php"); // Alihkan kembali ke halaman login
exit;
?>