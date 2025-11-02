<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

$id_trans = $_GET['id_trans'];
$desc = $_POST['description'];
$id_ty = $_POST['id_trans'];

$stmt = mysqli_prepare($conn, "UPDATE trans SET description = ?, id_trans_type = ? WHERE id_trans = ?");
mysqli_stmt_bind_param($stmt, "ssi", $desc, $id_ty, $id_trans);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo "<script>alert('Data berhasil diubah');window.location.href='trans.php';</script>";
} else {
    echo "<script>alert('Data gagal diubah');window.close();</script>";
    var_dump(mysqli_error($conn)); // Pernyataan untuk debugging yang menampilkan kesalahan MySQL (jika ada)
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
