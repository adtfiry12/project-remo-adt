<?php
include(__DIR__ . '/../sistem/koneksi.php');
$db = new database();

$id = $_GET['id'];
$data = $db->select2();
$produk = null;
foreach ($data as $d) {
    if ($d['id'] == $id) {
        $penyewa = $d;
        break;
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_penyewa = $_POST['nama_penyewa'];
    $nohp = $_POST['nohp'];
    $email = $_POST['email'];

    $db->update2($id, $nama_penyewa, $nohp, $email);
    echo "<script>alert('Data berhasil diubah'); window.location.href='index.php?page=penyewa';</script>";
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
            <input type="text" name="nama_penyewa" value="<?= $penyewa['nama_penyewa'] ?>" required><br>
        <label for="harga">Harga: </label>
            <input type="number" name="nohp" value="<?= $penyewa['nohp'] ?>" required><br>
        <label for="stok">Keterangan: </label>
            <input type="text" name="email" value="<?= $penyewa['email'] ?>" required><br>
        <button type="submit">submit</button>
    </form>
</div>

</body>
</html>
