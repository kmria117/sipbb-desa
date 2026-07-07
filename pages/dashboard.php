<?php 
require_once '../includes/auth.php';
require_once '../config/database.php';

// Ambil Data Statistik
$total_wp = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM wajib_pajak"))['total'];
$sudah_bayar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(DISTINCT wajib_pajak_id) as total FROM pembayaran WHERE status='Lunas'"))['total'];
$belum_bayar = $total_wp - $sudah_bayar;

// Menghitung Total Tunggakan (Sederhana: Total Ketetapan WP yang belum dibayarkan)
$total_pbb_wp = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal_pbb) as total FROM wajib_pajak"))['total'] ?? 0;
$total_masuk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pembayaran WHERE status='Lunas'"))['total'] ?? 0;
$total_tunggakan = $total_pbb_wp - $total_masuk;

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h3 fw-bold">Dashboard</h1>
    <p class="text-muted">Selamat datang kembali, <strong><?= $_SESSION['nama']; ?></strong></p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted fw-medium">Total Wajib Pajak</small>
            <h3 class="fw-bold mt-1 text-dark"><?= $total_wp; ?> <span class="fs-6 text-muted font-normal">Orang</span></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted fw-medium">Sudah Bayar</small>
            <h3 class="fw-bold mt-1 text-success"><?= $sudah_bayar; ?> <span class="fs-6 text-muted font-normal">Orang</span></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted fw-medium">Belum Bayar</small>
            <h3 class="fw-bold mt-1 text-warning"><?= $belum_bayar; ?> <span class="fs-6 text-muted font-normal">Orang</span></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted fw-medium">Total Tunggakan</small>
            <h3 class="fw-bold mt-1 text-danger">Rp <?= number_format($total_tunggakan, 0, ',', '.'); ?></h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Grafik Status Pembayaran</h6>
            <canvas id="pembayaranChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('pembayaranChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Sudah Bayar (Orang)', 'Belum Bayar (Orang)'],
            datasets: [ {
                label: 'Jumlah Wajib Pajak',
                data: [<?= $sudah_bayar; ?>, <?= $belum_bayar; ?>],
                backgroundColor: ['#6B8E7A', '#E5E7EB'],
                borderColor: ['#6B8E7A', '#D1D5DB'],
                borderWidth: 1,
                borderRadius: 8
            } ]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>