<?php
include '../sistem/koneksi.php';
$db = new database();

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='index.php?page=produk';</script>";
    exit;
}

$id = $_GET['id'];
$db->delete($id);

echo "<script>alert('Data berhasil dihapus'); window.location.href='../index.php?page=mobil';</script>";
exit;
