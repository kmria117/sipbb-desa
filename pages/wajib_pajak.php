<?php 
require_once '../includes/auth.php';
require_once '../config/database.php';

// Fitur Pencarian Data
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$query_wp = "SELECT * FROM wajib_pajak";
if ($search != '') {
    $query_wp .= " WHERE nop LIKE '%$search%' OR nama LIKE '%$search%'";
}
$result_wp = mysqli_query($koneksi, $query_wp);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3">
    <h1 class="h3 fw-bold">Data Wajib Pajak</h1>
    <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah Wajib Pajak
    </button>
</div>

<div class="card p-3 mb-4">
    <form method="GET" action="" class="row g-2">
        <div class="col-md-10">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan NOP atau Nama..." value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100" style="border-radius:12px;">Cari</button>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle m-0">
            <thead>
                <tr>
                    <th>NOP</th>
                    <th>Nama</th>
                    <th>Dusun</th>
                    <th>Nominal PBB</th>
                    <th>Status Distribusi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_wp) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result_wp)): ?>
                    <tr>
                        <td class="fw-bold"><?= $row['nop']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['dusun']; ?></td>
                        <td>Rp <?= number_format($row['nominal_pbb'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge <?= $row['status_distribusi'] == 'Sudah Diterima' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?> p-2" style="border-radius: 8px;">
                                <?= $row['status_distribusi']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info text-white" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id']; ?>">Detail</button>
                            <button class="btn btn-sm btn-warning text-white" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id']; ?>">Edit</button>
                            <a href="../process/wajib_pajak.php?action=delete&id=<?= $row['id']; ?>" class="btn btn-sm btn-danger btn-hapus" style="border-radius:8px;">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-3">Data wajib pajak kosong.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Reset pointer database ke awal untuk me-looping modal
if (mysqli_num_rows($result_wp) > 0) {
    mysqli_data_seek($result_wp, 0);
    while($row = mysqli_fetch_assoc($result_wp)):
?>
    <div class="modal fade" id="modalDetail<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Wajib Pajak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-borderless m-0">
                        <tr><td width="35%">NOP</td><td class="fw-bold">: <?= $row['nop']; ?></td></tr>
                        <tr><td>Nama</td><td>: <?= $row['nama']; ?></td></tr>
                        <tr><td>Alamat</td><td>: <?= $row['alamat']; ?></td></tr>
                        <tr><td>Dusun</td><td>: <?= $row['dusun']; ?></td></tr>
                        <tr><td>No HP</td><td>: <?= $row['no_hp']; ?></td></tr>
                        <tr><td>Nominal PBB</td><td>: Rp <?= number_format($row['nominal_pbb'], 0, ',', '.'); ?></td></tr>
                        <tr><td>Status SPPT</td><td>: <?= $row['status_distribusi']; ?> <?= $row['tanggal_distribusi'] ? '('.date('d/m/Y', strtotime($row['tanggal_distribusi'])).')' : ''; ?></td></tr>
                    </table>
                    <hr>
                    <h6 class="fw-bold mb-2">Riwayat Pembayaran</h6>
                    <?php 
                    $wp_id = $row['id'];
                    $riwayat = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE wajib_pajak_id = '$wp_id' AND status='Lunas'");
                    $total_terbayar = 0;
                    ?>
                    <ul class="list-group mb-3">
                        <?php if(mysqli_num_rows($riwayat) > 0): ?>
                            <?php while($r = mysqli_fetch_assoc($riwayat)): $total_terbayar += $r['nominal']; ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center small">
                                    Tahun Pajak PBB <?= $r['tahun']; ?> (Lunas)
                                    <span class="badge bg-success">Rp <?= number_format($r['nominal'], 0, ',', '.'); ?></span>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <li class="list-group-item text-muted text-center small py-2">Belum ada riwayat pembayaran.</li>
                        <?php endif; ?>
                    </ul>
                    
                    <?php 
                    // Hitung sisa tunggakan yang benar (Ketetapan - yang sudah dibayar)
                    // Jika total terbayar sudah mencakup nominal ketetapan, maka tunggakan = 0
                    $hitung_tunggakan = $row['nominal_pbb'] - $total_terbayar;
                    if($hitung_tunggakan < 0) { $hitung_tunggakan = 0; }
                    ?>
                    <div class="alert alert-danger d-flex justify-content-between py-2 m-0" style="border-radius:8px;">
                        <span>Total Tunggakan:</span>
                        <span class="fw-bold">Rp <?= number_format($hitung_tunggakan, 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="../process/wajib_pajak.php?action=edit" method="POST" class="modal-content" style="border-radius:12px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Wajib Pajak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">NOP</label>
                        <input type="text" name="nop" class="form-control" value="<?= $row['nop']; ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" required><?= $row['alamat']; ?></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col"><label class="form-label">Dusun</label><input type="text" name="dusun" class="form-control" value="<?= $row['dusun']; ?>" required></div>
                        <div class="col"><label class="form-label">No HP</label><input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp']; ?>" required></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal PBB (Rp)</label>
                        <input type="number" name="nominal_pbb" class="form-control" value="<?= (int)$row['nominal_pbb']; ?>" required>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="form-label">Status Distribusi</label>
                            <select name="status_distribusi" class="form-select" required>
                                <option value="Sudah Diterima" <?= $row['status_distribusi'] == 'Sudah Diterima' ? 'selected' : ''; ?>>Sudah Diterima</option>
                                <option value="Belum Diterima" <?= $row['status_distribusi'] == 'Belum Diterima' ? 'selected' : ''; ?>>Belum Diterima</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Tanggal Distribusi</label>
                            <input type="date" name="tanggal_distribusi" class="form-control" value="<?= $row['tanggal_distribusi']; ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
<?php 
    endwhile; 
} 
?>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="../process/wajib_pajak.php?action=add" method="POST" class="modal-content" style="border-radius:12px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Wajib Pajak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">NOP (Nomor Objek Pajak)</label>
                    <input type="text" name="nop" class="form-control" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Objek</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col"><label class="form-label">Dusun</label><input type="text" name="dusun" class="form-control" required></div>
                    <div class="col"><label class="form-label">No HP</label><input type="text" name="no_hp" class="form-control" required></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nominal Pajak PBB (Rp)</label>
                    <input type="number" name="nominal_pbb" class="form-control" required min="1">
                </div>
                <div class="row">
                    <div class="col">
                        <label class="form-label">Status Distribusi SPPT</label>
                        <select name="status_distribusi" class="form-select" required>
                            <option value="Belum Diterima">Belum Diterima</option>
                            <option value="Sudah Diterima">Sudah Diterima</option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label">Tanggal Distribusi</label>
                        <input type="date" name="tanggal_distribusi" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>