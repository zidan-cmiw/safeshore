<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';
?>
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header("Location: login_admin.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SafeShore - Edukasi Keselamatan Pantai</title>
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
      <li class="nav-item active"><a href="index_admin.php">Beranda</a></li>
      <li class="nav-item"><a href="edukasi_admin.php">Edukasi</a></li>
      <li class="nav-item"><a href="zona-aman_admin.php">Zona Aman</a></li>
      <li class="nav-item"><a href="darurat_admin.php">Informasi Darurat</a></li>
      <li class="nav-item"><a href="tentang_admin.php">Tentang Kami</a></li>
    </ul>

    <div class="logout-container">
      <button class="logout-btn" onclick="logoutAdmin()">Logout</button>
    </div>
  </nav>
</header>

  <main id="content">
    <!-- HERO -->
    <section class="hero">
      <img src="assets/images/header/pantai_header.jpg" alt="Pantai Tropis" class="hero-image">
      <div class="hero-text">
        <h1>Selamat Datang di <span>SafeShore</span></h1>
        <p>Pantai lebih aman, liburan lebih nyaman.</p>
      </div>
    </section>

    <!-- PALING BANYAK DILIHAT -->
    <section class="carousel-section">
      <h2>Paling Banyak Dilihat</h2>
      <div class="carousel-container">
        <button class="prev-btn">&#10094;</button>
        <div class="carousel">
          <div class="card">
            <img src="assets/images/populer/p3k.jpg" alt="P3K">
            <h3>P3K</h3>
            <p>Edukasi tentang pertolongan pertama di pantai.</p>
          </div>
          <div class="card">
            <img src="assets/images/populer/pelampung.jpg" alt="Pelampung">
            <h3>Pelampung</h3>
            <p>Edukasi tentang penggunaan pelampung saat berenang.</p>
          </div>
          <div class="card">
            <img src="assets/images/populer/rambu_pantai.jpg" alt="Rambu Pantai">
            <h3>Rambu Pantai</h3>
            <p>Kenali tanda dan rambu keselamatan di sekitar pantai.</p>
          </div>
        </div>
        <button class="next-btn">&#10095;</button>
      </div>
    </section>

    <!-- TAHUKAH ANDA -->
    <section class="carousel-section">
      <h2>Tahukah Anda?</h2>
      <div class="carousel-container">
        <button class="prev-btn">&#10094;</button>
        <div class="carousel">
          <div class="card">
            <img src="assets/images/fakta/petir.jpg" alt="Petir">
            <h3>Petir di Laut</h3>
            <p>Petir dapat sangat berbahaya saat berada di area terbuka.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/terumbu_karang.jpg" alt="Terumbu Karang">
            <h3>Terumbu Karang</h3>
            <p>Indonesia memiliki lebih dari 500 spesies terumbu karang!</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/ombak.jpg" alt="Ombak Laut">
            <h3>Ombak Laut</h3>
            <p>Beberapa ombak di pantai memiliki arus kuat yang berbahaya.</p>
          </div>
        </div>
        <button class="next-btn">&#10095;</button>
      </div>
    </section>

<!-- ====================== -->
<!-- 📘 BAGIAN EDUKASI -->
<!-- ====================== -->
<section class="edukasi-section">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;">
    <h2><a href="edukasi.php" style="text-decoration:none;color:inherit;">Edukasi</a></h2>
    <a href="tambah_edukasi.php" class="btn-tambah">+ Tambah Konten</a>
  </div>

  <div class="edukasi-grid">
    <?php
    include 'koneksi.php';
    $query = "SELECT * FROM edukasi ORDER BY tanggal_upload DESC LIMIT 6";
    $result = $conn->query($query);

    $maxSlots = 6;
    $filled = 0;

    if ($result && $result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
        $filled++;
    ?>
        <a href="detail-edukasi.php?id=<?= $row['id']; ?>" class="edu-card-link" style="text-decoration:none;">
          <div class="edu-card">
            <img src="<?= htmlspecialchars($row['gambar']); ?>"
                 alt="<?= htmlspecialchars($row['judul']); ?>"
                 onerror="this.src='assets/images/populer/pelampung.jpg';">
            <div class="edu-overlay"><?= htmlspecialchars($row['judul']); ?></div>
          </div>
        </a>
    <?php
      endwhile;
    endif;

    // placeholder
    for ($i = $filled + 1; $i <= $maxSlots; $i++): ?>
      <div class="edu-card placeholder-card">
        <div class="placeholder">Slot Edukasi #<?= $i ?></div>
      </div>
    <?php endfor; ?>
  </div>
</section>



<!-- ====================== -->
<!-- 🎬 BAGIAN VIDEO EDUKASI -->
<!-- ====================== -->
<section class="carousel-section">
  <div class="section-header" style="display:flex;align-items:center;justify-content:space-between;">
    <h2>Video Edukasi</h2>
    <a href="tambah_video.php" class="btn-tambah">+ Tambah Video</a>
  </div>

  <div class="carousel-container">
    <button class="prev-btn">&#10094;</button>
    <div class="carousel video-carousel">
      <?php
      $query = "SELECT * FROM video_edukasi ORDER BY tanggal_upload DESC";
      $result = $conn->query($query);

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
          <div class="card video-card" 
              data-video="<?= htmlspecialchars($row['video_url']); ?>" 
              data-title="<?= htmlspecialchars($row['judul']); ?>"
              data-desc="<?= htmlspecialchars($row['deskripsi']); ?>">
            
            <!-- Thumbnail -->
            <img src="<?= htmlspecialchars($row['thumbnail']); ?>" 
                alt="<?= htmlspecialchars($row['judul']); ?>" 
                onerror="this.src='assets/images/default-thumb.jpg';">

            <!-- Judul -->
            <h3><?= htmlspecialchars($row['judul']); ?></h3>

            <!-- Tombol Hapus -->
            <button class="delete-btn" onclick="hapusVideo(<?= $row['id']; ?>, event)">🗑</button>
          </div>
      <?php
        endwhile;
      else:
        for ($i = 1; $i <= 4; $i++): ?>
          <div class="card video-card">
            <div style="width:100%;height:200px;background:#eef4ff;border-radius:15px;display:flex;align-items:center;justify-content:center;color:#6883c2;font-weight:600;">
              Slot Video #<?= $i ?>
            </div>
          </div>
      <?php endfor;
      endif;
      $conn->close();
      ?>
    </div>
    <button class="next-btn">&#10095;</button>
  </div>
</section>

<!-- VIDEO POPUP -->
<div id="video-popup" class="video-popup">
  <div class="video-card-popup">
    <span id="close-popup" class="close-btn">&times;</span>
    <h2 id="popup-title">Judul Video</h2>
    <div class="video-frame"><!-- video/iframe muncul disini --></div>
    <p id="popup-desc">Deskripsi video akan tampil di sini.</p>
  </div>
</div>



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
<!-- Popup Konfirmasi Hapus Video -->
<div class="popup-overlay" id="popup-video">
  <div class="popup-box">
    <h3>Yakin ingin menghapus video ini?</h3>
    <div class="popup-btns">
      <button class="btn btn-blue" id="btn-ya-video">Ya</button>
      <button class="btn btn-red" id="btn-tidak-video">Tidak</button>
    </div>
  </div>
</div>
<script src="script.js"></script>
</body>
</html>
