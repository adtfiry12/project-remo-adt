<?php
include '../sistem/koneksi.php';

$db = new database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_penyewa = $_POST['nama_penyewa'];
    $nohp = $_POST['nohp'];
    $email = $_POST['email'];

    $db->insert2($nama_penyewa, $nohp, $email);

    echo "<script>
        alert('Data berhasil ditambahkan');
        window.location.href = '../index.php?page=penyewa';
    </script>";
    exit;
}
?>