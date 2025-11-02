<html>

<head>
<title>PeRak | Cari Lomba</title>
  <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
</head>

<body>
<?php include "navl.php"; ?>

    <div class="container">
        <div class="row">
            <div class="col s12">
                <div class="card-panel default">
                    <center>
                        <h1>Hasil Pencarian Cari Lomba</h1>
                        <a href="peserta.php"><button class="btn waves-effect">Cari Lagi</button></a>
                    </center>
                    <table>
                        <thead>
                            <tr>
                                <td>Mulai Lomba</td>
                                <td>Nama Lomba</td>
                                <td>Jenis Lomba</td>
                                <td>Jumlah Maksimal Peserta</td>
                                <td>Tipe Lomba</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cari = $_POST['cari'];

                            $sql = "SELECT lomba.id_rute, lomba.depart, lomba.rute_from, lomba.rute_to, lomba.price, type_lomba.description  
                            FROM lomba, lomba_t, type_lomba 
                            WHERE type_lomba.id_trans_type = lomba_t.id_trans_type 
                            AND lomba.id_trans = lomba_t.id_trans 
                            AND (CONVERT(id_rute USING utf8) LIKE '%$cari%' 
                                OR CONVERT(depart USING utf8) LIKE '%$cari%' 
                                OR CONVERT(rute_from USING utf8) LIKE '%$cari%' 
                                OR CONVERT(rute_to USING utf8) LIKE '%$cari%' 
                                OR CONVERT(price USING utf8) LIKE '%$cari%' 
                                OR CONVERT(lomba.id_trans USING utf8) LIKE '%$cari%')";
                            
                            $query = mysqli_query($conn, $sql);
                            $row = mysqli_num_rows($query);
                            
                            if ($row == 0) {
                                echo "Pencarian tidak ditemukan, Silahkan Cari lagi!";
                            } else {
                                while ($data = mysqli_fetch_array($query)) {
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
                                    <td><a href="bookingL.php?id_rute=<?=$data['id_rute'];?>"><button class="btn waves-effect"><i class="ion-ios-book"></i> Daftar </button></a></td>
                                </tr>
                                <?php  } } ?>
                        </tbody>
                    </table>
                </div>
                <center>
                <a href="peserta.php"><button class="btn waves-effect red"><i class="ion-close object-position: right;"></i></button></a></center>
            </div>
        </div>
    </div>
    <?php include "footer.php";?>
</body>

</html>
