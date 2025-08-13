<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href="style/tambah.css">
</head>
<body>
    <h2 class="formjudul">formulir data penyewa</h2>
    <div class="formulir_mobil">
    <form method="post" action="proses/simpan2.php">
        <label for="nama">Nama Penyewa: </label>
            <input type="text" name="nama_penyewa" required><br>
        <label for="harga">No HP: </label>
            <input type="number" name="nohp" required><br>
        <label for="stok">Email: </label>
            <input type="text" name="email" required><br>
        <button type="submit">submit</button>
    </form>
</div>

</body>
</html>
