<html>
<head>
<title>PeRak | Edit Transfortasi </title>
    <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css" />
</head>
<body>
    <?php include "nav.php"; ?>
    <div class="container">
        <div class="row">
            <div class="col s10">
                <div class="card-panel">
                    <h3><i class="fa fa-edit fa-0.1x"></i> Edit Transportasi</h3>
                    <?php
                    include "koneksi.php";
                    $id = $_GET['id_trans'];
                    $sql = mysqli_query($conn, 'SELECT * FROM trans WHERE id_trans="'.$id.'" ');
                    $dtt = mysqli_fetch_array($sql);
                    ?>
                    <form method="post" action="trans_uu.php?id_trans=<?=$dtt['id_trans'];?>">
                        <div class="input-field">
                            <?php
                            $rang = range(1, 9);
                            shuffle($rang);
                            $c = implode($rang);
                            $code = $c;
                            ?>
                            <input type="text" name="codec" id="code" value="<?=$code;?>" class="btn disabled">
                            <label for="code">Code</label>
                        </div>
                        <div class="input-field">
                            <input type="text" name="description" id="desc" value="<?=$dtt['description'];?>" required>
                            <label for="desc">Description</label>
                        </div>
                        <div class="input-field">
                            <?php
                            $r = range(1, 1);
                            shuffle($r);
                            $b = implode($r);
                            $seat = $b;
                            ?>
                            <input type="text" name="seatc" id="seat" value="<?=$seat;?>" class="btn disabled">
                            <label for="seat">Seat</label>
                        </div>
                        <select name="id_trans" class="browser-default">
                            <option selected disabled>Type: </option>
                            <?php
                            include 'koneksi.php';
                            $result = mysqli_query($conn, "SELECT * FROM type_trans ");
                            while ($row = mysqli_fetch_assoc($result)) {?>
                                <option value="<?php echo $row['id_trans_type']?>"><?php echo $row['description']?></option>
                            <?php }?>
                        </select>
                        <br>
                        <br>
                        <button class="btn waves-effect green"><i class="fa fa-save fa-0.1x"></i> Save</button>
                        <a href="index.php" onclick="window.close();"><button class="btn waves-effect red"><i class="ion-close"></i> Close</button></a>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
    <?php include "footer.php";?>
</body>
</html>
