<?php
// Data dari Panel Hosting InfinityFree Anda
$host     = "sql212.infinityfree.com"; // MySQL Hostname
$user     = "if0_41834701";             // MySQL Username
$pass     = "74WC9x4sDn9d";             // MySQL Password
$db_name  = "if0_41834701_db_psi_sidoarjo"; // Ganti 'db_psi_sidoarjo' sesuai nama DB yang Anda buat di panel

$conn = mysqli_connect($host, $user, $pass, $db_name);

// Cek Koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
