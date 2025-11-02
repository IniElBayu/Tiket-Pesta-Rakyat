<html>

<head>
    <title>PeRak | Daftar User </title>
    <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <style>
        .footer-content {
            padding: 20px;
        }
    </style>
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
</head>

<body>
    <?php include "nav.php"; ?>

    <div class="container">
        <div class="row">
            <div class="col s12">
                <br/>
                <br/>
                <div class="col s12">
                    
                </div>
              
                <div class="card-panel black-text blue">
                <b>Nb: </b><i>akun dapat dihapus jika user belum sama sekali melakukan transaksi atau reservasi</i> 
                    <h5>Daftar User</h5>
                    <table>
                        <thead style="background-color: rgba(0, 0, 0, 0.25);" class="white-text">
                            <tr>
                                <td>Id User</td>
                                <td>Username</td>
                                <td>Fullname</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody class="white-text">
                            <?php include "koneksi.php";
                            $sql = mysqli_query($conn, 'select * from user ');
                            while($dtt = mysqli_fetch_array($sql) ) {
                            ?>
                            <tr>
                                <td>
                                    <?=$dtt['id_user'];?>
                                </td>
                                <td>
                                    <?=$dtt['username'];?>
                                </td>
                                <td>
                                    <?=$dtt['fullname'];?>
                                </td>
                                <td>
                                    <a href="user_d.php?id_user=<?=$dtt['id_user'];?>" onclick="return confirm('Sure, want to delete?');">
                                        <button class="red btn waves-effect"><i class="ion-trash-b"></i></button>
                                    </a>  
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <center>
        <a href="index.php" onclick="window.close();"><button class="btn waves-effect red"><i class="ion-close"></i></button></a>
        </center>
    </div>
    <footer class="page-footer" style="background-color: #0f0f0f;">
        <div class="container-fluid">
            <div class="row">
                <div class="col l6 s12">
                    <h5 class="white-text">PeRak</h5>
                    <img src="../image/p.png" width="75" height="75">
                    <p class="grey-text text-lightent-4">Pesan hanya dengan 1 klik.</p>
                </div>
                <div class="col l4 offset-l2 s12">
                    <h5 class="white-text">Silahkan Ikuti Kami di</h5>
                    <ul>
                        <li><a href="#" class="grey-text text-lighten-4" target="_blank"><i class="ion-social-facebook"></i> Facebook</a> <br/></li>
                        <li><a href="#" class="grey-text text-lighten-4" target="_blank"><i class="ion-social-instagram"></i> Instagram</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-content">
            <div class="container-fluid">
                &copy; 2023 PeRak | Repost by Asrul
            </div>
        </div>
    </footer>

</body>

</html>
