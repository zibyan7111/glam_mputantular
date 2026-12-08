<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "koneksi.php";

$id_user = (int)$_SESSION['user_id'];
$id_koleksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$asal = (isset($_GET['asal']) && $_GET['asal'] === 'favorit') ? '?filter=favorit&' : '?';

if ($id_koleksi > 0) {
    // Cek apakah koleksi sudah ada di daftar favorit user ini
    $stmt_cek = mysqli_prepare($koneksi, "SELECT id_favorit FROM tb_favorit WHERE id_user = ? AND id_koleksi = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt_cek, "ii", $id_user, $id_koleksi);
    mysqli_stmt_execute($stmt_cek);
    $res_cek = mysqli_stmt_get_result($stmt_cek);

    if ($row_fav = mysqli_fetch_assoc($res_cek)) {
        // Jika sudah ada -> Hapus dari favorit
        $id_fav = (int)$row_fav['id_favorit'];
        $stmt_del = mysqli_prepare($koneksi, "DELETE FROM tb_favorit WHERE id_favorit = ?");
        mysqli_stmt_bind_param($stmt_del, "i", $id_fav);
        mysqli_stmt_execute($stmt_del);
        $status = "fav_hapus";
    } else {
        // Jika belum ada -> Tambahkan ke favorit
        $stmt_ins = mysqli_prepare($koneksi, "INSERT INTO tb_favorit (id_user, id_koleksi) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt_ins, "ii", $id_user, $id_koleksi);
        mysqli_stmt_execute($stmt_ins);
        $status = "fav_tambah";
    }

    header("Location: koleksi.php" . $asal . "status=" . $status);
    exit;
}

header("Location: koleksi.php");
exit;