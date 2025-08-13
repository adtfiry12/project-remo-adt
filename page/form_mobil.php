<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href="style/tambah.css">
</head>
<body>
    <h2 class="formjudul">formulir data mobil</h2>
    <div class="formulir_mobil">
    <form method="post" action="proses/simpan.php">
        <label for="nama">Nama Mobil: </label>
            <input type="text" name="nama_mobil" required><br>
        <label for="harga">Harga: </label>
            <input type="number" name="harga_sewa" required><br>
        <label for="stok">Keterangan: </label>
            <input type="text" name="keterangan" required><br>
        <button type="submit">submit</button>
    </form>
</div>

</body>
</html>
