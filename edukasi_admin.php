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
  <title>Edukasi - SafeShore</title>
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
      <img src="assets/images/header/pantai_header2.jpg" alt="Pantai Tropis" class="hero-image">
      <div class="hero-text">
        <h1>Belajar Keselamatan Laut <span>Lebih Menyenangkan</span></h1>
        <p>Tingkatkan pengetahuanmu sebelum menjelajahi ombak dan pasir.</p>
      </div>
  </section>

  <!-- EDUKASI SECTION (ADMIN) -->
  <section class="edukasi-section">
    <div class="edukasi-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;">
      <h2 style="color:#0a3c8a;margin:0;">Konten Edukasi</h2>

      <div style="display:flex;align-items:center;gap:14px;">
        <!-- cari (opsional, tetap dipakai) -->
        <div class="search-box" style="position:relative;display:flex;align-items:center;">
          <input type="text" id="searchInput" placeholder="Cari konten edukasi..."
                 style="padding:10px 40px 10px 15px;border:2px solid #d0dcf2;border-radius:10px;width:260px;outline:none;transition:0.3s ease;">
          <span class="search-icon" style="position:absolute;right:12px;font-size:1.1rem;color:#0a3c8a;">🔍</span>
        </div>

        <!-- tombol tambah & hapus (baru) -->
        <button type="button" id="deleteModeBtn" class="icon-trash" title="Mode Hapus">🗑️</button>
      </div>
    </div>

    <!-- Teks hasil pencarian -->
    <p id="result-info"></p>

    <div class="edukasi-grid" id="edukasiGrid">
      <?php
      include 'koneksi.php';
      $query  = "SELECT * FROM edukasi ORDER BY tanggal_upload DESC";
      $result = $conn->query($query);

      $minSlots = 12; $filled = 0;

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
          $filled++;
      ?>
        <!-- Set data-id untuk dipakai saat hapus -->
        <a href="detail-edukasi_admin.php?id=<?= $row['id']; ?>" class="edu-card-link" data-id="<?= $row['id']; ?>" style="text-decoration:none; position:relative;">
          <!-- lingkar selector (disembunyikan, muncul saat mode hapus) -->
          <span class="check-circle" aria-hidden="true"></span>

          <div class="edu-card"
               data-title="<?= strtolower(htmlspecialchars($row['judul'])); ?>"
               data-desc="<?= strtolower(htmlspecialchars($row['deskripsi'])); ?>">
            <img src="<?= htmlspecialchars($row['gambar']); ?>"
                 alt="<?= htmlspecialchars($row['judul']); ?>">
            <div class="edu-overlay"><?= htmlspecialchars($row['judul']); ?></div>
          </div>
        </a>
      <?php endwhile; endif;

      $totalSlots = max($filled, $minSlots);
      for ($i = $filled + 1; $i <= $totalSlots; $i++): ?>
        <div class="edu-card placeholder-card">
          <div class="placeholder">Slot Edukasi #<?= $i ?></div>
        </div>
      <?php endfor; ?>
    </div>

    <!-- 🔹 Tambah di sini -->
    <button class="btn-add" onclick="window.location.href='tambah_edukasi.php'">
      Tambah Konten Edukasi
    </button>

    <!-- 🔹 Baru sesudahnya action buttons -->
    <div class="action-buttons" id="deleteActions" style="display:none; margin-top:24px;">
      <button class="btn btn-blue" id="confirmDeleteBtn">Hapus</button>
      <button class="btn btn-red" id="cancelDeleteBtn">Batal</button>
    </div>
  </section>
</main>

<!-- Popup Konfirmasi Hapus Edukasi -->
<div class="popup-overlay" id="popup-edukasi">
  <div class="popup-box">
    <h3>Yakin ingin menghapus konten edukasi ini?</h3>
    <div class="popup-btns">
      <button class="btn btn-blue" id="btn-ya-edukasi">Ya</button>
      <button class="btn btn-red" id="btn-tidak-edukasi">Tidak</button>
    </div>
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

  <!-- SCRIPT -->
  <script src="script.js"></script>
  <script>
  const searchInput = document.getElementById('searchInput');
  const cards = document.querySelectorAll('.edu-card');
  const resultInfo = document.getElementById('result-info');
  const edukasiSection = document.querySelector('.edukasi-section');

  if (searchInput) {
    searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        const filter = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach(card => {
          const title = card.dataset.title || '';
          const desc = card.dataset.desc || '';

          if (card.classList.contains('placeholder-card')) {
            // Placeholder disembunyikan saat ada filter aktif
            card.style.display = filter ? 'none' : 'block';
          } else {
            // Filter kartu sesuai pencarian
            if (title.includes(filter) || desc.includes(filter)) {
              card.style.display = 'block';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          }
        });

        // Tampilkan hasil pencarian
        if (filter === '') {
          resultInfo.textContent = '';
          resultInfo.classList.remove('show');
        } else {
          resultInfo.textContent = visibleCount > 0
            ? `Menampilkan ${visibleCount} hasil untuk "${filter}"`
            : `Tidak ditemukan hasil untuk "${filter}"`;

          resultInfo.classList.add('show');

          // Scroll lembut ke atas section edukasi
          edukasiSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  }
  </script>

</body>
</html>
