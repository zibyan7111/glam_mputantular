<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sudah_login   = isset($_SESSION['user_id']);
$nama_pengguna = $_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? $_SESSION['user_nama'] ?? 'Pengunjung';
$role_pengguna = $_SESSION['role'] ?? 'pengunjung';
$nilai_search  = (($_GET['status'] ?? '') === '') ? trim($_GET['q'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UPT Museum Negeri Mpu Tantular — Portal GLAM</title>
  <link rel="stylesheet" href="style.css">
  <style>
    header .brand {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    header .brand img {
      height: 54px;
      width: auto;
      object-fit: contain;
      flex-shrink: 0;
    }
    nav ul {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      list-style: none;
      margin: 0;
      padding: 0;
      gap: 6px;
    }
    nav ul li a {
      display: inline-block;
    }
  </style>
</head>
<body>

<header>
  <div class="brand">
    <img src="images/logo mpu tantular.png" alt="Logo Museum Negeri Mpu Tantular" onerror="this.style.display='none';">
    <div>
      <h1>UPT Museum Negeri Mpu Tantular</h1>
      <p>Sistem Informasi Digital GLAM — Warisan Budaya &amp; Sejarah Jawa Timur</p>
    </div>
  </div>

  <form action="cari-koleksi.php" method="GET" class="search-box">
    <input type="text" name="q" value="<?= htmlspecialchars($nilai_search) ?>" placeholder="Cari koleksi, era, kategori..." aria-label="Pencarian Koleksi">
    <button type="submit">Cari</button>
  </form>
</header>

<nav>
  <ul>
    <li><a href="index.php">Beranda</a></li>
    <li><a href="koleksi.php">Katalog Koleksi</a></li>
    <li><a href="pendaftaran.php">Layanan Riset &amp; Tiket</a></li>
    <?php if ($sudah_login): ?>
      <li style="margin-left: auto; color: #f5e6c8; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
        <span>Halo, <strong><?= htmlspecialchars($nama_pengguna) ?></strong> (<?= htmlspecialchars(ucfirst($role_pengguna)) ?>)</span>
        <a href="logout.php" style="background: #8e1c1c; padding: 5px 12px; border-radius: 4px; color: #fff;">Keluar</a>
      </li>
    <?php else: ?>
      <li style="margin-left: auto;"><a href="login.php">Masuk Akun</a></li>
    <?php endif; ?>
  </ul>
</nav>

<div class="main-container">