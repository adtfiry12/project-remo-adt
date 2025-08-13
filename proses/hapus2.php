<?php
include '../sistem/koneksi.php';
$db = new database();

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='index.php?page=penyewa';</script>";
    exit;
}

$id = $_GET['id'];
$db->delete2($id);

echo "<script>alert('Data berhasil dihapus'); window.location.href='../index.php?page=penyewa';</script>";
exit;
