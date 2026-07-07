<?php 
require_once '../includes/auth.php';
require_once '../config/database.php';

// Ambil data admin terbaru dari database
$user_id = $_SESSION['user_id'];
$admin = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id'"));

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3">
    <h1 class="h3 fw-bold">Pengaturan Profil</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Perbarui Akun Admin</h5>
            
            <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
                <div class="alert alert-success py-2 small mb-3" style="border-radius:12px;">Profil dan password berhasil diperbarui!</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 'password_pendek'): ?>
                <div class="alert alert-danger py-2 small mb-3" style="border-radius:12px;">Gagal! Password baru minimal harus 8 karakter.</div>
            <?php endif; ?>

            <form action="../process/profil.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($admin['nama']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($admin['username']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru (Kosongkan jika tidak diganti)</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password baru minimal 8 karakter">
                </div>
                <button type="submit" name="update_profil" class="btn btn-primary w-100 py-2 mt-2">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>