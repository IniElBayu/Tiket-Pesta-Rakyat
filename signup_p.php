<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $jenis_lomba = $_POST['jenis_lomba'];

    // Periksa jika ada field yang kosong
    if (empty($username) || empty($password) || empty($fullname) || empty($jenis_lomba)) {
        header("Location: signup.php?error=emptyfields");
        exit();
    } else {
        // Periksa validitas inputan lainnya (misalnya, panjang karakter, karakter yang diperbolehkan, dll.)

        // Hash password sebelum disimpan ke database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Query SQL untuk menyimpan data ke tabel user (sesuaikan dengan struktur tabel Anda)
        $sql = "INSERT INTO user (username, password, fullname, jenis_lomba) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $username, $hashedPassword, $fullname, $jenis_lomba);
        mysqli_stmt_execute($stmt);

        // Cek apakah query berhasil dijalankan
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("Location: signin.php?signup=success");
            exit();
        } else {
            header("Location: signup.php?error=unknown");
            exit();
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connect);
} else {
    header("Location: signup.php");
    exit();
}
?>
