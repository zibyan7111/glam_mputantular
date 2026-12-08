<?php 
session_start();

// PROTEKSI WAJIB LOGIN (WAJIB MEMBUAT AKUN TERLEBIH DAHULU)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "koneksi.php";

$pesan_error = "";
$user_id_login = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama      = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $identitas = mysqli_real_escape_string($koneksi, trim($_POST['identitas']));
    $instansi  = mysqli_real_escape_string($koneksi, trim($_POST['instansi']));
    $email     = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $telepon   = mysqli_real_escape_string($koneksi, trim($_POST['telepon']));
    $kategori  = mysqli_real_escape_string($koneksi, trim($_POST['kategori_pemohon'] ?? ''));
    $layanan   = mysqli_real_escape_string($koneksi, trim($_POST['layanan'] ?? ''));
    $tanggal   = mysqli_real_escape_string($koneksi, trim($_POST['tanggal']));
    $jumlah    = (int)$_POST['jumlah'];

    if (empty($nama) || empty($identitas) || empty($instansi) || empty($email) || empty($telepon) || empty($kategori) || empty($layanan) || empty($tanggal)) {
        $pesan_error = "⚠️ Pendaftaran Ditolak: Kolom bertanda (*) belum terisi lengkap!";
    } elseif (!strpos($email, '@')) {
        $pesan_error = "❌ Pendaftaran Ditolak: Alamat email tidak valid (wajib menggunakan '@')!";
    } elseif (strlen($identitas) < 8) {
        $pesan_error = "❌ Pendaftaran Ditolak: Nomor NIK / NIM minimal 8 digit!";
    } else {
        $status_akses = ($kategori == "Peneliti Independen / Dosen") 
            ? "Akses Penuh (Manuskrip & Vault)" 
            : "Akses Reguler (Galeri Pameran)";

        $kode_tiket = 'TKT-MPU-' . rand(100000, 999999);

        // INSERT DENGAN FOREIGN KEY ID_USER NOT NULL
        $query = "INSERT INTO tb_tiket 
                  (kode_tiket, id_user, nama_pemohon, nomor_identitas, nama_instansi, alamat_email, nomor_telepon, kategori_pemohon, jenis_layanan, tanggal_kunjungan, jumlah_peserta, status_akses) 
                  VALUES 
                  ('$kode_tiket', $user_id_login, '$nama', '$identitas', '$instansi', '$email', '$telepon', '$kategori', '$layanan', '$tanggal', $jumlah, '$status_akses')";

        if (mysqli_query($koneksi, $query)) {
            header("Location: tiket.php?kode=" . $kode_tiket);
            exit;
        } else {
            $pesan_error = "❌ Gagal menyimpan tiket ke database: " . mysqli_error($koneksi);
        }
    }
}

include "layout/header.php"; 
?>

<!-- NOTIFIKASI TOAST -->
<div class="toast-container">
  <?php if (!empty($pesan_error)): ?>
    <div class="toast toast-danger">
      <span><?= $pesan_error ?></span>
      <button onclick="this.parentElement.remove()" style="background:none; border:none; color:white; font-size:16px; cursor:pointer; margin-left:10px;">✕</button>
    </div>
  <?php endif; ?>
</div>

<!-- SIDEBAR PANDUAN -->
<aside>
  <h3>Panduan Pengisian</h3>
  <div class="info-box" style="font-size: 13px; line-height: 1.6;">
    <p><strong>⚠️ Petunjuk Validasi:</strong></p>
    <ul style="padding-left: 18px; margin-top: 5px;">
      <li>Seluruh kolom bertanda bintang (*) wajib diisi.</li>
      <li>Alamat email harus menggunakan simbol '@'.</li>
      <li>Nomor NIK/NIM/NIP wajib berisi angka minimal 8 digit.</li>
    </ul>
    <hr style="margin: 15px 0; border: 0; border-top: 1px solid var(--border-color);">
    <p style="font-size: 12px; color: #27ae60; font-weight: bold;">
      👤 Terautentikasi sebagai:<br>#<?= $_SESSION['user_id'] ?> (<?= htmlspecialchars($_SESSION['user_nama']) ?>)
    </p>
  </div>
</aside>


<main style="flex: 3;">
  <section class="card">
    <h3>Formulir Pendaftaran Layanan & Izin Riset Koleksi</h3>
    <p style="font-size: 14px; margin-bottom: 20px; color: #555;">
      Isi formulir pendaftaran di bawah ini untuk menerbitkan tiket kunjungan digital yang tersimpan di database MySQL.
    </p>

    <form action="pendaftaran.php" method="POST" class="registration-form">
      <div class="form-group">
        <label for="nama_lengkap">1. Nama Lengkap Pemohon *</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($_SESSION['user_nama'] ?? '') ?>" required>
      </div>

      <div class="form-row">
        <div class="form-group" style="flex: 1;">
          <label for="identitas">2. Nomor NIK / NIM / NIP *</label>
          <input type="text" id="identitas" name="identitas" class="form-control" placeholder="Contoh: 250911722217 (Min 8 digit)" required>
        </div>
        <div class="form-group" style="flex: 1;">
          <label for="instansi">3. Nama Instansi / Universitas *</label>
          <input type="text" id="instansi" name="instansi" class="form-control" placeholder="Contoh: Universitas Negeri Malang" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group" style="flex: 1;">
          <label for="email">4. Alamat Email Resmi *</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>" required>
        </div>
        <div class="form-group" style="flex: 1;">
          <label for="telepon">5. No. WhatsApp / HP *</label>
          <input type="tel" id="telepon" name="telepon" class="form-control" placeholder="Contoh: 081234567890" required>
        </div>
      </div>

      <div class="form-group">
        <label for="kategori_pemohon">6. Kategori Pemohon *</label>
        <select id="kategori_pemohon" name="kategori_pemohon" class="form-control" required>
          <option value="" disabled selected>-- Pilih Kategori --</option>
          <option value="Mahasiswa / Siswa (Edukasi)">Mahasiswa / Siswa (Edukasi)</option>
          <option value="Peneliti Independen / Dosen">Peneliti Independen / Dosen</option>
          <option value="Masyarakat Umum / Instansi">Masyarakat Umum / Instansi</option>
        </select>
      </div>

      <div class="form-group">
        <label for="layanan">7. Jenis Layanan yang Diajukan *</label>
        <select id="layanan" name="layanan" class="form-control" required>
          <option value="" disabled selected>-- Pilih Layanan Museum --</option>
          <option value="Izin Riset Naskah Kuno (Filologika)">Izin Riset Naskah Kuno (Filologika)</option>
          <option value="Izin Studi Artefak & Prasasti (Arkeologi)">Izin Studi Artefak & Prasasti (Arkeologi)</option>
          <option value="Reservasi Kunjungan Edukasi Rombongan">Reservasi Kunjungan Edukasi Rombongan</option>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group" style="flex: 1;">
          <label for="tanggal">8. Tanggal Kunjungan *</label>
          <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group" style="flex: 1;">
          <label for="jumlah">9. Jumlah Peserta (Orang) *</label>
          <input type="number" id="jumlah" name="jumlah" class="form-control" value="1" min="1" required>
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px;">
        <button type="submit" class="btn btn-accent" style="padding: 10px 24px; cursor: pointer;">
          🚀 Kirim Pendaftaran
        </button>
        <button type="reset" class="btn" style="background: #7f8c8d; color: white;">
          🔄 Reset
        </button>
      </div>
    </form>
  </section>
</main>

<?php include "layout/footer.php"; ?>