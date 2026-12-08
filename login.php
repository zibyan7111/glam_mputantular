<?php
session_start();

// Jika pengguna sudah memiliki sesi login aktif, langsung arahkan ke katalog koleksi
if (isset($_SESSION['user_id'])) {
    header("Location: koleksi.php");
    exit;
}

include "koneksi.php";

$error = "";
$info  = "";

// Tangani pesan notifikasi dari parameter URL
if (isset($_GET['pesan'])) {
    $pesan_map = [
        'wajib_login'   => 'Silakan login terlebih dahulu untuk mengakses katalog koleksi, layanan tiket, dan fitur favorit.',
        'daftar_sukses' => 'Pendaftaran akun berhasil! Silakan login menggunakan email dan kata sandi Anda.',
        'logout'        => 'Anda telah berhasil keluar dari sesi akun.'
    ];
    $info = $pesan_map[$_GET['pesan']] ?? '';
}

// Proses validasi form saat tombol Masuk diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Alamat email dan kata sandi wajib diisi.";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_user, nama_lengkap, email, password, role FROM tb_user WHERE email = ? LIMIT 1"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user['password'])) {
                // Regenerasi ID sesi untuk mencegah session fixation
                session_regenerate_id(true);

                // Simpan identitas & variasi alias nama agar kompatibel dengan layout/header.php
                $_SESSION['user_id']      = (int)$user['id_user'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['nama']         = $user['nama_lengkap'];
                $_SESSION['user_nama']    = $user['nama_lengkap'];
                $_SESSION['username']     = $user['nama_lengkap'];
                $_SESSION['email']        = $user['email'];
                $_SESSION['role']         = !empty($user['role']) ? $user['role'] : 'pengunjung';

                header("Location: koleksi.php");
                exit;
            } else {
                $error = "Alamat email tidak terdaftar atau kata sandi salah.";
            }
        } else {
            $error = "Terjadi gangguan koneksi kueri ke basis data.";
        }
    }
}

include "layout/header.php";
?>

<aside>
  <h3>Akses Portal GLAM</h3>
  <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 14px;">
    Masuk menggunakan akun terdaftar untuk menjelajahi katalog artefak, menyimpan koleksi favorit, dan mengajukan tiket layanan museum.
  </p>
  <a href="daftar.php" class="btn btn-accent" style="display: block; margin-bottom: 8px; text-align: center;">📝 Buat Akun Baru</a>
  <a href="index.php" class="btn" style="display: block; text-align: center; background: #555;">&larr; Kembali ke Beranda</a>
</aside>

<main style="flex: 3;">
  <section class="card" style="max-width: 540px;">
    <h3 style="margin-bottom: 8px;">Login Akun Pengunjung &amp; Admin</h3>
    <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 18px;">
      UPT Museum Negeri Mpu Tantular Provinsi Jawa Timur
    </p>

    <?php if ($info !== ''): ?>
      <div style="background: #fdf6e7; border-left: 4px solid #c89b3c; color: #3b2418; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13.5px;">
        <?= htmlspecialchars($info) ?>
      </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
      <div style="background: #fdecea; border-left: 4px solid #c62828; color: #8e1c1c; padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13.5px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="on">
      <div style="margin-bottom: 14px;">
        <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px;">Alamat Email</label>
        <input type="email" id="email" name="email" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               placeholder="Contoh: admin@mputantular.go.id"
               style="width: 100%; padding: 10px 12px; border: 1px solid #d5c7b2; border-radius: 6px; font-size: 14px;">
      </div>

      <div style="margin-bottom: 18px;">
        <label for="password" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px;">Kata Sandi</label>
        <input type="password" id="password" name="password" required
               placeholder="Masukkan kata sandi"
               style="width: 100%; padding: 10px 12px; border: 1px solid #d5c7b2; border-radius: 6px; font-size: 14px;">
      </div>

      <button type="submit" class="btn btn-accent" style="width: 100%; padding: 11px; font-size: 14px; cursor: pointer; font-weight: 600;">
        Masuk ke Sistem &rarr;
      </button>
    </form>

    <p style="margin-top: 16px; font-size: 13.5px; text-align: center; color: var(--text-muted);">
      Belum memiliki akun? <a href="daftar.php" style="color: var(--primary-color); font-weight: 600;">Daftar sekarang</a>
    </p>
  </section>
</main>

<?php include "layout/footer.php"; ?>