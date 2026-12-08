<?php
session_start();

// PROTEKSI WAJIB LOGIN AKUN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "service/database.php";

$keyword = trim($_GET['q'] ?? '');

// Jika kotak pencarian dikosongkan
if ($keyword === '') {
    header("Location: koleksi.php?status=cari_kosong");
    exit;
}

// Escape karakter wildcard SQL (% dan _) agar input user tetap aman & akurat
$escaped_keyword = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $keyword);
$like_param      = '%' . $escaped_keyword . '%';

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total 
     FROM tb_koleksi 
     WHERE judul_koleksi LIKE ? 
        OR nomor_inventaris LIKE ? 
        OR kategori LIKE ? 
        OR era_sejarah LIKE ?"
);
mysqli_stmt_bind_param($stmt, "ssss", $like_param, $like_param, $like_param, $like_param);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$jumlah_cocok = (int)($row['total'] ?? 0);

if ($jumlah_cocok > 0) {
    // Tampilkan semua hasil yang cocok dalam daftar katalog koleksi.php
    header("Location: koleksi.php?q=" . urlencode($keyword));
    exit;
} else {
    // Tampilkan peringatan merah di koleksi.php jika tidak ditemukan
    header("Location: koleksi.php?status=tidak_ditemukan&q=" . urlencode($keyword));
    exit;
}
?>