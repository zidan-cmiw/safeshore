<?php
session_start();
include 'koneksi.php';

// Proteksi login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header("Location: login_admin.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul = trim($_POST['judul']);
  $deskripsi = trim($_POST['deskripsi']);
  $gambar = '';

  // Upload gambar utama edukasi
  if (!empty($_FILES['gambar']['name'])) {
    $targetDir = "uploads/edukasi/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath);
    $gambar = $targetFilePath;
  }

  // Simpan ke tabel edukasi
  $stmt = $conn->prepare("INSERT INTO edukasi (judul, gambar, deskripsi, tanggal_upload) VALUES (?, ?, ?, NOW())");
  $stmt->bind_param("sss", $judul, $gambar, $deskripsi);

  if ($stmt->execute()) {
    $edukasi_id = $conn->insert_id;

    // Simpan langkah-langkah cara penggunaan
    if (!empty($_POST['judul_langkah'])) {
      foreach ($_POST['judul_langkah'] as $i => $judul_langkah) {
        $langkah_ke = $i + 1;
        $judul_langkah = trim($judul_langkah);
        $gambar_langkah = '';

        // Upload gambar langkah (opsional)
        if (!empty($_FILES['gambar_langkah']['name'][$i])) {
          $targetDir = "uploads/cara_penggunaan/";
          if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

          $fileName = time() . "_" . basename($_FILES["gambar_langkah"]["name"][$i]);
          $targetFilePath = $targetDir . $fileName;
          move_uploaded_file($_FILES["gambar_langkah"]["tmp_name"][$i], $targetFilePath);
          $gambar_langkah = $targetFilePath;
        }

        $stmt2 = $conn->prepare("INSERT INTO cara_penggunaan (edukasi_id, langkah_ke, judul_langkah, gambar) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiss", $edukasi_id, $langkah_ke, $judul_langkah, $gambar_langkah);
        $stmt2->execute();
      }
    }

    echo "<script>alert('Konten edukasi berhasil ditambahkan!'); window.location.href='index_admin.php';</script>";
  } else {
    echo "<script>alert('Gagal menambahkan data: " . $stmt->error . "');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Edukasi - SafeShore Admin</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Kanit', sans-serif;
      background: linear-gradient(to bottom, #e3f2ff, #c8e1ff);
      margin: 0;
      padding: 0;
    }

    main {
      max-width: 750px;
      margin: 50px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      padding: 40px 50px;
    }

    h2 {
      color: #083b99;
      margin-bottom: 25px;
      font-size: 1.6rem;
    }

    .form-card {
      margin-bottom: 25px;
    }

    label {
      color: #083b99;
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
    }

    input[type="text"], textarea, input[type="file"] {
      width: 100%;
      padding: 10px 15px;
      border: none;
      border-radius: 10px;
      background: #f4f6f9;
      font-size: 1rem;
      outline: none;
    }

    .btns {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 20px;
    }

    .btn-submit {
      background: #2049c3;
      color: white;
      font-weight: 600;
      padding: 10px 30px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-cancel {
      background: #d62828;
      color: white;
      font-weight: 600;
      padding: 10px 30px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-submit:hover { background: #1538a0; transform: scale(1.03); }
    .btn-cancel:hover { background: #a11111; transform: scale(1.03); }

    /* Langkah penggunaan */
    .langkah-container {
      margin-top: 25px;
      border-top: 2px solid #d6e4ff;
      padding-top: 20px;
    }

    .langkah-item {
      border: 1px solid #c8d7ff;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
      background: #f9fbff;
    }

    .btn-tambah {
      background: #007bff;
      color: white;
      border: none;
      padding: 8px 18px;
      border-radius: 10px;
      cursor: pointer;
      margin-top: 10px;
      font-weight: 600;
    }

    .btn-tambah:hover { background: #0056cc; }
  </style>
</head>
<body>
  <main>
    <h2>Upload Konten Edukasi</h2>

    <form action="" method="POST" enctype="multipart/form-data">
      <div class="form-card">
        <label for="gambar">📷 Upload Gambar Utama</label>
        <input type="file" name="gambar" id="gambar" accept="image/*" required>
      </div>

      <div class="form-card">
        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" placeholder="Tulis judul disini..." required>
      </div>

      <div class="form-card">
        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="5" placeholder="Tulis deskripsi disini..." required></textarea>
      </div>

      <div class="langkah-container">
        <h3 style="color:#083b99;">Langkah-langkah Penggunaan</h3>
        <div id="langkah-wrapper">
          <div class="langkah-item">
            <label>Judul Langkah 1</label>
            <input type="text" name="judul_langkah[]" placeholder="Tulis langkah...">
            <label>📸 Gambar Langkah (opsional)</label>
            <input type="file" name="gambar_langkah[]" accept="image/*">
          </div>
        </div>

        <button type="button" class="btn-tambah" onclick="tambahLangkah()">+ Tambah Langkah</button>
      </div>

      <div class="btns">
        <button type="submit" class="btn-submit">Unggah</button>
        <button type="button" class="btn-cancel" onclick="window.location.href='index_admin.php'">Batal</button>
      </div>
    </form>
  </main>

  <script>
    let langkahCount = 1;
    function tambahLangkah() {
      langkahCount++;
      const wrapper = document.getElementById('langkah-wrapper');
      const newStep = document.createElement('div');
      newStep.classList.add('langkah-item');
      newStep.innerHTML = `
        <label>Judul Langkah ${langkahCount}</label>
        <input type="text" name="judul_langkah[]" placeholder="Tulis langkah...">
        <label>📸 Gambar Langkah (opsional)</label>
        <input type="file" name="gambar_langkah[]" accept="image/*">
      `;
      wrapper.appendChild(newStep);
    }
  </script>
</body>
</html>
