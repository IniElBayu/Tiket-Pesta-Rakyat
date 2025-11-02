<html>

<head>
    <title>PeRak | Isi Biodata </title>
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
            <div class="col s5">
                <div class="card-panel">
                    <h3>Data Anda</h3>
                    <div class="card green">
                        <?php
                        include "koneksi.php";
                        $sa = mysqli_query($conn, 'select * from customer where username="'.$_SESSION['user'].'" ');
                        $da = mysqli_fetch_array($sa);
                        ?>
                        <div class="card-content">
                            <h5>Nama</h5>
                            <p class="white-text">
                                <?php echo isset($da['name']) ? $da['name'] : "-"; ?>
                            </p>
                            <br/>
                            <h5>Alamat</h5>
                            <p class="white-text">
                                <?php echo isset($da['address']) ? $da['address'] : "-"; ?>
                            </p>
                            <br/>
                            <h5>No.HP</h5>
                            <p class="white-text">
                                <?php echo isset($da['phone']) ? $da['phone'] : "-"; ?>
                            </p>
                            <h5>Jenis Kelamin</h5>
                            <p class="white-text">
                                <?php echo isset($da['gender']) ? $da['gender'] : "-"; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col s7">
                <div class="card-panel">
                    <h4>Silahkan isi data berikut ini</h4>
                    <?php
                        include "koneksi.php";
                        $ss = mysqli_query($conn, 'select * from user where username="'.$_SESSION['user'].'" ');
                        $ds = mysqli_fetch_array($ss);
                    ?>
                    <form method="post" action="pengaturan_l.php">
                        <div class="input-field">
                            <input type="text" name="name" id="name" required value="<?php echo isset($ds['fullname']) ? $ds['fullname'] : ""; ?>">
                            <label for="name">Nama Lengkap</label>
                        </div>
                        <div class="input-field">
                            <input type="text" name="address" id="addr" required>
                            <label for="addr">Alamat</label>
                        </div>
                        <div class="input-field">
                            <input type="number" name="phone" id="phone" required>
                            <label for="phone">No HP</label>
                        </div>
                        <select class="browser-default" name="gender" required>
                            <label for="gender">Username</label>
                            <option selected disabled>Jenis Kelamin:</option>
                            <option value="Laki-laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                        <br>  
                        <div class="input-field">
                            <input type="text" name="username" id="user" value="<?php echo isset($ds['username']) ? $ds['username'] : ""; ?>" required class="btn disabled">
                            <label for="user">Username</label>
                        </div>
                        <br/>
                            
                        <?php
                            include "koneksi.php";
                            $cs = mysqli_query($conn, 'select * from customer where username="'.$_SESSION['user'].'" ');
                            $fu = mysqli_num_rows($cs);
                            if ($fu == 0) {
                        ?>
                        <button class="btn waves-effect blue" type="submit" name="action">Simpan<i class="ion"></i></button>
                        <a href="peserta.php"><button class="btn waves-effect red"><i class="ion-close object-position: right;"></i></button></a>
                        <?php
    } else {
        echo "<p>Data sudah diisi</p>";
        echo '<a href="peserta.php" class="button"><i class="fa fa-arrow-left"></i> Kembali </a>';
    }
?>

                    </form>
                   
                        
                    
                </div>
            </div>
        </div>
    </div>
    <?php include "footer.php";?>
</body>

</html>
