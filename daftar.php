<?php 
session_start();
include "koneksi.php";

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama       = mysqli_real_escape_string($koneksi, trim($_POST['reg_nama']));
    $email      = mysqli_real_escape_string($koneksi, trim($_POST['reg_email']));
    $password   = trim($_POST['reg_password']);
    $konfirmasi = trim($_POST['reg_konfirmasi']);

    if (empty($nama) || empty($email) || empty($password) || empty($konfirmasi)) {
        $pesan_error = "⚠️ Pendaftaran Ditolak: Seluruh kolom wajib diisi!";
    } elseif (!strpos($email, '@')) {
        $pesan_error = "❌ Pendaftaran Ditolak: Format alamat email tidak valid!";
    } elseif (strlen($password) < 6) {
        $pesan_error = "❌ Pendaftaran Ditolak: Kata sandi minimal 6 karakter!";
    } elseif ($password !== $konfirmasi) {
        $pesan_error = "❌ Pendaftaran Ditolak: Konfirmasi kata sandi tidak cocok!";
    } else {
        $cek_email = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE email = '$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            $pesan_error = "⚠️ Email ini sudah terdaftar di database!";
        } else {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO tb_user (nama_lengkap, email, password) VALUES ('$nama', '$email', '$password_hashed')";
            
            if (mysqli_query($koneksi, $query)) {
                header("Location: login.php?pesan=daftar_sukses");
                exit;
            } else {
                $pesan_error = "❌ Gagal menyimpan ke database: " . mysqli_error($koneksi);
            }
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

<!-- SIDEBAR INFORMASI -->
<aside>
  <h3>Manfaat Memiliki Akun</h3>
  <div class="info-box" style="font-size: 13px; line-height: 1.6;">
    <p><strong>✨ Keuntungan Mendaftar:</strong></p>
    <ul style="padding-left: 18px; margin-top: 5px; color: #555;">
      <li>Tersimpan langsung di basis data MySQL server.</li>
      <li>Mempermudah pengisian otomatis saat pengajuan tiket.</li>
      <li>Mendapatkan akses prioritas layanan edukasi museum.</li>
    </ul>
    <hr style="margin: 15px 0; border: 0; border-top: 1px solid var(--border-color);">
    <p style="font-size: 12px; color: #666;">Sudah memiliki akun?</p>
    <a href="login.php" class="btn btn-accent" style="display: block; text-align: center; margin-top: 8px;">🔑 Masuk / Login Akun</a>
  </div>
</aside>

<!-- MAIN CONTENT -->
<main style="flex: 3;">
  <section class="card">
    <h3>Buat Akun Pengunjung Baru</h3>
    <p style="font-size: 14px; margin-bottom: 20px; color: #555;">
      Lengkapi data diri Anda di bawah ini untuk tersimpan di basis data portal UPT Museum Negeri Mpu Tantular.
    </p>

    <form action="daftar.php" method="POST" class="registration-form">
      <div class="form-group">
        <label for="reg_nama">1. Nama Lengkap *</label>
        <input type="text" id="reg_nama" name="reg_nama" class="form-control" placeholder="Masukkan nama lengkap sesuai KTP/KTM" value="<?= isset($_POST['reg_nama']) ? htmlspecialchars($_POST['reg_nama']) : '' ?>" required>
      </div>

      <div class="form-group">
        <label for="reg_email">2. Alamat Email *</label>
        <input type="email" id="reg_email" name="reg_email" class="form-control" placeholder="nama@domain.com" value="<?= isset($_POST['reg_email']) ? htmlspecialchars($_POST['reg_email']) : '' ?>" required>
      </div>

      <div class="form-row">
        <div class="form-group" style="flex: 1;">
          <label for="reg_password">3. Kata Sandi *</label>
          <input type="password" id="reg_password" name="reg_password" class="form-control" placeholder="Minimal 6 karakter" required>
        </div>
        <div class="form-group" style="flex: 1;">
          <label for="reg_konfirmasi">4. Konfirmasi Kata Sandi *</label>
          <input type="password" id="reg_konfirmasi" name="reg_konfirmasi" class="form-control" placeholder="Ulangi kata sandi" required>
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px;">
        <button type="submit" class="btn btn-accent" style="padding: 10px 24px; cursor: pointer;">
          📝 Buat Akun Sekarang
        </button>
        <button type="reset" class="btn" style="background: #7f8c8d; color: white;">
          🔄 Reset
        </button>
      </div>
    </form>
  </section>
</main>

<?php include "layout/footer.php"; ?>