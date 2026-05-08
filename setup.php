<?php
/**
 * SETUP.PHP — Jalankan sekali setelah install
 * Akses: http://localhost/kenangan/setup.php
 * Hapus file ini setelah selesai!
 */
require_once 'config.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? 'admin');
    $password = $_POST['password'] ?? '';
    $name     = sanitize($_POST['name'] ?? 'Administrator');

    if (strlen($password) < 6) {
        $message = '❌ Password minimal 6 karakter!';
    } else {
        $db   = getDB();
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Delete existing admin if any, then insert fresh
        $db->query("DELETE FROM admins WHERE username = '$username'");
        $stmt = $db->prepare("INSERT INTO admins (username, password, name) VALUES (?,?,?)");
        $stmt->bind_param('sss', $username, $hash, $name);

        if ($stmt->execute()) {
            $success = true;
            $message = "✅ Akun admin berhasil dibuat! Username: <b>$username</b>";
        } else {
            $message = '❌ Gagal membuat akun: ' . $db->error;
        }
    }
}

// Also check DB connection
$dbOk = false;
$dbMsg = '';
try {
    $db   = getDB();
    $dbOk = true;
    $dbMsg = '✅ Database terhubung';
    // Check if tables exist
    $r = $db->query("SHOW TABLES");
    $tables = [];
    while ($row = $r->fetch_row()) $tables[] = $row[0];
    $dbMsg .= ' · Tables: ' . implode(', ', $tables);
} catch (Exception $e) {
    $dbMsg = '❌ ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup — Kenangan Kita</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #0a0812; color: #f0e6ff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
    .card { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 2.5rem; max-width: 480px; width: 100%; }
    h1 { font-size: 1.8rem; margin-bottom: 0.5rem; }
    h1 span { background: linear-gradient(135deg, #ff6b9d, #c77dff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .subtitle { color: rgba(240,230,255,0.5); font-size: 0.85rem; margin-bottom: 2rem; }
    .status { padding: 0.75rem 1rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: 0.8rem; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); }
    .label { display: block; font-size: 0.75rem; color: rgba(240,230,255,0.5); margin-bottom: 0.4rem; letter-spacing: 0.05em; text-transform: uppercase; }
    input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 0.9rem 1.1rem; color: #f0e6ff; font-size: 0.95rem; margin-bottom: 1rem; font-family: inherit; }
    input:focus { outline: none; border-color: #ff6b9d; }
    button { width: 100%; padding: 1rem; background: linear-gradient(135deg, #ff6b9d, #c77dff); border: none; border-radius: 50px; color: white; font-size: 0.95rem; font-weight: 600; cursor: pointer; margin-top: 0.5rem; }
    .msg { padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: 0.9rem; }
    .msg.ok { background: rgba(74,222,128,0.1); border: 1px solid rgba(74,222,128,0.3); color: #4ade80; }
    .msg.err { background: rgba(255,107,157,0.1); border: 1px solid rgba(255,107,157,0.3); color: #ff6b9d; }
    .warning { margin-top: 1.5rem; padding: 1rem; background: rgba(249,168,37,0.1); border: 1px solid rgba(249,168,37,0.3); border-radius: 10px; font-size: 0.8rem; color: #f9a825; }
    a { color: #c77dff; }
    .sep { border: none; border-top: 1px solid rgba(255,255,255,0.08); margin: 1.5rem 0; }
  </style>
</head>
<body>
<div class="card">
  <h1>Setup <span>Kenangan Kita</span></h1>
  <p class="subtitle">Jalankan sekali untuk membuat akun admin</p>

  <!-- DB Status -->
  <div class="status"><?= $dbMsg ?></div>

  <?php if($message): ?>
  <div class="msg <?= $success ? 'ok' : 'err' ?>"><?= $message ?></div>
  <?php endif; ?>

  <?php if($success): ?>
  <p style="color:rgba(240,230,255,0.7);font-size:0.9rem;margin-bottom:1.5rem;">
    Sekarang kamu bisa login ke admin panel.
  </p>
  <a href="<?= BASE_URL ?>/admin/login.php">
    <button type="button">🔐 Pergi ke Admin Login</button>
  </a>
  <a href="<?= BASE_URL ?>/public/index.php">
    <button type="button" style="background:rgba(255,255,255,0.08);margin-top:0.5rem;">🌐 Lihat Website</button>
  </a>
  <div class="warning">
    ⚠️ <b>Hapus file setup.php</b> setelah selesai untuk keamanan!<br>
    Path: <code>kenangan/setup.php</code>
  </div>
  <?php else: ?>
  <form method="POST">
    <label class="label">Nama Admin</label>
    <input type="text" name="name" value="Administrator" placeholder="Nama admin">

    <label class="label">Username</label>
    <input type="text" name="username" value="admin" placeholder="Username login" required>

    <label class="label">Password (min. 6 karakter)</label>
    <input type="password" name="password" placeholder="Buat password..." required>

    <button type="submit">✅ Buat Akun Admin</button>
  </form>

  <hr class="sep">
  <p style="font-size:0.8rem;color:rgba(240,230,255,0.4);">
    Setelah setup, akses website di:<br>
    🌐 <a href="<?= BASE_URL ?>/public/index.php"><?= BASE_URL ?>/public/index.php</a><br>
    🔐 <a href="<?= BASE_URL ?>/admin/login.php"><?= BASE_URL ?>/admin/login.php</a>
  </p>
  <?php endif; ?>
</div>
</body>
</html>
