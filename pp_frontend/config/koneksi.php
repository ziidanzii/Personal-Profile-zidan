<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "portofolio_pkl";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// echo"koneksi berhasil";
