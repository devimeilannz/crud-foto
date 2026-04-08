<?php
$host = "localhost";
$user = "root"; // sesuaikan username database CentOS kamu
$pass = "";     // sesuaikan password database CentOS kamu
$db   = "db_crud";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>