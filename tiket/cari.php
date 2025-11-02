<html>
<?php

abstract class Transport { //kelas abstract Transport sebagai superclass untuk merepresentasikan transportasi. Kelas ini memiliki metode abstrak getDetails()
    protected $description;

    public function getDescription() {
        return $this->description;
    }

    abstract public function getDetails();
}

class TypeTrans extends Transport {// kelas TypeTrans yang merupakan turunan dari Transport dan mengimplementasikan metode getDetails().
    public function getDetails() {
        return "Transport Type: " . $this->getDescription();
    }
}

class Rute {
    private $id_rute;
    private $depart;
    private $rute_from;
    private $rute_to;
    private $price;
    private $transport;

    public function __construct($id_rute, $depart, $rute_from, $rute_to, $price, Transport $transport) {
        $this->id_rute = $id_rute;
        $this->depart = $depart;
        $this->rute_from = $rute_from;
        $this->rute_to = $rute_to;
        $this->price = $price;
        $this->transport = $transport;
    }

    public function getIdRute() {
        return $this->id_rute;
    }

    public function getDepart() {
        return $this->depart;
    }

    public function getRuteFrom() {
        return $this->rute_from;
    }

    public function getRuteTo() {
        return $this->rute_to;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getTransportDetails() {
        return $this->transport->getDetails();
    }
}

include "nav.php";

?>
<head>
<title>PeRak | Sign In</title>
  <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
</head>

<body>
    

    <div class="container">
        <div class="row">
            <div class="col s12">
                <div class="card-panel default">
                    <center>
                        <h1>Hasil Pencarian Tiket Tour</h1>
                        <a href="index.php"><button class="btn waves-effect">Cari Lagi</button></a>
                    </center>
                    <table>
                        <thead>
                            <tr>
                                <td>Tanggal Berangkat</td>
                                <td>Dari</td>
                                <td>Tujuan Ke</td>
                                <td>Harga Tiket</td>
                                <td>Kendaraan</td>
                                <td>Pesan</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cari = $_POST['cari'];
                            
                            $sql = "SELECT rute.id_rute, rute.depart, rute.rute_from,rute.rute_to,rute.price,type_trans.description  
                            FROM rute,trans,type_trans 
                            WHERE type_trans.`id_trans_type`=trans.`id_trans_type` AND rute.`id_trans`=trans.`id_trans` AND (CONVERT(id_rute USING utf8) LIKE '%$cari%' OR CONVERT(depart USING utf8) LIKE '%$cari%' OR CONVERT(rute_from USING utf8) LIKE '%$cari%' OR CONVERT(`rute_to` USING utf8) LIKE '%$cari%' OR CONVERT(price USING utf8) LIKE '%$cari%' OR CONVERT(rute.id_trans USING utf8) LIKE '%$cari%')
                            ";
                            $query = mysqli_query($conn, $sql);
                            $row = mysqli_num_rows($query);
                            if($row==0) {
                                    echo "Pencarian tidak ditemukan, Silahkan Cari lagi!";
                                } else {
                            while($data = mysqli_fetch_array($query)) {
                            ?>
                                <tr>
                                    <td>
                                        <?=$data['depart'];?>
                                    </td>
                                    <td>
                                        <?=$data['rute_from'];?>
                                    </td>
                                    <td>
                                        <?=$data['rute_to'];?>
                                    </td>
                                    <td>
                                        <?=$data['price'];?>
                                    </td>
                                    <td>
                                        <?=$data['description'];?>
                                    </td>
                                    <td><a href="booking.php?id_rute=<?=$data['id_rute'];?>"><button class="btn waves-effect"><i class="ion-ios-book"></i> Pesan</button></a></td>
                                </tr>
                                <?php  } } ?>
                        </tbody>
                    </table>
                </div>
                <center>
                <a href="index.php"><button class="btn waves-effect red"><i class="ion-close object-position: right;"></i></button></a></center>
            </div>
        </div>
    </div>
    <?php include "footer.php";?>
</body>

</html>
