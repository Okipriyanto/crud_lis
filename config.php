<?php
// Tampilkan seluruh error PHP di browser
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once("config.php");
$host     = "localhost";
$user     = "root";
$password = "";
$database = "lis_db"; // Sesuaikan nama database LIS kamu

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>