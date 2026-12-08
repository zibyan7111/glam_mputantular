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
if ($id_koleksi <= 0) {
    header("Location: koleksi.php");
    exit;
}

// Ambil data koleksi yang akan diedit
$stmt_get = mysqli_prepare(
    $koneksi,
    "SELECT id_koleksi, nomor_inventaris, judul_koleksi, kategori, era_sejarah, bahan_material, ukuran_fisik, lokasi_storage, deskripsi, gambar, is_featured 
     FROM tb_koleksi WHERE id_koleksi = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt_get, "i", $id_koleksi);
mysqli_stmt_execute($stmt_get);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));

if (!$data) {
    header("Location: koleksi.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_inventaris = trim($_POST['nomor_inventaris'] ?? '');
    $judul_koleksi    = trim($_POST['judul_koleksi'] ?? '');
    $kategori         = trim($_POST['kategori'] ?? '');
    $era_sejarah      = trim($_POST['era_sejarah'] ?? '');
    $bahan_material   = trim($_POST['bahan_material'] ?? '');
    $ukuran_fisik     = trim($_POST['ukuran_fisik'] ?? '');
    $lokasi_storage   = trim($_POST['lokasi_storage'] ?? '');
    $deskripsi        = trim($_POST['deskripsi'] ?? '');
    $is_featured      = isset($_POST['is_featured']) ? 1 : 0;
    $path_gambar      = $data['gambar'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $izin_ext = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $izin_ext)) {
            if (!is_dir('images')) {
                mkdir('images', 0755, true);
            }
            $nama_file_baru = "images/koleksi_" . time() . "_" . random_int(100, 999) . "." . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $nama_file_baru)) {
                $path_gambar = $nama_file_baru;
            }
        } else {
            $error = "Format foto baru harus berupa JPG, JPEG, PNG, atau WEBP.";
        }
    }

    if ($error === '') {
        $stmt_upd = mysqli_prepare(
            $koneksi,
            "UPDATE tb_koleksi SET 
                nomor_inventaris = ?, 
                judul_koleksi = ?, 
                kategori = ?, 
                era_sejarah = ?, 
                bahan_material = ?, 
                ukuran_fisik = ?, 
                lokasi_storage = ?, 
                deskripsi = ?, 
                gambar = ?, 
                is_featured = ? 
             WHERE id_koleksi = ?"
        );
        mysqli_stmt_bind_param(
            $stmt_upd,
            "sssssssssii",
            $nomor_inventaris,
            $judul_koleksi,
            $kategori,
            $era_sejarah,
            $bahan_material,
            $ukuran_fisik,
            $lokasi_storage,
            $deskripsi,
            $path_gambar,
            $is_featured,
            $id_koleksi
        );

        if (mysqli_stmt_execute($stmt_upd)) {
            header("Location: koleksi.php?status=edit_sukses");
            exit;
        } else {
            $error = "Gagal memperbarui data koleksi.";
        }
    }
}

include "layout/header.php";
?>

<aside>
  <h3>Panel Administrator</h3>
  <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 14px;">
    Perbarui informasi kuratorial atau ganti foto dokumentasi koleksi museum.
  </p>
  <a href="koleksi.php" class="btn" style="display: block; text-align: center; background: #555;">&larr; Batal & Kembali</a>
</aside>

<main style="flex: 3;">
  <section class="card">
    <h3 style="margin-bottom: 8px;">✏️ Edit Metadata Koleksi</h3>
    <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">
      Mengubah data: <strong><?= htmlspecialchars($data['judul_koleksi']) ?></strong>
    </p>

    <?php if ($error !== ''): ?>
      <div style="background: #fdecea; border-left: 4px solid #c62828; color: #8e1c1c; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="edit-koleksi.php?id=<?= $id_koleksi ?>" enctype="multipart/form-data">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Nomor Inventaris *</label>
          <input type="text" name="nomor_inventaris" required value="<?= htmlspecialchars($data['nomor_inventaris']) ?>"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Kategori Koleksi *</label>
          <select name="kategori" required style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
            <?php foreach (['Arkeologi', 'Filologika', 'Etnografika', 'Numismatika'] as $kat): ?>
              <option value="<?= $kat ?>" <?= $data['kategori'] === $kat ? 'selected' : '' ?>><?= $kat ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Judul / Nama Koleksi *</label>
        <input type="text" name="judul_koleksi" required value="<?= htmlspecialchars($data['judul_koleksi']) ?>"
               style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Era Sejarah *</label>
          <input type="text" name="era_sejarah" required value="<?= htmlspecialchars($data['era_sejarah']) ?>"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Bahan / Material *</label>
          <input type="text" name="bahan_material" required value="<?= htmlspecialchars($data['bahan_material']) ?>"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Ukuran Fisik *</label>
          <input type="text" name="ukuran_fisik" required value="<?= htmlspecialchars($data['ukuran_fisik']) ?>"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Lokasi Storage / Ruang Pamer *</label>
          <input type="text" name="lokasi_storage" required value="<?= htmlspecialchars($data['lokasi_storage']) ?>"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Deskripsi & Latar Belakang Sejarah *</label>
        <textarea name="deskripsi" rows="4" required
                  style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Foto Saat Ini & Ganti Foto (Opsional)</label>
        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 8px;">
          <img src="<?= htmlspecialchars($data['gambar']) ?>" alt="Preview" style="width: 90px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #ccc;">
          <span style="font-size: 12.5px; color: var(--text-muted);">Biarkan kosong jika tidak ingin mengganti foto artefak.</span>
        </div>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
               style="width: 100%; padding: 8px; border: 1px dashed #c89b3c; border-radius: 6px; background: #faf6f0;">
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
          <input type="checkbox" name="is_featured" value="1" <?= (int)$data['is_featured'] === 1 ? 'checked' : '' ?>>
          <span>Tampilkan sebagai <strong>Koleksi Unggulan (Featured)</strong></span>
        </label>
      </div>

      <button type="submit" class="btn btn-accent" style="padding: 11px 22px; font-size: 14px; cursor: pointer; font-weight: 600;">
        💾 Simpan Perubahan
      </button>
    </form>
  </section>
</main>

<?php include "layout/footer.php"; ?>