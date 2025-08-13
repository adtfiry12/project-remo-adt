<?php
include '../sistem/koneksi.php';

$db = new database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_mobil = $_POST['nama_mobil'];
    $harga_sewa = $_POST['harga_sewa'];
    $keterangan = $_POST['keterangan'];

    $db->insert($nama_mobil, $harga_sewa, $keterangan);

    echo "<script>
        alert('Data berhasil ditambahkan');
        window.location.href = '../index.php?page=mobil';
    </script>";
    exit;
}
?>