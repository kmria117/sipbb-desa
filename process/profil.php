<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

if (isset($_POST['update_profil'])) {
    $user_id = $_SESSION['user_id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_baru = $_POST['password'];

    // Jika password diisi, lakukan validasi panjang karakter dan enkripsi ulang
    if (!empty($password_baru)) {
        if (strlen($password_baru) < 8) {
            header("Location: ../pages/profil.php?error=password_pendek");
            exit;
        }
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama='$nama', username='$username', password='$password_hash' WHERE id='$user_id'";
    } else {
        // Jika password kosong, update nama dan username saja
        $query = "UPDATE users SET nama='$nama', username='$username' WHERE id='$user_id'";
    }

    if (mysqli_query($koneksi, $query)) {
        // Segera perbarui nama session agar display nama di dashboard ikut berubah
        $_SESSION['nama'] = $nama;
        header("Location: ../pages/profil.php?status=sukses");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>