<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "service/database.php";

$id_user_login = (int)$_SESSION['user_id'];
$is_admin      = (($_SESSION['role'] ?? 'pengunjung') === 'admin');
$id_koleksi    = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_koleksi <= 0) {
    header("Location: koleksi.php");
    exit;
}

// Ambil seluruh metadata artefak beserta nama kurator/petugas & status favorit user
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT k.id_koleksi, k.nomor_inventaris, k.judul_koleksi, k.kategori, k.era_sejarah,
            k.bahan_material, k.ukuran_fisik, k.lokasi_storage, k.deskripsi, k.gambar,
            u.nama_lengkap AS petugas_input, f.id_favorit
     FROM tb_koleksi k
     LEFT JOIN tb_user u ON k.id_user = u.id_user
     LEFT JOIN tb_favorit f ON k.id_koleksi = f.id_koleksi AND f.id_user = ?
     WHERE k.id_koleksi = ?
     LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "ii", $id_user_login, $id_koleksi);
mysqli_stmt_execute($stmt);
$koleksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$koleksi) {
    header("Location: koleksi.php?status=tidak_ditemukan&q=" . urlencode("ID #" . $id_koleksi));
    exit;
}

$sudah_favorit = !empty($koleksi['id_favorit']);

include "layout/header.php";
?>

<aside>
  <h3>Aksi Koleksi</h3>
  <a href="toggle-favorit.php?id=<?= (int)$koleksi['id_koleksi'] ?>&asal=katalog"
     class="btn <?= $sudah_favorit ? 'btn-accent' : '' ?>"
     style="display: block; margin-bottom: 8px; text-align: center; <?= $sudah_favorit ? 'background:#b71c1c; color:#fff;' : '' ?>">
    <?= $sudah_favorit ? '❤️ Tersimpan di Favorit' : '🤍 Simpan ke Favorit' ?>
  </a>

  <?php if ($is_admin): ?>
    <a href="edit-koleksi.php?id=<?= (int)$koleksi['id_koleksi'] ?>" class="btn" style="display: block; margin-bottom: 8px; text-align: center; background: #2e5a44;">
      ✏️ Edit Metadata Koleksi
    </a>
  <?php endif; ?>

  <a href="pendaftaran.php" class="btn btn-accent" style="display: block; margin-bottom: 8px; text-align: center;">
    📝 Ajukan Riset Artefak Ini
  </a>
  <a href="koleksi.php" class="btn" style="display: block; text-align: center; background: #555;">
    &larr; Kembali ke Katalog
  </a>
</aside>

<main style="flex: 3;">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
      <span style="background: #fdf6e7; color: #5c3a21; border: 1px solid #c89b3c; padding: 4px 10px; border-radius: 4px; font-size: 12.5px; font-weight: 600;">
        Kategori: <?= htmlspecialchars($koleksi['kategori']) ?>
      </span>
      <span style="font-size: 13px; color: var(--text-muted);">
        Nomor Inventaris: <strong><?= htmlspecialchars($koleksi['nomor_inventaris']) ?></strong>
      </span>
    </div>

    <h2 style="margin-bottom: 16px; color: #2b1810;"><?= htmlspecialchars($koleksi['judul_koleksi']) ?></h2>

    <div style="margin-bottom: 20px; text-align: center; background: #faf6f0; padding: 14px; border-radius: 8px; border: 1px solid #e2d9cc;">
      <img src="<?= htmlspecialchars($koleksi['gambar']) ?>"
           alt="<?= htmlspecialchars($koleksi['judul_koleksi']) ?>"
           onerror="this.src='images/naskah kakawin.jpg';"
           style="max-width: 100%; max-height: 400px; object-fit: contain; border-radius: 6px;">
    </div>

    <h4 style="margin-bottom: 10px; border-bottom: 1px solid #e2d9cc; padding-bottom: 6px;">Deskripsi &amp; Nilai Sejarah</h4>
    <p style="line-height: 1.7; font-size: 14.5px; margin-bottom: 22px; color: #333;">
      <?= nl2br(htmlspecialchars($koleksi['deskripsi'])) ?>
    </p>

    <h4 style="margin-bottom: 10px; border-bottom: 1px solid #e2d9cc; padding-bottom: 6px;">Spesifikasi Metadata Kuratorial</h4>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px 8px; font-weight: 600; width: 32%; color: #4a2e1b;">Nomor Inventaris</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['nomor_inventaris']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee; background: #faf8f5;">
        <td style="padding: 10px 8px; font-weight: 600; color: #4a2e1b;">Kategori Koleksi</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['kategori']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px 8px; font-weight: 600; color: #4a2e1b;">Era / Periode Sejarah</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['era_sejarah']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee; background: #faf8f5;">
        <td style="padding: 10px 8px; font-weight: 600; color: #4a2e1b;">Bahan / Material</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['bahan_material']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px 8px; font-weight: 600; color: #4a2e1b;">Dimensi / Ukuran Fisik</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['ukuran_fisik']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee; background: #faf8f5;">
        <td style="padding: 10px 8px; font-weight: 600; color: #4a2e1b;">Lokasi Penyimpanan / Pamer</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['lokasi_storage']) ?></td>
      </tr>
      <tr>
        <td style="padding: 10px 8px; font-weight: 600; color: #4a2e1b;">Kurator / Petugas Pendata</td>
        <td style="padding: 10px 8px;"><?= htmlspecialchars($koleksi['petugas_input'] ?? 'Administrator Museum') ?></td>
      </tr>
    </table>
  </section>
</main>

<?php include "layout/footer.php"; ?>