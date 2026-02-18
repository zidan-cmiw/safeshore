<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';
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
<header class="navbar">
  <div class="logo" id="adminLogo">
    <img src="assets/images/logo/safeshore_logo.png" alt="Logo SafeShore">
  </div>
  <nav>
    <ul>
      <li class="nav-item active"><a href="index.php">Beranda</a></li>
      <li class="nav-item"><a href="edukasi.php">Edukasi</a></li>
      <li class="nav-item"><a href="zona-aman.php">Zona Aman</a></li>
      <li class="nav-item"><a href="darurat.php">Informasi Darurat</a></li>
      <li class="nav-item"><a href="tentang.php">Tentang Kami</a></li>
    </ul>
    <span class="nav-indicator"></span>
  </nav>
</header>

  <main id="content">
    <section class="hero">
      <img src="assets/images/header/pantai_header.jpg" alt="Pantai Tropis" class="hero-image">
      <div class="hero-text">
        <h1>Selamat Datang di <span>SafeShore</span></h1>
        <p>Pantai lebih aman, liburan lebih nyaman.</p>
      </div>
    </section>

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
            <img src="assets/images/fakta/kecelakaan.jpg" alt="Kecelakaan di Pantai">
            <h3>Kecelakaan di Pantai</h3>
            <p>80% kecelakaan di pantai terjadi karena kurangnya pengetahuan wisatawan tentang arus laut.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/lifeguard_tower.jpg" alt="Lifeguard Tower">
            <h3>Lifeguard Tower</h3>
            <p>Selalu lihat posisi menara penjaga pantai (lifeguard tower) agar mudah minta bantuan saat darurat.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/alas_kaki.jpg" alt="Alas Kaki">
            <h3>Alas Kaki</h3>
            <p>Gunakan alas kaki di pasir panas atau berbatu untuk menghindari luka bakar dan goresan.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/ubur-ubur.jpg" alt="Ubur-ubur">
            <h3>Ubur-ubur</h3>
            <p>Ubur-ubur dapat menyebabkan iritasi serius; jika tersengat, bilas dengan air laut, bukan air tawar.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/batu_besar.jpg" alt="Batu Besar">
            <h3>Batu Besar</h3>
            <p>Hindari berenang di dekat karang tajam dan batu besar, karena arus bisa menghantamkan tubuh ke sana.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/pakaian_renang.jpg" alt="Pakaian Renang">
            <h3>Pakaian Renang</h3>
            <p>Gunakan pakaian renang tertutup untuk melindungi kulit dari sengatan matahari dan ubur-ubur.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/cuaca_tropis.jpg" alt="Cuaca Tropis">
            <h3>Cuaca Tropis</h3>
            <p>Cuaca tropis bisa berubah dalam hitungan menit, jadi selalu perhatikan langit sebelum berenang.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/tabir_sun.jpg" alt="Tabir Surya">
            <h3>Tabir Surya</h3>
            <p>Selalu gunakan tabir surya tahan air dan oles ulang tiap 2 jam.</p>
          </div>
          <div class="card">
            <img src="assets/images/fakta/pelampung_anak.jpg" alt="Pelampung Anak">
            <h3>Pelampung Anak</h3>
            <p>Jika membawa anak, selalu pasangkan pelampung meski air tampak tenang.</p>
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

<section class="edukasi-section">
  <h2><a href="edukasi.php" style="text-decoration:none;color:inherit;">Edukasi</a></h2>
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
        <!-- 🔗 card jadi bisa diklik -->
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




     <!-- 🎬 VIDEO EDUKASI -->
    <section class="carousel-section">
      <h2>Video Edukasi</h2>
      <div class="carousel-container">
        <button class="prev-btn">&#10094;</button>
        <div class="carousel video-carousel">
          <?php
          // ambil data video dari database
          $query = "SELECT * FROM video_edukasi ORDER BY tanggal_upload DESC";
          $result = $conn->query($query);

          if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
          ?>
              <div class="card video-card" 
                  data-video="<?= htmlspecialchars($row['video_url']); ?>" 
                  data-title="<?= htmlspecialchars($row['judul']); ?>"
                  data-desc="<?= htmlspecialchars($row['deskripsi']); ?>">
                <img src="<?= htmlspecialchars($row['thumbnail']); ?>" 
                    alt="<?= htmlspecialchars($row['judul']); ?>" 
                    onerror="this.src='assets/images/default-thumb.jpg';">
                <h3><?= htmlspecialchars($row['judul']); ?></h3>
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

  <script src="config.js"></script>
  <script src="script.js"></script>
</body>
</html>
