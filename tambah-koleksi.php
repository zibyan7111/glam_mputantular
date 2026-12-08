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

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user          = (int)$_SESSION['user_id'];
    $nomor_inventaris = trim($_POST['nomor_inventaris'] ?? '');
    $judul_koleksi    = trim($_POST['judul_koleksi'] ?? '');
    $kategori         = trim($_POST['kategori'] ?? '');
    $era_sejarah      = trim($_POST['era_sejarah'] ?? '');
    $bahan_material   = trim($_POST['bahan_material'] ?? '');
    $ukuran_fisik     = trim($_POST['ukuran_fisik'] ?? '');
    $lokasi_storage   = trim($_POST['lokasi_storage'] ?? '');
    $deskripsi        = trim($_POST['deskripsi'] ?? '');
    $is_featured      = isset($_POST['is_featured']) ? 1 : 0;

    // Default gambar jika admin tidak mengunggah file
    $path_gambar = "images/naskah kakawin.jpg";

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
            $error = "Format foto harus berupa JPG, JPEG, PNG, atau WEBP.";
        }
    }

    if ($error === '') {
        if ($nomor_inventaris === '' || $judul_koleksi === '' || $kategori === '') {
            $error = "Nomor Inventaris, Judul Koleksi, dan Kategori wajib diisi.";
        } else {
            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO tb_koleksi 
                (nomor_inventaris, id_user, judul_koleksi, kategori, era_sejarah, bahan_material, ukuran_fisik, lokasi_storage, deskripsi, gambar, is_featured) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "sissssssssi",
                $nomor_inventaris,
                $id_user,
                $judul_koleksi,
                $kategori,
                $era_sejarah,
                $bahan_material,
                $ukuran_fisik,
                $lokasi_storage,
                $deskripsi,
                $path_gambar,
                $is_featured
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: koleksi.php?status=tambah_sukses");
                exit;
            } else {
                $error = "Gagal menyimpan koleksi (pastikan Nomor Inventaris belum pernah terdaftar).";
            }
        }
    }
}

include "layout/header.php";
?>

<aside>
  <h3>Panel Administrator</h3>
  <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 14px;">
    Tambahkan data inventaris cagar budaya baru ke basis data UPT Museum Negeri Mpu Tantular.
  </p>
  <a href="koleksi.php" class="btn" style="display: block; text-align: center; background: #555;">&larr; Batal & Kembali</a>
</aside>

<main style="flex: 3;">
  <section class="card">
    <h3 style="margin-bottom: 8px;">➕ Tambah Koleksi Museum Baru</h3>
    <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">
      Lengkapi seluruh bidang metadata artefak berikut dengan akurat.
    </p>

    <?php if ($error !== ''): ?>
      <div style="background: #fdecea; border-left: 4px solid #c62828; color: #8e1c1c; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="tambah-koleksi.php" enctype="multipart/form-data">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Nomor Inventaris *</label>
          <input type="text" name="nomor_inventaris" required placeholder="Contoh: 01.1500/TANTULAR"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Kategori Koleksi *</label>
          <select name="kategori" required style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
            <option value="Arkeologi">Arkeologi</option>
            <option value="Filologika">Filologika</option>
            <option value="Etnografika">Etnografika</option>
            <option value="Numismatika">Numismatika</option>
          </select>
        </div>
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Judul / Nama Koleksi *</label>
        <input type="text" name="judul_koleksi" required placeholder="Contoh: Arca Surya Majapahit"
               style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Era Sejarah *</label>
          <input type="text" name="era_sejarah" required placeholder="Contoh: Kerajaan Majapahit (Abad XIV)"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Bahan / Material *</label>
          <input type="text" name="bahan_material" required placeholder="Contoh: Batu Andesit / Perunggu"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Ukuran Fisik *</label>
          <input type="text" name="ukuran_fisik" required placeholder="Contoh: Tinggi: 65 cm | Lebar: 40 cm"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
        <div>
          <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Lokasi Storage / Ruang Pamer *</label>
          <input type="text" name="lokasi_storage" required placeholder="Contoh: Galeri Pamer Tetap Lt. 1"
                 style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;">
        </div>
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Deskripsi & Latar Belakang Sejarah *</label>
        <textarea name="deskripsi" rows="4" required placeholder="Tuliskan deskripsi lengkap dan nilai sejarah artefak..."
                  style="width: 100%; padding: 9px 11px; border: 1px solid #d5c7b2; border-radius: 6px;"></textarea>
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-weight: 600; margin-bottom: 5px; font-size: 13.5px;">Unggah Foto Artefak (JPG/PNG/WEBP)</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
               style="width: 100%; padding: 8px; border: 1px dashed #c89b3c; border-radius: 6px; background: #faf6f0;">
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
          <input type="checkbox" name="is_featured" value="1" checked>
          <span>Tampilkan sebagai <strong>Koleksi Unggulan (Featured)</strong></span>
        </label>
      </div>

      <button type="submit" class="btn btn-accent" style="padding: 11px 22px; font-size: 14px; cursor: pointer; font-weight: 600;">
        💾 Simpan Koleksi ke Database
      </button>
    </form>
  </section>
</main>

<?php include "layout/footer.php"; ?>
