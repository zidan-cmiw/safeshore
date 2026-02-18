<?php
include 'koneksi.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ambil ID konten dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ambil data dari database
$query = "SELECT * FROM edukasi WHERE id = $id";
$result = $conn->query($query);
$data = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
$langkah = [];
if ($data) {
  $qLangkah = "SELECT * FROM cara_penggunaan WHERE edukasi_id = $id ORDER BY langkah_ke ASC";
  $resLangkah = $conn->query($qLangkah);
  if ($resLangkah && $resLangkah->num_rows > 0) {
    while ($row = $resLangkah->fetch_assoc()) {
      $langkah[] = $row;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?= $data ? htmlspecialchars($data['judul']) . ' - SafeShore' : 'Konten Tidak Ditemukan - SafeShore'; ?>
  </title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER -->
<header class="navbar">
  <div class="logo">
    <img src="assets/images/logo/safeshore_logo.png" alt="Logo SafeShore Admin">
  </div>

  <nav class="nav-admin">
    <ul>
      <li class="nav-item"><a href="index_admin.php">Beranda</a></li>
      <li class="nav-item active"><a href="edukasi_admin.php">Edukasi</a></li>
      <li class="nav-item"><a href="zona-aman_admin.php">Zona Aman</a></li>
      <li class="nav-item"><a href="darurat_admin.php">Informasi Darurat</a></li>
      <li class="nav-item"><a href="tentang_admin.php">Tentang Kami</a></li>
    </ul>

    <div class="logout-container">
      <button class="logout-btn" onclick="logoutAdmin()">Logout</button>
    </div>
  </nav>
</header>

  <!-- DETAIL KONTEN -->
  <main class="detail-edukasi">
    <?php if ($data): ?>
      <div class="detail-header">
        <img 
          src="<?= htmlspecialchars($data['gambar']); ?>" 
          alt="<?= htmlspecialchars($data['judul']); ?>" 
>
        <div class="detail-info">
          <h2><?= htmlspecialchars($data['judul']); ?></h2>
          <p><?= htmlspecialchars($data['deskripsi']); ?></p>
        </div>
      </div>
      <div class="cara-penggunaan">
              <h3>Cara Penggunaan</h3>
              <div class="cara-grid">
                <?php if (!empty($langkah)): ?>
                  <?php foreach ($langkah as $step): ?>
                    <div class="cara-card">
                      <?php if (!empty($step['gambar'])): ?>
                        <img src="<?= htmlspecialchars($step['gambar']); ?>" alt="Langkah <?= $step['langkah_ke']; ?>">
                      <?php endif; ?>
                      <p><?= htmlspecialchars($step['judul_langkah']); ?></p>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <p style="grid-column: 1 / -1; text-align:center; color:#555;">Belum ada langkah penggunaan.</p>
                <?php endif; ?>
              </div>
            </div>
            <a href="edukasi_admin.php" class="btn-back">← Kembali ke Daftar Edukasi</a>
    <?php else: ?>
      <div class="not-found-box">
        <h2>Konten Tidak Ditemukan</h2>
        <p>Maaf, konten edukasi yang Anda cari tidak tersedia atau telah dihapus.</p>
        <a href="edukasi_admin.php" class="btn-back">Kembali ke Daftar Edukasi</a>
      </div>
    <?php endif; ?>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-col">
        <h3>SafeShore</h3>
        <p>SafeShore adalah platform edukasi keselamatan dan kesehatan wisata bahari yang menyediakan edukasi berbentuk teks dan video, peta interaktif, hingga informasi darurat.</p>
      </div>

      <div class="footer-col">
        <h3>Sosial Media</h3>
        <div class="social-icons">
          <a href="https://id.linkedin.com/"><img src="assets/images/sosmed/linkedin.png" alt="LinkedIn"></a>
          <a href="https://wa.me/089876253728"><img src="assets/images/sosmed/whatsapp.png" alt="WhatsApp"></a>
          <a href="https://twitter.com/"><img src="assets/images/sosmed/twitter.png" alt="Twitter"></a>
          <a href="https://facebook.com/"><img src="assets/images/sosmed/facebook.png" alt="Facebook"></a>
          <a href="https://instagram.com/"><img src="assets/images/sosmed/instagram.png" alt="Instagram"></a>
        </div>
        <h4>Kontak Kami</h4>
        <p><a href="tel:089876253728">📞 089876253728</a></p>
        <p><a href="mailto:baharikeselamatan@gmail.com">✉️ baharikeselamatan@gmail.com</a></p>
      </div>
    </div>
  </footer>

</body>
</html>
