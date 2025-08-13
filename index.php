<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sewa mobil</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <footer>
        <div>
            <p></p>
        </div>
        <div class="title">
            <h1>aplikasi rental mobil</h1>
        </div>
        <div class="admin" >
            <img src="img/adit.png" alt="">
            <p>admin</p>
        </div>
    </footer>
    <nav>
        <ul>
            <li><a href="index.php?page=dasboard">dasboard</a></li>
            <li><a href="index.php?page=mobil">mobil</a></li>
            <li><a href="index.php?page=penyewa">penyewa</a></li>
            <li><a href="#">transaksi sewa</a></li>
            <li><a href="#">transaksi kembali</a></li>
            <li><a href="index.php?page=about">about</a></li>
        </ul>
    </nav>
    <main>
        <div class="page" >
            <?php 
            if (empty($_GET['page'])){
                echo "
                <script>
                    document.location.href='index.php?page=dasboard'
                </script>";
            }else {
                $page = $_GET['page'];
                include "page/$page.php";
            }
            
            ?>
        </div>
    </main>
</body>
</html>