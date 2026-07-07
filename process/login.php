<?php
session_start();
// Hubungkan ke konfigurasi database
require_once '../config/database.php';

if (isset($_POST['login'])) {
    // Menghapus spasi di awal/akhir input dan mengamankan string
    $username = trim(mysqli_real_escape_string($koneksi, $_POST['username']));
    $password = trim($_POST['password']);

    // Ambil data user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password hash
        if (password_verify($password, $row['password'])) {
            // Jika cocok, buat session login
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            
            // Alihkan ke dashboard
            header("Location: ../pages/dashboard.php");
            exit;
        }
    }
    
    // Jika gagal, kembalikan ke halaman login dengan pesan error
    header("Location: ../login.php?pesan=gagal");
    exit;
}
?>