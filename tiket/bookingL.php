<html>

<head>
<title>PeRak | Booking Lomba</title>
    <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />
</head>

<body>
<?php include "navl.php"; ?>

    <div class="container">
        <div class="row">
            <div class="col s7">
                <div class="card-panel">
                    <h3>Peserta Lomba</h3>
                    <form method="post" action="pesan_lomba.php">
                        <div class="input-field">
                            <?php
                            $rang = range(1, 9);
                            shuffle($rang);
                            $c = implode($rang);
                            $res_code = $c;
                            ?>
                            <input type="text" name="res_code" id="name" value="<?=$res_code;?>" readonly>
                            <label for="name">Kode Booking</label>
                        </div>
                        <?php
                        include "koneksi.php";
                        $id_rute = $_GET['id_rute'];
                        $sqr = mysqli_query($conn, 'select * from lomba where id_rute="'.$id_rute.'" ');
                        $qur = mysqli_fetch_array($sqr);
                        ?>
                        <div class="input-field">
                            <p class="grey-text">Register Pada</p>
                            <input type="date" name="res_a">
                        </div>
                        <div class="input-field">
                            <p class="grey-text">Tanggal Pesan</p>
                            <input type="date" name="res_d" id="tb">
                        </div>
                        <div class="input-field">
                            <?php
                            include "koneksi.php";
                            $sqt = mysqli_query($conn, 'select * from trans where id_trans="'.$qur['id_trans'].'" ');
                            $qut = mysqli_fetch_array($sqt);
                            ?>
                            <input type="text" name="seat" id="phone" value="<?=$qut['seat'];?>" readonly>
                            <label for="phone">Kode Lomba</label>
                        </div>
                        <div class="input-field">
                            <p class="grey-text">Mulai Lomba</p>
                            <input type="date" name="depart" value="<?=$qur['depart'];?>" readonly>
                        </div>
                        <div class="input-field">
                            <input type="number" name="price" id="h" value="<?=$qur['price'];?>" readonly>
                            <label for="h">Jumlah Peserta Lomba</label>
                        </div>
                        <div class="input-field">
                            <?php
                            include "koneksi.php";
                            $squ = mysqli_query($conn, 'select * from user where username="'.$_SESSION['user'].'" ');
                            $quu = mysqli_fetch_array($squ);
                            ?>
                            <input type="text" name="id_user" id="iu" value="<?=$quu['id_user'];?>" readonly>
                            <label for="iu">ID User</label>
                        </div>
                        <div class="input-field">
                            <?php
                            include "koneksi.php";
                            $cs = mysqli_query($conn, 'select * from customer where username="'.$_SESSION['user'].'" ');
                            $cq = mysqli_fetch_array($cs);
                            ?>
                            <input type="text" name="id_customer" id="ic" value="<?=$cq['id_customer'];?>" required readonly>
                            <label for="ic">ID Peserta Lomba</label>
                        </div>
                        <div class="input-field">
                            <input type="text" name="id_rute" id="ir" value="<?=$qur['id_rute'];?>" readonly>
                            <label for="ir">ID Lomba</label>
                        </div>
                        <div class="input-field">
                            <input type="text" name="status" id="status" value="Proses" class="disabled" readonly>
                            <label for="status">Status</label>
                        </div>
                        <button class="btn waves-effect"><i class="ion-load-c"></i> Bayar</button>
                <br>
                <br>
                        <a href="peserta.php" class="button"><i class="fa fa-arrow-left"></i> Kembali </a>
                    </form>
                </div>
              
            </div>
      
        </div>
    </div>
    <?php include "footer.php";?>
</body>

</html>
