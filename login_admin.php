<?php
session_start();
include 'koneksi.php'; // pastikan file koneksi.php sudah ada

// Kalau admin sudah login, langsung ke halaman admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
  header("Location: index_admin.php");
  exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  // Contoh validasi sederhana — sesuaikan dengan database kamu
  $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();


    if (password_verify($password, $row['password']) || md5($password) === $row['password']) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $row['username'];
        header("Location: index_admin.php");
        exit;
    } else {
        $error = "Kata sandi salah.";
    }

  } else {
    $error = "Nama pengguna tidak ditemukan.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - SafeShore</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom, #e3f2ff, #bcdcff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
    }

    .login-box {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      padding: 40px 50px;
      width: 380px;
      text-align: center;
    }

    .login-box h2 {
      color: #083b99;
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .form-group {
      text-align: left;
      margin-bottom: 20px;
    }

    .form-group label {
      color: #083b99;
      font-weight: 600;
      font-size: 0.95rem;
      display: block;
      margin-bottom: 5px;
    }

    .form-group input {
      width: 100%;
      padding: 10px 15px;
      border: none;
      background: #f2f2f2;
      border-radius: 10px;
      font-size: 1rem;
      outline: none;
    }

    .btn-login {
      background: #2049c3;
      color: white;
      border: none;
      width: 100%;
      padding: 12px;
      font-weight: 600;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .btn-login:hover {
      background: #153aa8;
      transform: scale(1.03);
    }

    .error-msg {
      color: #d62828;
      font-size: 0.9rem;
      margin-bottom: 15px;
      font-weight: 500;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>Masuk</h2>
    <?php if (!empty($error)): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <div class="form-group">
        <label for="username">Nama Pengguna</label>
        <input type="text" name="username" id="username" placeholder="Nama Pengguna" required>
      </div>

      <div class="form-group">
        <label for="password">Kata Sandi</label>
        <input type="password" name="password" id="password" placeholder="Kata Sandi" required>
      </div>

      <button type="submit" class="btn-login">Masuk</button>
    </form>
  </div>

</body>
</html>
