<?php 
session_start();
include "koneksi.php";

$notif_ulasan = "";

// LOGIKA TAMBAH ULASAN (MENGGUNAKAN ID_USER LOGGED IN)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kirim_ulasan'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?pesan=wajib_login");
        exit;
    }

    $id_user_login   = $_SESSION['user_id'];
    $nama_pengunjung = mysqli_real_escape_string($koneksi, trim($_POST['nama_pengunjung']));
    $pesan_saran     = mysqli_real_escape_string($koneksi, trim($_POST['pesan_saran']));

    if (!empty($nama_pengunjung) && !empty($pesan_saran)) {
        $query = "INSERT INTO tb_ulasan (id_user, nama_pengunjung, pesan_saran) VALUES ($id_user_login, '$nama_pengunjung', '$pesan_saran')";
        if (mysqli_query($koneksi, $query)) {
            $notif_ulasan = "✅ Pesan & kesan berhasil dikirim ke database!";
        } else {
            $notif_ulasan = "❌ Gagal menyimpan pesan: " . mysqli_error($koneksi);
        }
    }
}

include "layout/header.php"; 
?>

<aside>
  <h3>Informasi Museum</h3>
  <div class="info-box" style="font-size: 13px; line-height: 1.6; margin-bottom: 20px;">
    <p><strong>📍 Alamat Lengkap:</strong><br>
    Jl. Raya Buduran, Kemiri, Kec. Buduran, Kabupaten Sidoarjo, Jawa Timur 61252</p>
    <br>
    <p><strong>🕒 Jam Operasional:</strong><br>
    • Selasa - Minggu: 08.00 - 15.00 WIB<br>
    • Senin & Libur Nasional: <i>Tutup</i></p>
    <br>
    <p><strong>🎟️ Harga Tiket Masuk:</strong><br>
    • Pelajar / Anak: Rp 3.000<br>
    • Dewasa / Umum: Rp 5.000<br>
    • Wisatawan Asing: Rp 15.000</p>
    <br>
    <p><strong>📞 Layanan Kontak:</strong><br>
    Telp: (031) 8921824<br>
    Email: museum.mputantular@jatimprov.go.id</p>
  </div>

  <h3>Pesan & Kesan Pengunjung</h3>
  
  <?php if (!empty($notif_ulasan)): ?>
    <p style="font-size: 12px; color: #27ae60; font-weight: bold; margin-bottom: 10px;"><?= $notif_ulasan ?></p>
  <?php endif; ?>

  <?php if (isset($_SESSION['user_id'])): ?>
    <form action="index.php" method="POST" style="display: flex; flex-direction: column; gap: 8px;">
      <input type="text" name="nama_pengunjung" value="<?= htmlspecialchars($_SESSION['user_nama']) ?>" class="form-control" style="font-size: 12px; padding: 6px 10px;" required>
      <textarea name="pesan_saran" placeholder="Tuliskan kesan atau saran Anda..." rows="3" class="form-control" style="font-size: 12px; padding: 6px 10px;" required></textarea>
      <button type="submit" name="kirim_ulasan" class="btn btn-accent" style="cursor: pointer; padding: 6px 10px; font-size: 12px;">Kirim Pesan</button>
    </form>
  <?php else: ?>
    <div style="background: #fdfbf7; border: 1px solid var(--border-color); padding: 12px; border-radius: 6px; text-align: center;">
      <p style="font-size: 12px; color: #666; margin-bottom: 8px;">🔒 Wajib login akun untuk mengirim ulasan.</p>
      <a href="login.php" class="btn btn-accent" style="font-size: 11px; padding: 5px 10px; display: inline-block;">Login Sekarang</a>
    </div>
  <?php endif; ?>
</aside>

<!-- ZONA MAIN CONTENT -->
<main style="flex: 3;">
  
  <!-- CARD 1: SAMBUTAN & GALERI FOTO -->
  <section class="card" style="margin-bottom: 20px;">
    <h3>Selamat Datang di Portal Digital UPT Museum Negeri Mpu Tantular</h3>
    <p style="font-size: 14px; line-height: 1.7; margin-bottom: 15px;">
      UPT Museum Negeri Mpu Tantular bertugas menyimpan, melestarikan, dan mengedukasi masyarakat mengenai warisan sejarah Jawa Timur sejak era prasejarah, Kerajaan Hindu-Buddha, era Islam, hingga era kolonial dan modern. Melalui portal digital ini, kami berkomitmen untuk memperluas aksesibilitas informasi koleksi serta mendukung preservasi budaya secara berkelanjutan.
    </p>

    <div class="gallery">
      <figure>
        <img src="images/festival-tantular-mnkn-dom.jpg" alt="Festival Tantular" onerror="this.src='images/naskah kakawin.jpg'">
        <figcaption>Festival Tantular</figcaption>
      </figure>
      <figure>
        <img src="images/museum01-scaled.jpg" alt="Gedung Utama Museum" onerror="this.src='images/Arca Ganesha Batu Candi.jpg'">
        <figcaption>Gedung Utama Museum</figcaption>
      </figure>
    </div>
  </section>

  <!-- CARD 2: SOROTAN KOLEKSI UNGGULAN -->
  <section class="card" style="margin-bottom: 20px;">
    <h3>Sorotan Koleksi Unggulan</h3>
    <p style="font-size: 13px; color: #666; margin-bottom: 15px;">
      Jelajahi beberapa koleksi artefak penting warisan sejarah yang dipamerkan di museum:
    </p>

    <div class="collection-grid" style="grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));">
      
      <div class="card" style="padding: 12px;">
        <div class="card-img" style="height: 110px;">
          <img src="images/naskah kakawin.jpg" alt="Naskah Lontar">
        </div>
        <div class="card-body">
          <h4 class="card-title" style="font-size: 0.85rem;">Naskah Lontar Kakawin</h4>
          <p class="card-meta" style="font-size: 11px; margin-bottom: 10px;">Filologika | Majapahit</p>
          <a href="detail-naskah.php" class="btn btn-accent" style="font-size: 11px; padding: 5px 8px;">Detail &rarr;</a>
        </div>
      </div>

      <div class="card" style="padding: 12px;">
        <div class="card-img" style="height: 110px;">
          <img src="images/Arca Ganesha Batu Candi.jpg" alt="Arca Ganesha">
        </div>
        <div class="card-body">
          <h4 class="card-title" style="font-size: 0.85rem;">Arca Ganesha Candi</h4>
          <p class="card-meta" style="font-size: 11px; margin-bottom: 10px;">Arkeologi | Singhasari</p>
          <a href="detail-ganesha.php" class="btn" style="font-size: 11px; padding: 5px 8px;">Detail &rarr;</a>
        </div>
      </div>

      <div class="card" style="padding: 12px;">
        <div class="card-img" style="height: 110px;">
          <img src="images/batu prasasti.jpg" alt="Prasasti Batu">
        </div>
        <div class="card-body">
          <h4 class="card-title" style="font-size: 0.85rem;">Prasasti Batu Kuno</h4>
          <p class="card-meta" style="font-size: 11px; margin-bottom: 10px;">Arkeologi | Majapahit</p>
          <a href="detail-prasasti.php" class="btn" style="font-size: 11px; padding: 5px 8px;">Detail &rarr;</a>
        </div>
      </div>

    </div>
    
    <div style="text-align: right; margin-top: 15px;">
      <a href="koleksi.php" style="color: var(--secondary-color); font-weight: bold; font-size: 13px; text-decoration: none;">
        Lihat Seluruh Katalog Koleksi &rarr;
      </a>
    </div>
  </section>

  <!-- CARD 3: FASILITAS & LAYANAN MUSEUM -->
  <section class="card">
    <h3>Fasilitas & Layanan Museum</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; font-size: 13px;">
      <div style="background: #fdfbf7; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
        <strong style="color: var(--primary-color);">🏛️ Ruang Pameran Tetap</strong>
        <p style="margin-top: 5px; color: #555; font-size: 12px;">Menampilkan koleksi Etnografika, Numismatika, dan Arkeologi.</p>
      </div>
      <div style="background: #fdfbf7; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
        <strong style="color: var(--primary-color);">📚 Perpustakaan & Riset</strong>
        <p style="margin-top: 5px; color: #555; font-size: 12px;">Akses pustaka naskah kuno bagi studi akademis dan penelitian.</p>
      </div>
      <div style="background: #fdfbf7; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px;">
        <strong style="color: var(--primary-color);">🚌 Layanan Rombongan</strong>
        <p style="margin-top: 5px; color: #555; font-size: 12px;">Pemanduan edukasi sekolah dengan pengajuan formulir pendaftaran.</p>
      </div>
    </div>
  </section>

</main>

<?php include "layout/footer.php"; ?>