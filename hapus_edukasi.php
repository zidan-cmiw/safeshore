<?php
include 'koneksi.php';
if (isset($_GET['ids'])) {
  $ids = explode(',', $_GET['ids']);
  foreach ($ids as $id) {
    $id = intval($id);
    $conn->query("DELETE FROM edukasi WHERE id = $id");
  }
}
header("Location: edukasi_admin.php");
exit;
?>
