<?php 
include(__DIR__ . '/../sistem/koneksi.php');

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

$dt = new database();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>
    <link rel="stylesheet" href="style/tabel.css">
</head>
<body>
    <h1>mobil</h1>
    <div class="tabel">
        <div>
        <p class="tambah" ><a href="index.php?page=form_mobil">tambah</a></p>
    <table class="tabel" >
        <tr>
            <th>no</th>
            <th>nama mobil</th>
            <th>harga sewa</th>
            <th>keterangan</th>
            <th>action</th>
        </tr>
        <?php 
        foreach($dt->select() as $d){
        ?>
        <tr class="isi" >
            <td><?= $d['id']; ?></td>
            <td><?= $d['nama_mobil']; ?></td>
            <td><?= formatRupiah($d['harga_sewa']); ?></td>
            <td><?= $d['keterangan']; ?></td>
            <td>
                <a href="index.php?page=formedit_mobil&id=<?= $d['id'] ?>" class="inputa e" >edit</a> |
                <a href="proses/hapus.php?id=<?= $d['id'] ?>" onclick="return confirm('Yakin ingin hapus?')" class="inputa d" >delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
    </div>
    
</body>
</html>
