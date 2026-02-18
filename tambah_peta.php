<?php
include "koneksi.php";

// kalau ditekan tombol unggah, baru simpan ke database
if (isset($_POST['unggah'])) {
  $nama = $_POST['namaPantai'];
  $alamat = $_POST['alamatPantai'];
  $link = $_POST['linkMap'];

  // konversi otomatis link short maps ke embed
  if (strpos($link, 'maps.app.goo.gl') !== false) {
    $link = "https://www.google.com/maps?q=" . urlencode($nama . ' ' . $alamat) . "&output=embed";
  }

  mysqli_query($conn, "INSERT INTO pantai (nama_pantai, alamat, link_maps) VALUES ('$nama','$alamat','$link')");
  echo "<script>alert('✅ Peta berhasil diunggah!'); window.location='zona-aman_admin.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Peta Interaktif</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="input-peta-section">
    <div class="input-peta">
      <section class="form-peta">
        <h3>Formulir Input Data Kondisi</h3>
        <form method="POST" id="formPeta" class="form-box" onsubmit="return false;">
          <label>Nama Pantai</label>
          <input type="text" id="namaPantai" name="namaPantai" placeholder="Contoh: Pantai Sedahan" required>

          <label>Alamat</label>
          <input type="text" id="alamatPantai" name="alamatPantai" placeholder="Masukkan alamat lengkap pantai" required>

          <label>Link Google Maps</label>
          <input type="text" id="linkMap" name="linkMap" placeholder="Tempelkan link Google Maps di sini" required>

          <button type="button" id="simpanBtn">Simpan</button>
        </form>
      </section>

      <!-- Preview -->
      <section class="preview-peta">
        <h3>Preview Peta</h3>
        <div id="previewContent" class="preview-box">
          <p class="placeholder">Belum ada data peta yang dimasukkan.</p>
        </div>
      </section>
    </div>

    <!-- Tombol bawah -->
    <div class="button-container">
      <form method="POST" id="uploadForm">
        <input type="hidden" name="namaPantai" id="hiddenNama">
        <input type="hidden" name="alamatPantai" id="hiddenAlamat">
        <input type="hidden" name="linkMap" id="hiddenLink">
        <button class="btn-unggah" type="submit" name="unggah" id="unggahBtn" disabled>Unggah</button>
        <button class="btn-batal" type="button" onclick="window.location.href='zona-aman_admin.php'">Batal</button>
      </form>
    </div>
  </main>

  <script>
    document.getElementById('simpanBtn').addEventListener('click', function() {
      const nama = document.getElementById('namaPantai').value;
      const alamat = document.getElementById('alamatPantai').value;
      const link = document.getElementById('linkMap').value;
      const preview = document.getElementById('previewContent');
      const unggahBtn = document.getElementById('unggahBtn');

      if (!nama || !alamat || !link) {
        alert('Isi semua data dulu!');
        return;
      }

      // Konversi otomatis link short ke embed
      let embedLink = link;
      if (link.includes('maps.app.goo.gl')) {
        embedLink = `https://www.google.com/maps?q=${encodeURIComponent(nama + ' ' + alamat)}&output=embed`;
      }

      preview.innerHTML = `
        <h4>${nama}</h4>
        <p>${alamat}</p>
        <iframe src="${embedLink}" allowfullscreen loading="lazy"></iframe>
      `;

      // Simpan ke input hidden
      document.getElementById('hiddenNama').value = nama;
      document.getElementById('hiddenAlamat').value = alamat;
      document.getElementById('hiddenLink').value = embedLink;

      unggahBtn.disabled = false; // aktifkan tombol unggah
    });
  </script>
</body>
</html>
