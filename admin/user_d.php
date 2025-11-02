<?php
    include "koneksi.php";

    $id_user = $_GET['id_user'];

    $sql = mysqli_query($conn, 'delete from user where id_user="'.$id_user.'" ');

if($sql) {
    echo "<script>window.alert('Data berhasil dihapus');window.location.href='user.php';</script>";
} else {
    echo "<script>window.alert('Gagal tuk Hapus');window.location.href='user.php';</script>";
}
?>
