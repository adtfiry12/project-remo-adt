<?php
include(__DIR__ . '/../sistem/koneksi.php');
$db = new database();

$id = $_GET['id'];
$data = $db->select();
$produk = null;
foreach ($data as $d) {
    if ($d['id'] == $id) {
        $mobil = $d;
        break;
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_mobil = $_POST['nama_mobil'];
    $harga_sewa = $_POST['harga_sewa'];
    $keterangan = $_POST['keterangan'];

    $db->update($id, $nama_mobil, $harga_sewa, $keterangan);
    echo "<script>alert('Data berhasil diubah'); window.location.href='index.php?page=mobil';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href="style/tambah.css">
</head>
<body>
    <h2 class="formjudul">Tambah Produk</h2>
    <div class="formulir_mobil">
    <form method="post">
        <label for="nama">Nama Mobil: </label>
            <input type="text" name="nama_mobil" value="<?= $mobil['nama_mobil'] ?>" required><br>
        <label for="harga">Harga: </label>
            <input type="number" name="harga_sewa" value="<?= $mobil['harga_sewa'] ?>" required><br>
        <label for="stok">Keterangan: </label>
            <input type="text" name="keterangan" value="<?= $mobil['keterangan'] ?>" required><br>
        <button type="submit">submit</button>
    </form>
</div>

</body>
</html>
