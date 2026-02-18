<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zona Aman - SafeShore</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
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
    <img src="assets/images/header/pantai_header5.jpg" alt="Pantai Tropis" class="hero-image">
    <div class="hero-text">
      <h1>Bersama Menjaga Keselamatan Laut <span>Indonesia</span></h1>
      <p>SafeShore hadir untuk membangun kesadaran dan budaya wisata pantai yang aman.</p>
    </div>
  </section>

  <section class="tentang-section">

  <div class="tentang-intro">
    <h1>TENTANG KAMI</h1>
    <p>
      Keselamatan dan kesehatan adalah kunci dari setiap perjalanan yang menyenangkan.
      Kami hadir untuk membantu wisatawan memahami pentingnya kesadaran diri saat beraktivitas di pantai
      melalui informasi, tips, dan edukasi yang bermanfaat.
    </p>
  </div>

  <!-- Deretan gambar atas -->
  <div class="tentang-gallery">
    <img src="assets/images/tentang/tentang1.jpg" alt="Tim Diskusi" class="anim-img">
    <img src="assets/images/tentang/tentang2.jpg" alt="Meeting Kantor" class="anim-img">
    <img src="assets/images/tentang/tentang3.jpg" alt="Rapat Tim" class="anim-img">
    <img src="assets/images/tentang/tentang4.jpg" alt="Mengetik di Laptop" class="anim-img">
  </div>

  <!-- Menjaga Keselamatan -->
  <div class="tentang-konten">
    <h2>Menjaga Keselamatan, Menyebarkan Kesadaran</h2>
    <p>
      Kami hadir sebagai wadah edukasi bagi wisatawan yang ingin menikmati keindahan pantai dengan aman, sehat,
      dan penuh kesadaran. Melalui website ini, kamu dapat menemukan berbagai panduan keselamatan, informasi kondisi pantai,
      hingga tips pertolongan pertama yang mudah diakses.
    </p>
  </div>

  <!-- VISI & MISI -->
  <div class="tentang-visi-misi">
    <div class="tentang-visi">
      <img src="assets/images/tentang/tentang5.jpg" alt="Diskusi Tim" class="anim-img">
      <h3>VISI</h3>
      <p>
        Menumbuhkan budaya sadar keselamatan dan kesehatan di kawasan wisata pantai merupakan langkah penting
        untuk menciptakan pengalaman liburan yang aman, nyaman, dan bermakna bagi semua pengunjung.
      </p>
    </div>

    <div class="tentang-misi">
      <img src="assets/images/tentang/tentang6.jpg" alt="Perencanaan Tim" class="anim-img">
      <h3>MISI</h3>
      <p>
        Website ini hadir untuk memberikan edukasi yang mudah diakses dan membangun kesadaran wisatawan akan pentingnya
        tindakan preventif terhadap keselamatan bahari.
      </p>
    </div>
  </div>

  <!-- Pesan Kami -->
  <div class="tentang-pesan">
    <h2>PESAN KAMI</h2>
    <p class="highlight">
      “Pantai bukan hanya tempat untuk bersenang-senang, tapi juga ruang untuk belajar menjaga diri dan sesama.”
    </p>
    <p>
      Kami berbagi informasi agar wisata pantai tidak hanya menyenangkan tetapi juga aman dan berkelanjutan,
      demi menjadikan pengalaman bahari lebih bermakna dan penuh kesadaran.
    </p>

    <div class="tentang-pesan-gallery">
      <img src="assets/images/tentang/tentang7.jpg" alt="Gedung Kantor" class="anim-img">
      <img src="assets/images/tentang/tentang8.jpg" alt="Kerja di Laptop" class="anim-img">
    </div>
  </div>

</section>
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

