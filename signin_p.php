<?php
include 'koneksi.php';

$user = $_POST['username'];
$pass = $_POST['password'];

$u = mysqli_real_escape_string($connect, $user);
$p = mysqli_real_escape_string($connect, $pass);

// Query SQL untuk memeriksa username yang sesuai
$sql = mysqli_query($connect, 'SELECT * FROM user WHERE username="' . $u . '"');
$row = mysqli_fetch_assoc($sql);

// Periksa apakah data pengguna ditemukan
if ($row) {
    // Verifikasi password yang dimasukkan dengan password yang disimpan di database
    if (password_verify($pass, $row['password'])) {
        session_start();
        $_SESSION['user'] = $user;

        // Periksa jenis lomba pengguna
        if ($row['jenis_lomba'] == 'Tour') {
            header('Location:tiket/index.php');
        } elseif ($row['jenis_lomba'] == 'Peserta') {
            header('Location:tiket/peserta.php');
        }
        exit();
    }
}

// Jika tidak ada pengguna yang cocok atau password tidak cocok
echo "<script>window.alert('Gagal Sign In!!');window.location.href='signin.php';</script>";
exit();
?>
