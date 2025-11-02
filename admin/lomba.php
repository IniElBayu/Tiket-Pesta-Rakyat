<html>

<head>
    <title>PeRak | Lomba</title>
    <link rel="icon" href="../image/p.png">
    <link rel="stylesheet" href="../css/materialize.min.css">
    <link rel="stylesheet" href="../css/ionicons.min.css">
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/materialize.min.js"></script>
</head>

<body>
    <?php include "nav.php"; ?>

    <div class="container">
        <div class="row">
            <div class="col s12">
                <div class="card-panel white-text blue">
                    <h5>Jadwal Lomba</h5>
                    <table>
                        <thead style="background-color: rgba(0, 0, 0, 0.25);" class="white-text">
                            <tr>
                                <td>Mulai Lomba</td>
                                <td>Nama Lomba</td>
                                <td>Jenis Lomba</td>
                                <td>Jumlah Maksimal Peserta</td>
                                <td>Tipe Lomba</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody class="white-text">
                            <?php include "koneksi.php";
                            $sql = mysqli_query($conn, 'select * from lomba ');
                            while($dtt = mysqli_fetch_array($sql) ) {
                            ?>
                            <tr>
                                <td>
                                    <?=$dtt['depart'];?>
                                </td>
                                <td>
                                    <?=$dtt['rute_from'];?>
                                </td>
                                <td>
                                    <?=$dtt['rute_to'];?>
                                </td>
                                <td>
                                    <?=$dtt['price'];?>
                                </td>
                                <td>
                                    <?=$dtt['id_trans'];?>
                                </td>
                                <td>
                                    <a href="lomba_d.php?id_rute=<?=$dtt['id_rute'];?>" onclick="return confirm('Sure, want to delete?');"><button class="red btn waves-effect"><i class="ion-trash-b"></i></button></a>
                                    <a href="lomba_u.php?id_rute=<?=$dtt['id_rute'];?>"><button class="yellow btn waves-effect"><i class="ion-edit"></i></button></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col s12">
                <div class="card-panel">
                    <h3><i class="ion-plus"></i>Tambah Lomba</h3>
                    <form method="post" action="lomba_t.php">
                        <div class="input-field">
                            <p class="grey-text">Mulai Lomba</p>
                            <input type="date" name="depart" id="depart">
                        </div>
                        <div class="input-field">
                            <input type="text" name="rute_from" id="rutf" required>
                            <label for="rutf">Nama Lomba</label>
                        </div>
                        <div class="input-field">
                            <input type="text" name="rute_to" id="rutt" required>
                            <label for="rutt">Jenis Lomba</label>
                        </div>
                        <div class="input-field">
                            <input type="number" name="price" id="price">
                            <label for="price">Jumlah Peserta</label>
                        </div>
                        <select name="id_trans" class="browser-default">
                            <option selected disabled>Tipe Lomba: </option>
                            <?php
                                include 'koneksi.php';
                                $result = mysqli_query($conn, "SELECT * FROM type_lomba ");
                                while ($row = mysqli_fetch_assoc($result)) {?>
                                <option value="<?php echo $row['id_trans_type']?>"><?php echo $row['description']?></option>
                            <?php }?>
                        </select>
                        <br>
                        <br>
                        <button class="btn waves-effect green"><i class="ion-plus"></i></button>
                        <a href="index.php" onclick="window.close();"><button class="btn waves-effect red"><i class="ion-close"></i></button></a>
                    </form>
                </div>
            </div>
        </div>
       
    </div>
    <?php include "footer.php";?>
</body>

</html>
