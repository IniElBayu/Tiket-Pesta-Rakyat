<?php
include "koneksi.php";

$res_code = $_POST['res_code'];
$res_at = $_POST['res_a'];
$res_date = $_POST['res_d'];
$seat = $_POST['seat'];
$depart = $_POST['depart'];
$price = $_POST['price'];
$id_user = $_POST['id_user'];
$id_customer = $_POST['id_customer'];
$id_rute = $_POST['id_rute'];
$status = $_POST['status'];

// Memulai transaksi
mysqli_begin_transaction($conn);

try {
  // Menyiapkan pernyataan SQL dengan parameter terikat
  $sql = "INSERT INTO reserv (reserv_code, reserv_at, reserv_date, seat, depart, price, id_user, id_customer, id_rute, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "ssssssssis", $res_code, $res_at, $res_date, $seat, $depart, $price, $id_user, $id_customer, $id_rute, $status);

  // Menjalankan pernyataan SQL
  mysqli_stmt_execute($stmt);

  // Commit transaksi jika berhasil
  mysqli_commit($conn);

  echo "<script>window.alert('Sedang dalam Proses, mohon tunggu!');window.location.href='keranjang_lomba.php';</script>";
} catch (mysqli_sql_exception $e) {
  // Rollback transaksi jika terjadi kesalahan
  mysqli_rollback($conn);

  echo "<script>window.alert('Gagal');window.location.href='peserta.php';</script>";
}

// Menutup pernyataan dan koneksi
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
