<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<div class="col-md-2 d-none d-md-block sidebar px-0 pt-3">
    <div class="px-4 mb-4">
        <h5 class="fw-bold text-success" style="color: #6B8E7A !important;">SIPBB Desa</h5>
        <small class="text-muted">Sistem Pajak Bumi & Bangunan</small>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'wajib_pajak.php' ? 'active' : '' ?>" href="wajib_pajak.php">Data Wajib Pajak</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'pembayaran.php' ? 'active' : '' ?>" href="pembayaran.php">Pembayaran</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'laporan.php' ? 'active' : '' ?>" href="laporan.php">Laporan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'profil.php' ? 'active' : '' ?>" href="profil.php">Profil</a>
        </li>
        <li class="nav-item mt-4">
            <a class="nav-link text-danger logout-btn" href="../logout.php">Logout</a>
        </li>
    </ul>
</div>
<div class="col-md-10 col-sm-12 p-4">