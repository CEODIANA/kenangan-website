<?php
require_once '../config.php';

if (isAdminLoggedIn()) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Harap isi semua kolom!';
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Kenangan Kita</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="live-bg">
  <div class="stars"></div>
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>

<div class="login-page">
  <div class="login-card">
    <span class="login-logo">Kenangan Kita</span>
    <p class="login-subtitle">Admin Panel</p>

    <?php if($error): ?>
    <div style="background:rgba(255,107,157,0.1);border:1px solid rgba(255,107,157,0.3);border-radius:var(--radius-sm);padding:1rem;margin-bottom:1.5rem;color:var(--accent-1);font-size:0.85rem;">
      ⚠️ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group" style="text-align:left;">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-input" placeholder="Masukkan username..." required
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group" style="text-align:left;">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" placeholder="Masukkan password..." required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:0.5rem;">
        🔐 Masuk ke Dashboard
      </button>
    </form>

    <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--glass-border);">
      <a href="<?= BASE_URL ?>/public/index.php" style="color:var(--text-muted);font-size:0.8rem;text-decoration:none;">
        ← Kembali ke Website
      </a>
    </div>

    <div style="margin-top:1rem;padding:0.75rem;background:rgba(255,255,255,0.03);border-radius:var(--radius-sm);font-size:0.75rem;color:var(--text-muted);">
      Default: admin / admin123
    </div>
  </div>
</div>

<script>document.body.style.cursor = 'auto';</script>
</body>
</html>
