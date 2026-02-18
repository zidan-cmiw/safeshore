<?php
include "koneksi.php";

if (isset($_GET['search'])) {
  $keyword = $_GET['search'];
  $query = mysqli_query($conn, "SELECT * FROM pantai WHERE nama_pantai LIKE '%$keyword%' LIMIT 1");
  $data = mysqli_fetch_assoc($query);
} else {
  $query = mysqli_query($conn, "SELECT * FROM pantai ORDER BY id ASC LIMIT 1");
  $data = mysqli_fetch_assoc($query);
}


// Jika belum ada data pantai di database
if (!$data) {
  $data = [
    'nama_pantai' => 'Belum Ada Data',
    'alamat' => 'Silakan tambahkan data peta terlebih dahulu.',
    'link_maps' => '',
  ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zona Aman - SafeShore</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://kit.fontawesome.com/a2e0b5f6f1.js" crossorigin="anonymous"></script>
</head>
<body>
<header class="navbar">
  <div class="logo">
    <img src="assets/images/logo/safeshore_logo.png" alt="Logo SafeShore Admin">
  </div>

  <nav class="nav-admin">
    <ul>
      <li class="nav-item"><a href="index_admin.php">Beranda</a></li>
      <li class="nav-item"><a href="edukasi_admin.php">Edukasi</a></li>
      <li class="nav-item active"><a href="zona-aman_admin.php">Zona Aman</a></li>
      <li class="nav-item"><a href="darurat_admin.php">Informasi Darurat</a></li>
      <li class="nav-item"><a href="tentang_admin.php">Tentang Kami</a></li>
    </ul>

    <div class="logout-container">
      <button class="logout-btn" onclick="logoutAdmin()">Logout</button>
    </div>
  </nav>
</header>

<main id="content">
  <section class="hero">
    <img src="assets/images/header/pantai_header3.jpg" alt="Pantai Tropis" class="hero-image">
    <div class="hero-text">
      <h1>Temukan Zona Aman di <span>Setiap Pantai</span></h1>
      <p>Jelajahi peta interaktif kami untuk tahu area aman dan waspada sebelum berlibur.</p>
    </div>
  </section>

  <main class="zona-aman">
    <section class="info">
      <div class="info-header">
        <h2><?= htmlspecialchars($data['nama_pantai']); ?></h2>
        <form method="GET" class="search-boxzonaaman">
          <input type="text" name="search" placeholder="Cari pantai" />
          <button type="submit"><i class="fas fa-search">🔍</i></button>
        </form>
      </div>

      <p><?= htmlspecialchars($data['alamat']); ?></p>

      <div class="map-box">
        <?php if (!empty($data['link_maps'])): ?>
          <iframe src="<?= htmlspecialchars($data['link_maps']); ?>" allowfullscreen loading="lazy"></iframe>
        <?php else: ?>
          <div class="no-map">Belum ada peta untuk ditampilkan.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="status-cuaca">
      <div class="zona-status-card">
        <h3>Status Zona</h3>
        <ul>
          <li><span class="dot dot-green"></span>Zona Aman</li>
          <li><span class="dot dot-yellow"></span>Zona Waspada</li>
          <li><span class="dot dot-red"></span>Zona Bahaya</li>
        </ul>
      </div>

      <div class="zona-cuaca-card">
        <h3>Kondisi Cuaca & Laut</h3>
        <ul>
          <li class="cuaca"><i class="fas fa-sun"></i> Cuaca: -</li>
          <li class="suhu"><i class="fas fa-temperature-high"></i> Suhu: -</li>
          <li class="angin"><i class="fas fa-wind"></i> Angin: -</li>
          <li class="ombak"><i class="fas fa-water"></i> Ombak: -</li>
        </ul>
      </div>
    </section>

    <div class="zona-tambah">
      <button class="btn-tambah" onclick="window.location.href='tambah_peta.php'">Tambah Peta Interaktif</button>
    </div>
  </main>
</main>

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
<script src="script.js"></script>
</body>
</html>
