<html>

<head>
    <title>Perak | Pesta Rakyat</title>
    <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <script src="https://kit.fontawesome.com/31fa29a17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />
</head>

<body>
    <?php include "nav.php"; ?>

    <div class="container">
        <div class="row">
            <div class="col s12">
                <div class="card-panel">
                    <?php include "koneksi.php";
                    $ss = mysqli_query($conn,'select * from admin where username="'.$_SESSION['admin'].'" ');
                    $ds = mysqli_fetch_array($ss);
                    ?>
                    <h5>Selamat datang,
                        <i><?=$ds['username'];?>.</i>
                    </h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col s6 m6 l3">
                <div class="card-panel blue white-text">
                    <h5>Kendaraan</h5>
                    <a href="type_trans.php" target="_blank" class="white-text">Buka Di Tab Baru</a>
                </div>
            </div>
            
            <div class="col s6 m6 l3">
                <div class="card-panel red white-text">
                    <h5>Tour</h5>
                    <a href="trans.php" target="_blank" class="white-text">Buka Di Tab Baru</a>
                </div>
            </div>
            <div class="col s6 m6 l3">
                <div class="card-panel green white-text">
                    <h5>Rute Tour</h5>
                    <a href="rute.php" target="_blank" class="white-text">Buka Di Tab Baru</a>
                </div>
            </div>
            <div class="col s6 m6 l3">
                <div class="card-panel orange white-text">
                    <h5>Reservasi</h5>
                    <a href="reserv.php" target="_blank" class="white-text">Buka Di Tab Baru</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col s12">
                <div class="card-panel">
                    <h5><i class="fas fa-medal"></i> Lomba</h5>
                    <a href="lomba.php" target="_blank">Buka Di Tab Baru</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card-panel">
                    <h5><i class="fa fa-plus"></i> Tambah Tipe Lomba</h5>
                    <a href="tipe_lomba.php" target="_blank">Buka Di Tab Baru</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col s12">
                <div class="card-panel">
                    <h5><i class="fa fa-user fa-0.5"></i> User</h5>
                    <a href="user.php" target="_blank">Buka Di Tab Baru</a>
                </div>
            </div>
        </div>
    </div>
    <?php include "footer.php";?>
</body>

</html>
