<?php
session_start();

// PROTEKSI WAJIB LOGIN AKUN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "koneksi.php";

// Ambil data dari database tb_koleksi (dengan fallback data lokal)
$query_koleksi = mysqli_query($koneksi, "SELECT * FROM tb_koleksi WHERE nomor_inventaris = '01.0890/TANTULAR' LIMIT 1");
$data_db = mysqli_fetch_assoc($query_koleksi);

include "layout/header.php"; 
?>

<!-- ZONA SIDEBAR (AKSES, FITUR, & NAVIGASI KEMBALI) -->
<aside>
  <h3>Akses & Fitur</h3>
  <div class="action-box">
    <a href="#" onclick="alert('Metadata PDF Prasasti Batu berhasil diunduh!'); return false;" class="btn btn-accent" style="display: block; margin-bottom: 10px; text-align: center;">📄 Unduh Metadata PDF</a>
    <a href="#" onclick="alert('Tautan koleksi disalin ke papan klip!'); return false;" class="btn" style="display: block; margin-bottom: 20px; text-align: center; background: #6f452d;">🔗 Bagikan Tautan</a>
  </div>
  
  <h3>Navigasi Kembali</h3>
  <a href="koleksi.php" class="btn" style="display: block; margin-bottom: 8px; text-align: center;">&larr; Kembali ke Koleksi</a>
  <a href="pendaftaran.php" class="btn btn-accent" style="display: block; margin-bottom: 8px; text-align: center;">📝 Ajukan Izin / Tiket</a>
  <a href="index.php" class="btn" style="display: block; text-align: center; background: #555;">&larr; Kembali ke Beranda</a>
</aside>

<!-- ZONA KONTEN UTAMA (RINCIAN METADATA ARTEFAK) -->
<main style="flex: 3;">
  <section class="card">
    
    <div class="breadcrumb">
      <a href="index.php">Home</a> &gt; 
      <a href="koleksi.php">Koleksi</a> &gt; 
      <strong>Detail Artefak</strong>
    </div>

    <h3 style="margin-bottom: 6px;"><?= $data_db ? htmlspecialchars($data_db['judul_koleksi']) : 'Prasasti Batu Jawa Kuno' ?></h3>
    <p class="card-meta" style="margin-bottom: 20px;">No. Inventaris: <strong><?= $data_db ? htmlspecialchars($data_db['nomor_inventaris']) : '01.0890/TANTULAR' ?></strong></p>

    <div class="detail-wrapper">
      
      <div class="media-viewer">
        <img src="<?= $data_db ? htmlspecialchars($data_db['gambar']) : 'images/batu prasasti.jpg' ?>" alt="Foto Prasasti Batu" class="detail-img" onerror="this.src='images/batu prasasti.jpg';">
      </div>

      <table class="metadata-table">
        <tr>
          <th>No. Inventaris</th>
          <td><?= $data_db ? htmlspecialchars($data_db['nomor_inventaris']) : '01.0890/TANTULAR' ?></td>
        </tr>
        <tr>
          <th>Kategori</th>
          <td><?= $data_db ? htmlspecialchars($data_db['kategori']) : 'Arkeologi (Epigrafi / Prasasti)' ?></td>
        </tr>
        <tr>
          <th>Bahan / Material</th>
          <td><?= $data_db ? htmlspecialchars($data_db['bahan_material']) : 'Batu Alam / Batu Andesit Keras' ?></td>
        </tr>
        <tr>
          <th>Era Sejarah</th>
          <td><?= $data_db ? htmlspecialchars($data_db['era_sejarah']) : 'Abad ke-14 (Kerajaan Majapahit)' ?></td>
        </tr>
        <tr>
          <th>Bahasa / Aksara</th>
          <td>Jawa Kuno / Aksara Kawi</td>
        </tr>
        <tr>
          <th>Ukuran Fisik</th>
          <td><?= $data_db ? htmlspecialchars($data_db['ukuran_fisik']) : 'Tinggi: 80 cm | Lebar: 50 cm' ?></td>
        </tr>
        <tr>
          <th>Lokasi Storage</th>
          <td><?= $data_db ? htmlspecialchars($data_db['lokasi_storage']) : 'Ruang Pamer Outdoor Lapangan Arkeologi' ?></td>
        </tr>
      </table>

    </div>

    <div class="detail-description">
      <h4 style="color: var(--primary-color); margin-bottom: 8px; border-bottom: 1px solid var(--border-color); padding-bottom: 5px;">
        Deskripsi & Latar Belakang Sejarah
      </h4>
      <p style="font-size: 14px; line-height: 1.7; color: var(--text-color); text-align: justify;">
        <?= $data_db ? htmlspecialchars($data_db['deskripsi']) : 'Prasasti batu ini memuat guratan aksara Kawi yang berisi penetapan wilayah Sima (tanah bebas pajak) serta keputusan hukum atau anugerah dari raja pada era Majapahit. Prasasti batu ini merupakan sumber primer penting bagi para epigraf untuk merekonstruksi struktur tata kelola wilayah dan perekonomian masyarakat Jawa Timur kuno.' ?>
      </p>
    </div>

  </section>
</main>

<?php include "layout/footer.php"; ?>