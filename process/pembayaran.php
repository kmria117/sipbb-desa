<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

$action = $_GET['action'] ?? '';

// 1. API AMAN: MENGAMBIL TAHUN TERKECIL YANG BELUM LUNAS (BEBAS INFINITE LOOP)
// API AMAN & PASTI MUNCUL: Mengambil daftar tahun yang BELUM lunas dalam 5 tahun terakhir
// API BARU: Hanya memunculkan SATU TAHUN tertua yang belum lunas (Kunci Urutan Mutlak)
if ($action == 'get_available_years') {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    $wp_id = (int)$_GET['wp_id'];
    $tahun_sekarang = (int)date('Y');
    $batas_minimal = $tahun_sekarang - 5; // Batas sistem 5 tahun terakhir

    // 1. Ambil semua daftar tahun yang SUDAH lunas oleh warga ini
    $sudah_bayar = [];
    $q_cek = mysqli_query($koneksi, "SELECT tahun FROM pembayaran WHERE wajib_pajak_id = '$wp_id' AND status = 'Lunas'");
    while ($r = mysqli_fetch_assoc($q_cek)) {
        $sudah_bayar[] = (int)$r['tahun'];
    }

    $tahun_boleh_dibayar = [];

    // 2. Cari tahun tertua dari masa lalu yang belum lunas
    for ($t = $batas_minimal; $t <= $tahun_sekarang; $t++) {
        if (!in_array($t, $sudah_bayar)) {
            $tahun_boleh_dibayar[] = $t; 
            
            // CRITICAL LOCK: Ketemu satu tahun tertua yang bolong? Langsung BREAK (berhenti)!
            // Jangan masukkan tahun-tahun setelahnya ke dalam array.
            break; 
        }
    }

    // 3. Jika semua tahun lalu ternyata sudah lunas, barulah berikan pilihan tahun berjalan
    if (empty($tahun_boleh_dibayar)) {
        $tahun_boleh_dibayar[] = $tahun_sekarang;
    }

    echo json_encode(['tahun_list' => $tahun_boleh_dibayar]);
    exit;
}
// 2. PROSES SIMPAN DATA (INSTAN & LANGSUNG)
if ($action == 'add') {
    $wajib_pajak_id = (int)$_POST['wajib_pajak_id'];
    $tahun = (int)$_POST['tahun'];
    $nominal = $_POST['nominal'];
    $tanggal_bayar = $_POST['tanggal_bayar'];
    $status = 'Lunas'; 

    if ($wajib_pajak_id <= 0 || $tahun <= 0) {
        echo "<script>alert('Data tidak valid!'); window.location.href='../pages/pembayaran.php';</script>";
        exit;
    }

    // Cek duplikat kilat
    $cek_duplikat = mysqli_query($koneksi, "SELECT id FROM pembayaran WHERE wajib_pajak_id = '$wajib_pajak_id' AND tahun = '$tahun'");
    if (mysqli_num_rows($cek_duplikat) > 0) {
        echo "<script>alert('Pajak untuk tahun tersebut sudah lunas!'); window.location.href='../pages/pembayaran.php';</script>";
        exit;
    }

    $query = "INSERT INTO pembayaran (wajib_pajak_id, tahun, nominal, tanggal_bayar, status) 
              VALUES ('$wajib_pajak_id', '$tahun', '$nominal', '$tanggal_bayar', '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../pages/pembayaran.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}

// 3. PROSES HAPUS DATA
if ($action == 'delete') {
    $id = (int)$_GET['id'];
    if (mysqli_query($koneksi, "DELETE FROM pembayaran WHERE id='$id'")) {
        header("Location: ../pages/pembayaran.php");
        exit;
    }
}
?>