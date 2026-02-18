<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zona Aman - SafeShore</title>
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
      <li class="nav-item"><a href="edukasi_admin.php">Edukasi</a></li>
      <li class="nav-item"><a href="zona-aman_admin.php">Zona Aman</a></li>
      <li class="nav-item active"><a href="darurat_admin.php">Informasi Darurat</a></li>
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
      <img src="assets/images/header/pantai_header4.jpg" alt="Pantai Tropis" class="hero-image">
      <div class="hero-text">
        <h1>Waspada, Cepat, dan <span>Siap Bertindak</span></h1>
        <p>Ketahui langkah darurat dan hubungi petugas penyelamat dalam satu klik.</p>
      </div>
    </section>
<main class="lapor-section">
  <section class="lapor-container">
    <h2 class="lapor-title">LAPORKAN KEJADIAN DARURAT ANDA</h2>
    <p class="lapor-subtitle">Hubungi kontak di bawah ini</p>

    <div class="lapor-content">
      <!-- Kolom kiri: Kontak Darurat -->
      <div class="kontak-darurat">
        <h3>Kontak Darurat</h3>

        <div class="kontak-item">
          <img src="assets/images/logo/sar.png" alt="Tim SAR">
          <span>Tim SAR (BASARNAS)</span>
          <span class="dots">:</span>
          <span class="nomor">115</span>
        </div>

        <div class="kontak-item">
          <img src="assets/images/logo/polisi.png" alt="Polisi">
          <span>Kepolisian</span>
          <span class="dots">:</span>
          <span class="nomor">110</span>
        </div>

        <div class="kontak-item">
          <img src="assets/images/logo/damkar.png" alt="Pemadam">
          <span>Pemadam Kebakaran</span>
          <span class="dots">:</span>
          <span class="nomor">113</span>
        </div>
      </div>

      <!-- Kolom kanan: Rumah Sakit -->
      <div class="rumah-sakit">
        <h3>Rumah Sakit</h3>

        <select id="kabupatenSelect">
          <option value="gunungkidul">Kabupaten Gunungkidul</option>
          <option value="sleman">Kabupaten Sleman</option>
          <option value="bantul">Kabupaten Bantul</option>
          <option value="kulonprogo">Kabupaten Kulon Progo</option>
          <option value="yogyakarta">Kota Yogyakarta</option>
        </select>

        <div id="rsList" class="rs-list">
          <!-- Data Rumah Sakit diisi dinamis lewat JS -->
        </div>
      </div>
    </div>
  </section>
  <a href="darurat.php" class="btn-back">← Kembali ke Informasi Darurat</a>
</main>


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
  <script src="script.js"></script>
</body>
</html>

