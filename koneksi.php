<?php
$host = "localhost";
$user = "devin";
$pass = "123";
$database = "ujian_devin";
$table = "nama_kelas";

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
$link = $conn;
?>
