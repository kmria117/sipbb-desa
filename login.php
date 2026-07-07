<?php
session_start();
if (isset($_SESSION['login'])) { header("Location: pages/dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIPBB Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
<div class="card p-4" style="width: 100%; max-width: 400px;">
    <div class="text-center mb-4">
        <h4 class="fw-bold" style="color: #6B8E7A;">SIPBB Desa</h4>
        <small class="text-muted">Silahkan masuk menggunakan akun admin</small>
    </div>
    
    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
        <div class="alert alert-danger text-center py-2" style="border-radius: 12px;">Username atau password salah!</div>
    <?php endif; ?>

    <form action="process/login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autocomplete="off">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100 py-2 mt-2">Masuk</button>
    </form>
</div>
</body>
</html>