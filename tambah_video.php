<?php
include 'koneksi.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $thumbnail = '';
    $video_url = '';

    // --- Upload thumbnail ---
    if (!empty($_FILES['thumbnail']['name'])) {
        $targetDir = "uploads/thumbnails/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = uniqid() . "_" . basename($_FILES["thumbnail"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $targetFilePath)) {
            $thumbnail = $targetFilePath;
        }
    }

    // --- Upload video ---
    if (!empty($_FILES['video']['name'])) {
        $videoDir = "uploads/videos/";
        if (!is_dir($videoDir)) mkdir($videoDir, 0777, true);

        $videoName = uniqid() . "_" . basename($_FILES["video"]["name"]);
        $videoFilePath = $videoDir . $videoName;

        if (move_uploaded_file($_FILES["video"]["tmp_name"], $videoFilePath)) {
            $video_url = $videoFilePath;
        }
    }

    // --- Simpan ke database ---
    if (!empty($judul) && !empty($deskripsi) && !empty($thumbnail) && !empty($video_url)) {
        $stmt = $conn->prepare("INSERT INTO video_edukasi (judul, deskripsi, thumbnail, video_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $deskripsi, $thumbnail, $video_url);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Video berhasil diunggah!'); window.location.href='index_admin.php';</script>";
        } else {
            echo "<script>alert('❌ Gagal menyimpan ke database: " . addslashes($stmt->error) . "');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Pastikan semua field dan file diisi!');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Video Edukasi - SafeShore Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- FORM UPLOAD VIDEO -->
  <main class="upload-section">
    <h2>Upload Video Edukasi</h2>

    <form action="" method="POST" enctype="multipart/form-data" class="upload-form">

      <div class="form-card">
        <label for="thumbnail" class="form-label">📷 Upload Thumbnail</label>
        <input type="file" name="thumbnail" id="thumbnail" accept="image/*" required>
      </div>

      <div class="form-card">
        <label for="video" class="form-label">🎬 Upload Video</label>
        <input type="file" name="video" id="video" accept="video/*">
      </div>

      <div class="form-card">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" placeholder="Tulis judul disini..." required class="input-text">
      </div>

      <div class="form-card">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="5" placeholder="Tulis deskripsi disini..." required></textarea>
      </div>

      <div class="form-btns">
        <button type="submit" class="btn-unggah">Unggah</button>
        <button type="button" class="btn-batal" onclick="window.location.href='index_admin.php'">Batal</button>
      </div>
    </form>
  </main>

</body>
</html>
