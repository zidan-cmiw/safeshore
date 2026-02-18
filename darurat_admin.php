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
      <img src="assets/images/header/pantai_header4.jpg" alt="Pantai Tropis" class="hero-image">
      <div class="hero-text">
        <h1>Waspada, Cepat, dan <span>Siap Bertindak</span></h1>
        <p>Ketahui langkah darurat dan hubungi petugas penyelamat dalam satu klik.</p>
      </div>
    </section>
<main class="darurat-container">

  <!-- Bagian Hero Informasi Darurat -->
  <section class="darurat-hero">
    <div class="darurat-hero-content">
      <h2>Informasi Darurat</h2>
      <p>
        Pantai yang aman adalah tanggung jawab kita bersama. Jika Anda melihat kecelakaan, orang hilang, kebakaran, 
        atau kejadian darurat lainnya, jangan ragu untuk bertindak. Langsung tekan tombol 
        <strong>"Lapor Sekarang"</strong> untuk terhubung dengan nomor-nomor penting seperti 
        <strong>Tim SAR</strong>, <strong>Kepolisian</strong>, <strong>Pemadam Kebakaran</strong>, 
        serta <strong>Rumah Sakit</strong> terdekat. Bantuan Anda bisa menyelamatkan seseorang.
      </p>
      <a href="lapor_admin.php" class="btn-lapor">Lapor Sekarang</a>
    </div>
  </section>

  <!-- Slider Lifeguard -->
  <section class="lifeguard-section">
  <h3 class="lifeguard-title">
    Belajarlah untuk Bertahan, Bersiaplah untuk Informasi Darurat Anda<br>
    <span>Butuh Bantuan? Hubungi Lifeguard Sekarang!!</span>
  </h3>

  <div class="lifeguard-carousel">
    <button class="slider-btn prev">&#10094;</button>

    <div class="carousel-track">
      <div class="lifeguard-card active">
        <img src="assets/images/lifeguard1.jpg" alt="Ahmad Rizki">
        <h4>Ahmad Rizki</h4>
        <p class="lifeguard-desc">
          "Sebagai lifeguard berpengalaman dengan dedikasi tinggi di garis depan keselamatan pantai selama lebih dari 5 tahun..."
        </p>
        <p class="lifeguard-spec">Beach Lifeguard (ASSI) | First Aid & CPR (PMI) | AED Specialist</p>
        <p class="lifeguard-phone">(021) 8555-1234</p>
      </div>

      <div class="lifeguard-card">
        <img src="assets/images/lifeguard2.jpg" alt="Bima Satria">
        <h4>Bima Satria</h4>
        <p class="lifeguard-desc">
          "Sebagai petugas pantai bersertifikat, saya siap memastikan keselamatan wisatawan dengan kecepatan dan kesiapsiagaan."
        </p>
        <p class="lifeguard-spec">Certified Ocean Rescuer | CPR Specialist</p>
        <p class="lifeguard-phone">(021) 9002-8891</p>
      </div>

      <div class="lifeguard-card">
        <img src="assets/images/lifeguard3.jpg" alt="Bayu Pratama">
        <h4>Bayu Pratama</h4>
        <p class="lifeguard-desc">
          "Selama 6 tahun bertugas di pantai berarus kuat, saya berkomitmen untuk menjaga keselamatan pengunjung."
        </p>
        <p class="lifeguard-spec">Rescue Diver (SSI) | CPR-Certified</p>
        <p class="lifeguard-phone">(021) 8675-4411</p>
      </div>

      <div class="lifeguard-card">
        <img src="assets/images/lifeguard4.jpg" alt="Fajar Aditya">
        <h4>Fajar Aditya</h4>
        <p class="lifeguard-desc">
          "Dengan pengalaman penyelamatan laut bertahun-tahun, saya memastikan setiap pantai memiliki zona aman."
        </p>
        <p class="lifeguard-spec">Senior Lifeguard | Safety Trainer</p>
        <p class="lifeguard-phone">(021) 8855-6677</p>
      </div>

      <div class="lifeguard-card">
        <img src="assets/images/lifeguard5.jpg" alt="Wijaya">
        <h4>Wijaya</h4>
        <p class="lifeguard-desc">
          "Pantai adalah rumah kedua saya. Saya percaya edukasi keselamatan bisa menyelamatkan banyak jiwa."
        </p>
        <p class="lifeguard-spec">Coastal Rescue Team | Emergency Response</p>
        <p class="lifeguard-phone">(021) 8123-5522</p>
      </div>
    </div>

    <button class="slider-btn next">&#10095;</button>
  </div>
</section>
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

