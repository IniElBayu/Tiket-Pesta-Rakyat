<?php
    include "koneksi.php";

    $id = $_GET['id_lomba_type'];

    $sql = mysqli_query($conn, 'delete from type_lomba where id_lomba_type="'.$id.'" ');

if($sql) {
    echo "<script>window.alert('Data berhasil dihapus');window.location.href='tipe_lomba.php';</script>";
} else {
    echo "<script>window.alert('Gagal tuk Hapus');window.location.href='tipe_lomba.php';</script>";
}
?>
