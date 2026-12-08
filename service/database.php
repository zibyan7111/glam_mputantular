<?php
// Modul Koneksi Basis Data Terpusat - UPT Museum Negeri Mpu Tantular
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_glam_mputantular";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi ke basis data gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>