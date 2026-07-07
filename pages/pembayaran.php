<?php 
require_once '../includes/auth.php';
require_once '../config/database.php';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3">
    <h1 class="h3 fw-bold">Transaksi Pembayaran PBB</h1>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Pencatatan Baru</h5>
            <form id="formPembayaran" action="../process/pembayaran.php?action=add" method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Cari Wajib Pajak (NOP / Nama)</label>
                    <select name="wajib_pajak_id" id="wajib_pajak_id" class="form-select" required>
                        <option value="">-- Pilih Wajib Pajak --</option>
                        <?php 
                        $wp_list = mysqli_query($koneksi, "SELECT id, nop, nama, nominal_pbb FROM wajib_pajak");
                        while($wp = mysqli_fetch_assoc($wp_list)):
                        ?>
                            <option value="<?= $wp['id']; ?>" data-nominal="<?= (int)$wp['nominal_pbb']; ?>">
                                <?= $wp['nop']; ?> - <?= $wp['nama']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Pajak</label>
                    <select name="tahun" id="tahun_pajak" class="form-select" required>
                        <option value="">-- Pilih Wajib Pajak Dahulu --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal PBB (Rp)</label>
                    <input type="number" name="nominal" id="nominal_bayar" class="form-control" required placeholder="Otomatis terisi">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>

                <button type="submit" name="submit_pembayaran" id="btnSimpan" class="btn btn-primary w-100 py-2 mt-2">Simpan Pembayaran</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Riwayat Transaksi Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                    <thead>
                        <tr>
                            <th>NOP</th>
                            <th>Nama</th>
                            <th>Tahun</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query_bayar = "SELECT p.*, wp.nop, wp.nama FROM pembayaran p 
                                        JOIN wajib_pajak wp ON p.wajib_pajak_id = wp.id 
                                        ORDER BY p.id DESC";
                        $result_bayar = mysqli_query($koneksi, $query_bayar);
                        if(mysqli_num_rows($result_bayar) > 0):
                            while($row = mysqli_fetch_assoc($result_bayar)):
                        ?>
                            <tr>
                                <td class="fw-bold"><?= $row['nop']; ?></td>
                                <td><?= $row['nama']; ?></td>
                                <td><?= $row['tahun']; ?></td>
                                <td>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_bayar'])); ?></td>
                                <td><span class="badge bg-success-subtle text-success p-2" style="border-radius:8px;"><?= $row['status']; ?></span></td>
                                <td>
                                    <a href="../process/pembayaran.php?action=delete&id=<?= $row['id']; ?>" class="btn btn-sm btn-danger btn-hapus" style="border-radius:8px;">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else: 
                        ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada transaksi pembayaran.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const selectWp = document.getElementById('wajib_pajak_id');
    const selectTahun = document.getElementById('tahun_pajak');
    const inputNominal = document.getElementById('nominal_bayar');

    selectWp.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const nominal = selectedOption.getAttribute('data-nominal');
        
        inputNominal.value = nominal ? nominal : '';
        selectTahun.innerHTML = '<option value="">-- Memuat Tahun... --</option>';
        
        const wpId = this.value;
        if (!wpId) {
            selectTahun.innerHTML = '<option value="">-- Pilih Wajib Pajak Dahulu --</option>';
            return;
        }

        fetch(`../process/pembayaran.php?action=get_available_years&wp_id=${wpId}`)
            .then(response => response.json())
            .then(data => {
                selectTahun.innerHTML = '<option value="">-- Pilih Tahun --</option>';
                if (data.tahun_list && data.tahun_list.length > 0) {
                    data.tahun_list.forEach(tahun => {
                        const option = document.createElement('option');
                        option.value = tahun;
                        const tahunSekarang = new Date().getFullYear();
                        if (tahun < tahunSekarang) {
                            option.textContent = tahun + " (Tunggakan)";
                        } else {
                            option.textContent = tahun + " (Tahun Berjalan)";
                        }
                        selectTahun.appendChild(option);
                    });
                }
            })
            .catch(err => {
                console.error("Gagal memuat tahun:", err);
                selectTahun.innerHTML = '<option value="">Gagal memuat data</option>';
            });
    });
});
</script>

<?php include '../includes/footer.php'; ?>