<?php 
require_once '../includes/auth.php';
require_once '../config/database.php';

// Menangkap filter tahun jika ada, default adalah tahun saat ini
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query mengambil data pembayaran berdasarkan tahun yang difilter
$query_laporan = "SELECT p.*, wp.nop, wp.nama, wp.dusun FROM pembayaran p 
                  JOIN wajib_pajak wp ON p.wajib_pajak_id = wp.id 
                  WHERE p.tahun = '$filter_tahun' 
                  ORDER BY p.tanggal_bayar DESC";
$result_laporan = mysqli_query($koneksi, $query_laporan);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3">
    <h1 class="h3 fw-bold">Laporan Realisasi PBB</h1>
    <button onclick="window.print()" class="btn btn-success px-4" style="background-color:#6B8E7A; border-color:#6B8E7A; border-radius:12px;">
        Cetak Laporan
    </button>
</div>

<div class="card p-3 mb-4 no-print">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-3">
            <label class="form-label text-muted small fw-bold">Pilih Tahun Pajak</label>
            <select name="tahun" class="form-select" onchange="this.form.submit()">
                <?php 
                $thn_skrg = date('Y');
                for($i = $thn_skrg; $i >= $thn_skrg - 5; $i--): 
                ?>
                    <option value="<?= $i; ?>" <?= $filter_tahun == $i ? 'selected' : ''; ?>><?= $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </form>
</div>

<div class="card p-4 print-area">
    <div class="text-center mb-4 print-only">
        <h4 class="fw-bold mb-1">LAPORAN REALISASI PEMBAYARAN PBB</h4>
        <h5 class="fw-bold mb-1">DESA SIPBB</h5>
        <p class="text-muted small">Tahun Pajak: <?= $filter_tahun; ?></p>
        <hr style="border-top: 2px solid #374151;">
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>NOP</th>
                    <th>Nama Wajib Pajak</th>
                    <th>Dusun</th>
                    <th>Tanggal Bayar</th>
                    <th>Nominal Pokok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $total_penerimaan = 0;
                if(mysqli_num_rows($result_laporan) > 0):
                    while($row = mysqli_fetch_assoc($result_laporan)):
                        $total_penerimaan += $row['nominal'];
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-bold"><?= $row['nop']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['dusun']; ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_bayar'])); ?></td>
                        <td>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                        <td><span class="text-success fw-bold"><?= $row['status']; ?></span></td>
                    </tr>
                <?php 
                    endwhile;
                else: 
                ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data realisasi pembayaran di tahun <?= $filter_tahun; ?>.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($total_penerimaan > 0): ?>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="5" class="text-end">Total Realisasi Penerimaan:</td>
                    <td colspan="2" class="text-success">Rp <?= number_format($total_penerimaan, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<style>
@media print {
    body { background-color: #ffffff; color: #000000; }
    .no-print, .sidebar, .btn, form { display: none !important; }
    .col-md-10 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; padding: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
    .print-only { display: block !important; }
}
.print-only { display: none; }
</style>

<?php include '../includes/footer.php'; ?>