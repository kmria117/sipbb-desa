<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

$action = $_GET['action'] ?? '';

if ($action == 'add') {
    $nop = mysqli_real_escape_string($koneksi, $_POST['nop']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $dusun = mysqli_real_escape_string($koneksi, $_POST['dusun']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $nominal_pbb = $_POST['nominal_pbb'];
    $status_distribusi = $_POST['status_distribusi'];
    $tanggal_distribusi = !empty($_POST['tanggal_distribusi']) ? "'".$_POST['tanggal_distribusi']."'" : "NULL";

    // Validasi NOP Tidak Boleh Kembar
    $cek_nop = mysqli_query($koneksi, "SELECT nop FROM wajib_pajak WHERE nop = '$nop'");
    if (mysqli_num_rows($cek_nop) > 0) {
        echo "<script>alert('Error: NOP sudah terdaftar sebelumnya!'); window.location.href='../pages/wajib_pajak.php';</script>";
        exit;
    }

    $query = "INSERT INTO wajib_pajak (nop, nama, alamat, dusun, no_hp, nominal_pbb, status_distribusi, tanggal_distribusi) 
              VALUES ('$nop', '$nama', '$alamat', '$dusun', '$no_hp', '$nominal_pbb', '$status_distribusi', $tanggal_distribusi)";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../pages/wajib_pajak.php");
    }
}

if ($action == 'edit') {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $dusun = mysqli_real_escape_string($koneksi, $_POST['dusun']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $nominal_pbb = $_POST['nominal_pbb'];
    $status_distribusi = $_POST['status_distribusi'];
    $tanggal_distribusi = !empty($_POST['tanggal_distribusi']) ? "'".$_POST['tanggal_distribusi']."'" : "NULL";

    $query = "UPDATE wajib_pajak SET nama='$nama', alamat='$alamat', dusun='$dusun', no_hp='$no_hp', 
              nominal_pbb='$nominal_pbb', status_distribusi='$status_distribusi', tanggal_distribusi=$tanggal_distribusi WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../pages/wajib_pajak.php");
    }
}

if ($action == 'delete') {
    $id = $_GET['id'];
    if (mysqli_query($koneksi, "DELETE FROM wajib_pajak WHERE id='$id'")) {
        header("Location: ../pages/wajib_pajak.php");
    }
}
?>