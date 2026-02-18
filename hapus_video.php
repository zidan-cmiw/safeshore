<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = "DELETE FROM video_edukasi WHERE id = $id";
    if ($conn->query($query)) {
        echo "Video berhasil dihapus!";
    } else {
        echo "Gagal menghapus video: " . $conn->error;
    }
} else {
    echo "ID video tidak ditemukan!";
}
?>
