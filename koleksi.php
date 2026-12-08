<?php
session_start();

// PROTEKSI WAJIB LOGIN AKUN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "service/database.php";

$id_user_login = (int)$_SESSION['user_id'];

// Pastikan role pengguna terbaca dari session atau database
if (!isset($_SESSION['role'])) {
    $stmt_role = mysqli_prepare($koneksi, "SELECT role FROM tb_user WHERE id_user = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt_role, "i", $id_user_login);
    mysqli_stmt_execute($stmt_role);
    $res_role = mysqli_stmt_get_result($stmt_role);
    $row_role = mysqli_fetch_assoc($res_role);
    mysqli_stmt_close($stmt_role);
    $_SESSION['role'] = $row_role['role'] ?? 'pengunjung';
}
$is_admin = ($_SESSION['role'] === 'admin');

// Hitung total favorit milik user yang sedang login
$stmt_fav = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM tb_favorit WHERE id_user = ?");
mysqli_stmt_bind_param($stmt_fav, "i", $id_user_login);
mysqli_stmt_execute($stmt_fav);
$res_fav_count = mysqli_stmt_get_result($stmt_fav);
$total_favorit = (int)(mysqli_fetch_assoc($res_fav_count)['total'] ?? 0);
mysqli_stmt_close($stmt_fav);

// Filter kategori, tab favorit, atau kata kunci pencarian
$daftar_kategori = ['Arkeologi', 'Filologika', 'Etnografika', 'Numismatika'];
$status_aksi     = $_GET['status'] ?? '';
$kata_kunci_cari = ($status_aksi === '') ? trim($_GET['q'] ?? '') : '';
$filter_favorit  = ($kata_kunci_cari === '' && isset($_GET['filter']) && $_GET['filter'] === 'favorit');
$kategori_filter = ($kata_kunci_cari === '' && !$filter_favorit && isset($_GET['kategori']) && in_array($_GET['kategori'], $daftar_kategori, true))
    ? $_GET['kategori']
    : '';

// Kueri SQL Teroptimasi dengan Prepared Statement
if ($kata_kunci_cari !== '') {
    $escaped_cari = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $kata_kunci_cari);
    $like_param   = '%' . $escaped_cari . '%';
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT k.id_koleksi, k.nomor_inventaris, k.judul_koleksi, k.kategori, k.era_sejarah, k.lokasi_storage, k.gambar, f.id_favorit
         FROM tb_koleksi k
         LEFT JOIN tb_favorit f ON k.id_koleksi = f.id_koleksi AND f.id_user = ?
         WHERE k.judul_koleksi LIKE ? 
            OR k.nomor_inventaris LIKE ? 
            OR k.kategori LIKE ? 
            OR k.era_sejarah LIKE ?
         ORDER BY k.id_koleksi ASC"
    );
    mysqli_stmt_bind_param($stmt, "issss", $id_user_login, $like_param, $like_param, $like_param, $like_param);
    mysqli_stmt_execute($stmt);
    $query_koleksi = mysqli_stmt_get_result($stmt);
} elseif ($filter_favorit) {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT k.id_koleksi, k.nomor_inventaris, k.judul_koleksi, k.kategori, k.era_sejarah, k.lokasi_storage, k.gambar, f.id_favorit
         FROM tb_koleksi k
         INNER JOIN tb_favorit f ON k.id_koleksi = f.id_koleksi
         WHERE f.id_user = ?
         ORDER BY f.id_favorit DESC"
    );
    mysqli_stmt_bind_param($stmt, "i", $id_user_login);
    mysqli_stmt_execute($stmt);
    $query_koleksi = mysqli_stmt_get_result($stmt);
} elseif ($kategori_filter !== '') {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT k.id_koleksi, k.nomor_inventaris, k.judul_koleksi, k.kategori, k.era_sejarah, k.lokasi_storage, k.gambar, f.id_favorit
         FROM tb_koleksi k
         LEFT JOIN tb_favorit f ON k.id_koleksi = f.id_koleksi AND f.id_user = ?
         WHERE k.kategori = ?
         ORDER BY k.id_koleksi ASC"
    );
    mysqli_stmt_bind_param($stmt, "is", $id_user_login, $kategori_filter);
    mysqli_stmt_execute($stmt);
    $query_koleksi = mysqli_stmt_get_result($stmt);
} else {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT k.id_koleksi, k.nomor_inventaris, k.judul_koleksi, k.kategori, k.era_sejarah, k.lokasi_storage, k.gambar, f.id_favorit
         FROM tb_koleksi k
         LEFT JOIN tb_favorit f ON k.id_koleksi = f.id_koleksi AND f.id_user = ?
         ORDER BY k.id_koleksi ASC"
    );
    mysqli_stmt_bind_param($stmt, "i", $id_user_login);
    mysqli_stmt_execute($stmt);
    $query_koleksi = mysqli_stmt_get_result($stmt);
}

$total_koleksi = $query_koleksi ? mysqli_num_rows($query_koleksi) : 0;

// Notifikasi status aksi & hasil pencarian
$notifikasi = "";
$tipe_notif = "info";

if ($status_aksi !== '') {
    if ($status_aksi === 'tidak_ditemukan') {
        $kata_dicari = trim($_GET['q'] ?? '');
        $notifikasi  = 'Koleksi "' . $kata_dicari . '" tidak ada di dalam daftar koleksi museum.';
        $tipe_notif  = "error";
    } elseif ($status_aksi === 'cari_kosong') {
        $notifikasi = 'Silakan masukkan nama koleksi, nomor inventaris, kategori, atau era sejarah terlebih dahulu.';
        $tipe_notif = "error";
    } else {
        $map_notif = [
            'tambah_sukses' => 'Koleksi baru berhasil ditambahkan ke katalog museum.',
            'edit_sukses'   => 'Data metadata koleksi berhasil diperbarui.',
            'hapus_sukses'  => 'Koleksi berhasil dihapus dari katalog museum.',
            'fav_tambah'    => 'Koleksi ditambahkan ke daftar Favorit Anda.',
            'fav_hapus'     => 'Koleksi dihapus dari daftar Favorit Anda.',
            'akses_ditolak' => 'Akses ditolak! Halaman tersebut khusus untuk akun Administrator.'
        ];
        $notifikasi = $map_notif[$status_aksi] ?? '';
    }
}

include "layout/header.php";
?>

<style>
  .collection-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
  }
  .collection-card {
    background: #fff;
    border: 1px solid #e2d9cc;
    border-radius: 8px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .collection-card img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 12px;
    display: block;
  }
  .admin-bar {
    background: #3b2418;
    color: #fff;
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }
  .card-actions-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 10px;
  }
  .admin-btn-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }
  .btn-fav-active {
    background: #b71c1c !important;
    color: #fff !important;
  }
  .btn-fav-idle {
    background: #faf6f0 !important;
    color: #3b2418 !important;
    border: 1px solid #c89b3c !important;
  }
  @media (max-width: 768px) {
    .collection-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<!-- ZONA SIDEBAR (FILTER KATEGORI, FAVORIT & NAVIGASI) -->
<aside>
  <h3>Koleksi Personal</h3>
  <div class="action-box" style="margin-bottom: 18px;">
    <a href="koleksi.php?filter=favorit" class="btn <?= $filter_favorit ? 'btn-fav-active' : 'btn-fav-idle' ?>" style="display: block; text-align: center; font-weight: 600;">
      ❤️ Koleksi Favorit Saya (<?= $total_favorit ?>)
    </a>
  </div>

  <h3>Filter Kategori</h3>
  <div class="action-box">
    <a href="koleksi.php" class="btn <?= ($kata_kunci_cari === '' && !$filter_favorit && $kategori_filter === '') ? 'btn-accent' : '' ?>" style="display: block; margin-bottom: 8px; text-align: center;">Semua Koleksi</a>
    <?php foreach ($daftar_kategori as $kat): ?>
      <a href="koleksi.php?kategori=<?= urlencode($kat) ?>" class="btn <?= (!$filter_favorit && $kategori_filter === $kat) ? 'btn-accent' : '' ?>" style="display: block; margin-bottom: 8px; text-align: center;">
        <?= htmlspecialchars($kat) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <h3 style="margin-top: 20px;">Navigasi</h3>
  <a href="pendaftaran.php" class="btn btn-accent" style="display: block; margin-bottom: 8px; text-align: center;">📝 Ajukan Tiket / Riset</a>
  <a href="index.php" class="btn" style="display: block; text-align: center; background: #555;">&larr; Kembali ke Beranda</a>
</aside>

<!-- ZONA KONTEN UTAMA -->
<main style="flex: 3;">
  <?php if ($is_admin): ?>
    <div class="admin-bar">
      <div>
        <strong style="color: #c89b3c; font-size: 14px;">🛡️ MODE ADMINISTRATOR MUSEUM</strong>
        <div style="font-size: 12.5px; opacity: 0.9;">Anda memiliki hak penuh untuk menambah, mengubah, dan menghapus data artefak.</div>
      </div>
      <a href="tambah-koleksi.php" class="btn btn-accent" style="font-weight: 600; white-space: nowrap;">
        ➕ Tambah Koleksi Baru
      </a>
    </div>
  <?php endif; ?>

  <?php if ($notifikasi !== ''): ?>
    <?php if ($tipe_notif === 'error'): ?>
      <div style="background: #fdecea; border-left: 4px solid #c62828; color: #8e1c1c; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; font-weight: 500;">
        ⚠️ <?= htmlspecialchars($notifikasi) ?>
      </div>
    <?php else: ?>
      <div style="background: #fdf6e7; border-left: 4px solid #c89b3c; color: #3b2418; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; font-weight: 500;">
        <?= htmlspecialchars($notifikasi) ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 8px;">
      <h3 style="margin: 0;">
        <?php if ($kata_kunci_cari !== ''): ?>
          🔍 Hasil Pencarian: "<?= htmlspecialchars($kata_kunci_cari) ?>"
        <?php elseif ($filter_favorit): ?>
          ❤️ Daftar Koleksi Favorit Saya
        <?php elseif ($kategori_filter !== ''): ?>
          Daftar Katalog Koleksi — Kategori <?= htmlspecialchars($kategori_filter) ?>
        <?php else: ?>
          Daftar Katalog Koleksi Museum
        <?php endif; ?>
      </h3>

      <?php if ($kata_kunci_cari !== ''): ?>
        <a href="koleksi.php" class="btn" style="background: #6c757d; font-size: 12.5px; padding: 6px 12px;">
          ✕ Reset Pencarian
        </a>
      <?php endif; ?>
    </div>

    <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">
      <?php if ($kata_kunci_cari !== ''): ?>
        Ditemukan <strong><?= $total_koleksi ?></strong> koleksi yang sesuai dengan kata kunci pencarian Anda.
      <?php else: ?>
        Menampilkan <strong><?= $total_koleksi ?></strong> koleksi warisan sejarah dan cagar budaya UPT Museum Negeri Mpu Tantular.
      <?php endif; ?>
    </p>

    <div class="collection-grid">
      <?php if ($total_koleksi > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query_koleksi)): ?>
          <?php $sudah_favorit = !empty($row['id_favorit']); ?>
          <article class="collection-card">
            <div>
              <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul_koleksi']) ?>" onerror="this.src='images/naskah kakawin.jpg';">
              <div class="collection-body">
                <h4><?= htmlspecialchars($row['judul_koleksi']) ?></h4>
                <p class="card-meta">No. Inv: <strong><?= htmlspecialchars($row['nomor_inventaris']) ?></strong></p>
                <p class="card-meta">Kategori: <?= htmlspecialchars($row['kategori']) ?> | Era: <?= htmlspecialchars($row['era_sejarah']) ?></p>
                <p class="card-meta" style="margin-bottom: 12px;">Lokasi: <?= htmlspecialchars($row['lokasi_storage']) ?></p>
              </div>
            </div>

            <div class="card-actions-group">
              <a href="detail-koleksi.php?id=<?= (int)$row['id_koleksi'] ?>" class="btn btn-accent" style="display: block; text-align: center;">
                Lihat Metadata / Detail &rarr;
              </a>

              <a href="toggle-favorit.php?id=<?= (int)$row['id_koleksi'] ?>&asal=<?= $filter_favorit ? 'favorit' : 'katalog' ?>"
                 class="btn <?= $sudah_favorit ? 'btn-fav-active' : 'btn-fav-idle' ?>"
                 style="display: block; text-align: center; font-size: 13px;">
                <?= $sudah_favorit ? '❤️ Tersimpan di Favorit' : '🤍 Tambah ke Favorit' ?>
              </a>

              <?php if ($is_admin): ?>
                <div class="admin-btn-row">
                  <a href="edit-koleksi.php?id=<?= (int)$row['id_koleksi'] ?>" class="btn" style="background: #2e5a44; text-align: center; font-size: 13px;">
                    ✏️ Edit
                  </a>
                  <a href="hapus-koleksi.php?id=<?= (int)$row['id_koleksi'] ?>"
                     onclick="return confirm('Yakin ingin menghapus koleksi <?= htmlspecialchars(addslashes($row['judul_koleksi'])) ?> secara permanen?');"
                     class="btn" style="background: #8e1c1c; text-align: center; font-size: 13px;">
                    🗑️ Hapus
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="grid-column: 1 / -1; color: var(--text-muted);">
          <?= $filter_favorit ? 'Anda belum menyimpan koleksi favorit apa pun. Klik tombol "Tambah ke Favorit" pada katalog koleksi.' : 'Belum ada data koleksi untuk kategori ini.' ?>
        </p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
include "layout/footer.php";
?>