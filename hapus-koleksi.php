<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

if (($_SESSION['role'] ?? 'pengunjung') !== 'admin') {
    header("Location: koleksi.php?status=akses_ditolak");
    exit;
}

include "koneksi.php";

$id_koleksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_koleksi > 0) {
    // Ambil path gambar sebelum baris dihapus
    $stmt_cek = mysqli_prepare($koneksi, "SELECT gambar FROM tb_koleksi WHERE id_koleksi = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt_cek, "i", $id_koleksi);
    mysqli_stmt_execute($stmt_cek);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));

    if ($row) {
        $stmt_del = mysqli_prepare($koneksi, "DELETE FROM tb_koleksi WHERE id_koleksi = ?");
        mysqli_stmt_bind_param($stmt_del, "i", $id_koleksi);
        mysqli_stmt_execute($stmt_del);

        // Hapus file fisik jika bukan 3 gambar bawaan awal
        $gambar_bawaan = [
            'images/Arca Ganesha Batu Candi.jpg',
            'images/batu prasasti.jpg',
            'images/naskah kakawin.jpg'
        ];
        if (!in_array($row['gambar'], $gambar_bawaan) && file_exists($row['gambar'])) {
            @unlink($row['gambar']);
        }

        header("Location: koleksi.php?status=hapus_sukses");
        exit;
    }
}

header("Location: koleksi.php");
exit;