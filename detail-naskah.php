<?php
session_start();

// PROTEKSI WAJIB LOGIN AKUN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "koneksi.php";

// Ambil data dari database tb_koleksi (dengan fallback data lokal)
$query_koleksi = mysqli_query($koneksi, "SELECT * FROM tb_koleksi WHERE nomor_inventaris = '03.1248/TANTULAR' LIMIT 1");
$data_db = mysqli_fetch_assoc($query_koleksi);

include "layout/header.php"; 
?>

<!-- ZONA SIDEBAR (AKSES, FITUR, & NAVIGASI KEMBALI) -->
<aside>
  <h3>Akses & Fitur</h3>
  <div class="action-box">
    <a href="#" onclick="alert('Metadata PDF Naskah Lontar berhasil diunduh!'); return false;" class="btn btn-accent" style="display: block; margin-bottom: 10px; text-align: center;">📄 Unduh Metadata PDF</a>
    <a href="#" onclick="alert('Tautan koleksi disalin ke papan klip!'); return false;" class="btn" style="display: block; margin-bottom: 20px; text-align: center; background: #6f452d;">🔗 Bagikan Tautan</a>
  </div>
  
  <h3>Navigasi Kembali</h3>
  <a href="koleksi.php" class="btn" style="display: block; margin-bottom: 8px; text-align: center;">&larr; Kembali ke Koleksi</a>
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

    <h3 style="margin-bottom: 6px;"><?= $data_db ? htmlspecialchars($data_db['judul_koleksi']) : 'Naskah Lontar Kakawin (Era Majapahit)' ?></h3>
    <p class="card-meta" style="margin-bottom: 20px;">No. Inventaris: <strong><?= $data_db ? htmlspecialchars($data_db['nomor_inventaris']) : '03.1248/TANTULAR' ?></strong></p>

    <div class="detail-wrapper">
      
      <div class="media-viewer">
        <img src="<?= $data_db ? htmlspecialchars($data_db['gambar']) : 'images/naskah kakawin.jpg' ?>" alt="Foto Naskah Lontar Kakawin" class="detail-img" onerror="this.src='images/naskah kakawin.jpg';">
      </div>

      <table class="metadata-table">
        <tr>
          <th>No. Inventaris</th>
          <td><?= $data_db ? htmlspecialchars($data_db['nomor_inventaris']) : '03.1248/TANTULAR' ?></td>
        </tr>
        <tr>
          <th>Kategori</th>
          <td><?= $data_db ? htmlspecialchars($data_db['kategori']) : 'Filologika (Naskah Kuno / Manuskrip)' ?></td>
        </tr>
        <tr>
          <th>Bahan / Material</th>
          <td><?= $data_db ? htmlspecialchars($data_db['bahan_material']) : 'Daun Lontar & Bambu (Borassus flabellifer)' ?></td>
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
          <td><?= $data_db ? htmlspecialchars($data_db['ukuran_fisik']) : 'Panjang: 45 cm | Lebar: 3.5 cm' ?></td>
        </tr>
        <tr>
          <th>Lokasi Storage</th>
          <td><?= $data_db ? htmlspecialchars($data_db['lokasi_storage']) : 'Ruang Vault Koleksi Filologika Lt. 2' ?></td>
        </tr>
      </table>

    </div>

    <div class="detail-description">
      <h4 style="color: var(--primary-color); margin-bottom: 8px; border-bottom: 1px solid var(--border-color); padding-bottom: 5px;">
        Deskripsi & Latar Belakang Sejarah
      </h4>
      <p style="font-size: 14px; line-height: 1.7; color: var(--text-color); text-align: justify;">
        <?= $data_db ? htmlspecialchars($data_db['deskripsi']) : 'Naskah lontar ini memuat tulisan sastra Kakawin berbahasa Jawa Kuno yang digoreskan menggunakan pisau ukir khusus (pengutik) di atas lembaran daun lontar yang telah dikeringkan. Koleksi ini menjadi bukti penting perkembangan literasi dan sistem kebudayaan istana pada era Kerajaan Majapahit. Fisik objek tersimpan dalam wadah khusus beriklim teratur di Ruang Storage UPT Museum Negeri Mpu Tantular guna menjaga kerapuhan media tulis alami dari pengaruh kelembapan udara.' ?>
      </p>
    </div>

  </section>
</main>

<?php include "layout/footer.php"; ?>