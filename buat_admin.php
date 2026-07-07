<?php
// 1. Hubungkan ke konfigurasi database
require_once 'config/database.php';

// 2. Bersihkan data user lama agar tidak terjadi duplikasi/bentrok
mysqli_query($koneksi, "TRUNCATE TABLE users");

// 3. Siapkan data admin baru yang bersih
$nama = "Admin Desa";
$username = "admin";
$password_polos = "admin123";

// 4. Generate hash password menggunakan algoritma standar PHP (Bcrypt)
// Ini menghasilkan string 60 karakter yang aman untuk disimpan di database
$password_hash = password_hash($password_polos, PASSWORD_DEFAULT);

// 5. Masukkan data admin baru ke dalam tabel 'users'
$query = "INSERT INTO users (nama, username, password) VALUES ('$nama', '$username', '$password_hash')";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Akun Admin - SIPBB Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background-color: #F8F8F6;">

<div class="card p-4 text-center" style="width: 100%; max-width: 450px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.05);">
    <?php if (mysqli_query($koneksi, $query)) : ?>
        <h4 class="fw-bold mb-3" style="color: #6B8E7A;">Sukes! Akun Berhasil Dibuat</h4>
        <p class="text-muted small mb-4">Data pengguna lama telah dibersihkan dan diganti dengan akun segar ini:</p>
        
        <div class="p-3 bg-light text-start mb-4" style="border-radius: 12px; border: 1px solid #E5E7EB;">
            <div class="mb-2">
                <small class="text-muted d-block">Username:</small>
                <strong class="text-dark">admin</strong>
            </div>
            <div>
                <small class="text-muted d-block">Password:</small>
                <strong class="text-dark">admin123</strong>
            </div>
        </div>

        <a href="login.php" class="btn btn-primary w-100 py-2" style="background-color: #6B8E7A; border-color: #6B8E7A; border-radius: 12px;">
            Buka Halaman Login
        </a>
    <?php else : ?>
        <h4 class="fw-bold text-danger mb-3">Gagal Membuat Akun</h4>
        <div class="alert alert-danger text-start small">
            <?= mysqli_error($koneksi); ?>
        </div>
        <a href="index.php" class="btn btn-secondary w-100 py-2" style="border-radius: 12px;">Kembali</a>
    <?php endif; ?>
</div>

</body>
</html>