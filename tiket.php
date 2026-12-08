<?php 
session_start();

// PROTEKSI WAJIB LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?pesan=wajib_login");
    exit;
}

include "koneksi.php";

$kode = isset($_GET['kode']) ? mysqli_real_escape_string($koneksi, $_GET['kode']) : '';
$user_id_login = $_SESSION['user_id'];

// Ambil data tiket milik user yang login dari MySQL
$query = mysqli_query($koneksi, "SELECT * FROM tb_tiket WHERE kode_tiket = '$kode' AND id_user = $user_id_login");
$tiket = mysqli_fetch_assoc($query);

if (!$tiket) {
    echo "<script>
            alert('⚠️ Tiket tidak ditemukan atau Anda tidak memiliki akses ke tiket ini!');
            window.location.href = 'pendaftaran.php';
          </script>";
    exit;
}

include "layout/header.php"; 
?>

<!-- NOTIFIKASI HIJAU BERHASIL -->
<div class="toast-container">
  <div class="toast toast-success">
    <span>✅ Pendaftaran Berhasil! Data Tersimpan di Database MySQL.</span>
    <button onclick="this.parentElement.remove()" style="background:none; border:none; color:white; font-size:16px; cursor:pointer; margin-left:10px;">✕</button>
  </div>
</div>

<!-- TIKET DIGITAL -->
<main style="flex: 1; max-width: 800px; margin: 0 auto; width: 100%;">
  <section class="card" style="border: 2px solid #27ae60; background: #ffffff;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px dashed #27ae60; padding-bottom: 15px; margin-bottom: 20px;">
      <div>
        <h2 style="color: #3b2418; margin: 0;">TIKET PERIZINAN & LAYANAN DIGITAL</h2>
        <p style="font-size: 12px; color: #666; margin-top: 4px;">UPT Museum Negeri Mpu Tantular Jawa Timur</p>
      </div>
      <div style="text-align: right;">
        <span style="background-color: #27ae60; color: white; padding: 6px 14px; border-radius: 20px; font-weight: bold; font-size: 12px; display: inline-block;">
          DITERIMA
        </span>
        <p style="font-size: 11px; color: #888; margin-top: 5px;">NO: <strong><?= htmlspecialchars($tiket['kode_tiket']) ?></strong></p>
      </div>
    </div>

    <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;">
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; width: 35%; color: #3b2418;">ID User Pemohon</td>
        <td style="padding: 10px;">#<?= htmlspecialchars($tiket['id_user']) ?> (<?= htmlspecialchars($_SESSION['user_nama']) ?>)</td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Nama Pemohon</td>
        <td style="padding: 10px;"><?= htmlspecialchars($tiket['nama_pemohon']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">NIK / NIM / NIP</td>
        <td style="padding: 10px;"><?= htmlspecialchars($tiket['nomor_identitas']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Instansi / Lembaga</td>
        <td style="padding: 10px;"><?= htmlspecialchars($tiket['nama_instansi']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Email & WhatsApp</td>
        <td style="padding: 10px;"><?= htmlspecialchars($tiket['alamat_email']) ?> / <?= htmlspecialchars($tiket['nomor_telepon']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Kategori Pemohon</td>
        <td style="padding: 10px;"><?= htmlspecialchars($tiket['kategori_pemohon']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Layanan Museum</td>
        <td style="padding: 10px; font-weight: bold; color: #27ae60;"><?= htmlspecialchars($tiket['jenis_layanan']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Status Hak Akses</td>
        <td style="padding: 10px; font-weight: bold; color: #c89b3c;"><?= htmlspecialchars($tiket['status_akses']) ?></td>
      </tr>
      <tr style="border-bottom: 1px solid #eee;">
        <td style="padding: 10px; font-weight: bold; color: #3b2418;">Tanggal Kunjungan</td>
        <td style="padding: 10px;"><?= date('d-m-Y', strtotime($tiket['tanggal_kunjungan'])) ?> (<?= htmlspecialchars($tiket['jumlah_peserta']) ?> orang)</td>
      </tr>
    </table>

    <div style="background-color: #f8fcf9; border: 1px solid #27ae60; padding: 15px; border-radius: 6px; text-align: center; margin-top: 20px;">
      <p style="font-size: 12px; color: #27ae60; font-weight: bold; margin-bottom: 8px;">
        ✔ Data pendaftaran tersimpan resmi. Tunjukkan tiket digital ini kepada petugas saat berkunjung.
      </p>
      <div style="font-family: monospace; font-size: 22px; letter-spacing: 4px; font-weight: bold; color: #3b2418;">
        ||| | ||||| ||| |||| || ||||| |||
      </div>
      <p style="font-size: 11px; color: #888; margin-top: 4px;"><?= htmlspecialchars($tiket['kode_tiket']) ?></p>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 20px; justify-content: center;">
      <button onclick="window.print()" class="btn btn-accent" style="padding: 10px 20px; cursor: pointer;">
        🖨️ Cetak / Simpan Tiket (PDF)
      </button>
      <a href="pendaftaran.php" class="btn" style="background: #7f8c8d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px;">
        ⬅️ Kembali ke Formulir
      </a>
    </div>

  </section>
</main>

<?php include "layout/footer.php"; ?>