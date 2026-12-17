<?php
require_once __DIR__ . '/auth.php';

if (!empty($_SESSION['admin_user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi login tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM `admin_users` WHERE `username` = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_user'] = [
                'id'           => $user['id'],
                'username'     => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'         => $user['role'],
            ];
            header('Location: index.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin | Pondok Pesantren Darussalam Tasikmalaya</title>
  <link rel="icon" type="image/svg+xml" href="../assets/images/logo.svg">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-head">
      <img src="../assets/images/logo.svg" alt="Logo Darussalam">
      <h1>Portal Administrator</h1>
      <p>Pondok Pesantren Darussalam Rajapolah Tasikmalaya</p>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control" required autofocus value="admin" placeholder="admin">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" required value="darussalam123" placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;margin-top:6px;">
        Masuk ke Dashboard
      </button>
    </form>

    <div style="text-align:center;margin-top:18px;font-size:.84rem;color:#5a6e67;">
      <a href="../index.php" style="color:#0b4f3a;font-weight:600;">&larr; Kembali ke Website Utama</a>
    </div>
  </div>
</body>
</html>
