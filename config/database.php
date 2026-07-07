<?php
// Koneksi database menggunakan MySQLi Procedural agar mudah dipahami mahasiswa
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sipbb";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>