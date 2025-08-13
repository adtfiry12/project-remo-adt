<?php 
class database {
    private $server = 'localhost';
    private $user = 'adtz';
    private $pass = '4d1tya12';
    private $db = 'remo_adit';
    private $con;

    
    function __construct(){
        $this->con = mysqli_connect($this->server, $this->user, $this->pass, $this->db);
    }

    function select(){
        $qw = mysqli_query($this->con,'SELECT * FROM mobil');
        while($row = mysqli_fetch_array($qw)){
            $data[] = $row;
        }

        return $data;
    }
    function insert($nama_mobil, $harga_sewa, $keterangan){
        $qw = "INSERT INTO mobil ( nama_mobil, harga_sewa, keterangan) VALUES ( '$nama_mobil', '$harga_sewa', '$keterangan')";
        return mysqli_query($this->con, $qw);
    }

    function update($id, $nama_mobil, $harga_sewa, $keterangan){
        $qw = "UPDATE mobil SET nama_mobil='$nama_mobil', harga_sewa='$harga_sewa', keterangan='$keterangan' WHERE id='$id'";
        return mysqli_query($this->con, $qw);
    }

    function delete($id){
        $qw = "DELETE FROM mobil WHERE id='$id'";
        return mysqli_query($this->con, $qw);
    }

    function select2(){
        $qw = mysqli_query($this->con,'SELECT * FROM penyewa');
        while($row = mysqli_fetch_array($qw)){
            $data[] = $row;
        }

        return $data;
    }
    function insert2($nama_penyewa, $nohp, $email){
        $qw = "INSERT INTO penyewa ( nama_penyewa, nohp, email) VALUES ( '$nama_penyewa', '$nohp', '$email')";
        return mysqli_query($this->con, $qw);
    }

    function update2($id, $nama_penyewa, $nohp, $email){
        $qw = "UPDATE penyewa SET nama_penyewa='$nama_penyewa', nohp='$nohp', email='$email' WHERE id='$id'";
        return mysqli_query($this->con, $qw);
    }

    function delete2($id){
        $qw = "DELETE FROM penyewa WHERE id='$id'";
        return mysqli_query($this->con, $qw);
    }
    
}


?>