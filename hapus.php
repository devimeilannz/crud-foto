<?php
include 'koneksi.php';

$id = $_GET['id'];

// 1. Ambil nama file foto dulu agar bisa dihapus dari folder
$data = mysqli_query($koneksi, "SELECT foto FROM t_data WHERE id='$id'");
$d = mysqli_fetch_array($data);
$nama_foto = $d['foto'];

// 2. Hapus file di folder img/
if (file_exists("img/" . $nama_foto)) {
    unlink("img/" . $nama_foto);
}

// 3. Hapus data di database
mysqli_query($koneksi, "DELETE FROM t_data WHERE id='$id'");

// 4. Kembali ke halaman utama
header("location:index.php");
?>