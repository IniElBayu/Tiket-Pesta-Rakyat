<html>
<head>
    <title>PeRak | Daftar Lomba</title>
    <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />
    <style>
        body {
            background-color: #f0fff0;
        }

        .card-panel {
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 10px;
        }

        .teal.card-panel {
            background-color: #008080;
        }

        .teal.card-panel h5 {
            margin-top: 0;
        }

        .green.card-panel {
            background-color: #228B22;
        }

        .green.card-panel h5 {
            margin-top: 0;
        }

        .default.card-panel {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .default.card-panel h1 {
            font-family: 'Courier New';
            font-size: 36px;
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .default.card-panel form {
            margin-top: 20px;
        }

        .default.card-panel form .input-field {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<?php include "navl.php"; ?>

<div class="container">
    <div class="row">
        <div class="col s4">
            <div class="card-panel teal white-text">
                <?php
                include "koneksi.php";
                $username = $_SESSION['user'];
                $query = "SELECT * FROM user WHERE username = ?";
                $statement = $conn->prepare($query);
                $statement->bind_param("s", $username);
                $statement->execute();
                $result = $statement->get_result();

                if ($row = $result->fetch_assoc()) {
                    echo "<h5>Selamat datang, <i>" . $row['username'] . ".</i></h5>";
                    echo "<h5>Log in Sebagai, <i>" . $row['jenis_lomba'] . ".</i></h5>";
                }

                $statement->close();
                $conn->close();
                ?>
            </div>
        </div>
        <div class="col s8">
            <div class="card-panel white-text green">
                <h5><b>Book</b>ingan <i class="ion-ios-cart"></i></h5>
                <a href="keranjang_lomba.php" class="white-text">Open</a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col s12">
            <div class="card-panel default">
                <div class="menu-content">
                    <h1>Daftar Lomba</h1>
                    <form method="post" action="cari_lomba.php">
                        <div class="input-field">
                            <input type="text" name="cari" id="price">
                            <label for="price">Cari</label>
                        </div>
                        <button class="btn waves-effect blue"><i class="fa fa-search"></i> Cari Lomba</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col s12">
            <b>Nb:</b> <i>sebelum mencari lomba, anda harus mengisi </i><i><a href="pengaturanl.php">data diri anda.</i></a>
        </div>
    </div>
</div>
<?php include "footer.php";?>
</body>

</html>
