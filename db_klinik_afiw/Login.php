<?php
require 'config.php';
if (isset($_SESSION['id_user'])) { header("Location: index.php"); exit; }

$klinik = getIdentitasKlinik($conn);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        foreach (['id_user', 'username', 'nama_lengkap', 'role'] as $k) $_SESSION[$k] = $user[$k];
        header("Location: index.php");
        exit;
    }
    $error = "Username atau kata sandi salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - <?= htmlspecialchars($klinik['nama_klinik']) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<div class="container my-auto">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <h4 class="fw-bold text-primary text-center mb-1"><?= htmlspecialchars($klinik['nama_klinik']) ?></h4>
        <p class="text-muted text-center small">Sistem Informasi Pembayaran &amp; Kwitansi</p>
        <?php if ($error): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control mb-3" required autofocus>
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control mb-3" required>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Masuk</button>
        </form>
        <div class="mt-3 pt-3 border-top text-center small text-muted">
          Default login: <code>admin</code> / <code>admin123</code>
        </div>
      </div></div>
    </div>
  </div>
</div>
<footer class="text-center text-muted small py-3">&copy; <?= date('Y') ?> <?= htmlspecialchars($klinik['nama_klinik']) ?></footer>
</body>
</html>