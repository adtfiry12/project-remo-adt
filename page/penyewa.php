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
    <title></title>
    <link rel="stylesheet" href="style/tabel.css">
</head>
<body>
    <h1>penyewa</h1>
    <div class="tabel">
        <div>
        <p class="tambah" ><a href="index.php?page=form_penyewa">tambah</a></p>
    <table class="tabel" >
        <tr>
            <th>no</th>
            <th>nama penyewa</th>
            <th>no hp</th>
            <th>email</th>
            <th>action</th>
        </tr>
        <?php 
        foreach($dt->select2() as $d){
        ?>
        <tr class="isi" >
            <td><?= $d['id']; ?></td>
            <td><?= $d['nama_penyewa']; ?></td>
            <td><?= $d['nohp']; ?></td>
            <td><?= $d['email']; ?></td>
            <td>
                <a href="index.php?page=formedit_penyewa&id=<?= $d['id'] ?>" class="inputa e" >edit</a> |
                <a href="proses/hapus2.php?id=<?= $d['id'] ?>" onclick="return confirm('Yakin ingin hapus?')" class="inputa d" >delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</body> 
</html>
