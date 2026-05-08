<?php
// manage_reunion.php
require_once '../config.php';
requireAdmin();
$db = getDB();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $reunion_date = sanitize($_POST['reunion_date'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    $existing = $db->query("SELECT id FROM reunion LIMIT 1")->fetch_assoc();
    if ($existing) {
        $stmt = $db->prepare("UPDATE reunion SET title=?,reunion_date=?,location=?,description=? WHERE id=?");
        $stmt->bind_param('ssssi', $title, $reunion_date, $location, $description, $existing['id']);
    } else {
        $stmt = $db->prepare("INSERT INTO reunion (title, reunion_date, location, description) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $title, $reunion_date, $location, $description);
    }
    $stmt->execute();
    $success = '✅ Pengaturan reuni disimpan!';
}

$reunion = $db->query("SELECT * FROM reunion LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <title>Pengaturan Reuni — Admin</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="live-bg"><div class="stars"></div></div>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="sidebar-logo">Kenangan Kita</div>
    <ul class="sidebar-nav">
      <li><a href="dashboard.php">🏠 Dashboard</a></li>
      <li><a href="upload.php">📸 Upload Foto</a></li>
      <li><a href="upload_video.php">🎬 Upload Video</a></li>
      <li><a href="manage_photos.php">🖼️ Kelola Foto</a></li>
      <li><a href="manage_videos.php">📹 Kelola Video</a></li>
      <li><a href="manage_quotes.php">💬 Kelola Quotes</a></li>
      <li><a href="manage_timeline.php">📅 Kelola Timeline</a></li>
      <li><a href="manage_guestbook.php">✉️ Guest Book</a></li>
      <li><a href="manage_secrets.php">🔐 Pesan Rahasia</a></li>
      <li><a href="manage_reunion.php" class="active">🎊 Pengaturan Reuni</a></li>
      <li style="margin-top:2rem;border-top:1px solid var(--glass-border);padding-top:1rem;"><a href="<?= BASE_URL ?>/public/index.php">🌐 Lihat Website</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">🎊 Pengaturan Reuni</h1></div>
    <?php if($success): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;"><?= $success ?></div><?php endif; ?>

    <div class="glass-card" style="max-width:600px;">
      <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">⏰ Countdown Reuni</h3>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Judul Reuni</label>
          <input type="text" name="title" class="form-input" placeholder="Contoh: Reuni Besar 2025" value="<?= htmlspecialchars($reunion['title'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal & Waktu Reuni</label>
          <input type="datetime-local" name="reunion_date" class="form-input" value="<?= $reunion ? date('Y-m-d\TH:i', strtotime($reunion['reunion_date'])) : '' ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Lokasi</label>
          <input type="text" name="location" class="form-input" placeholder="Di mana reuni akan diadakan?" value="<?= htmlspecialchars($reunion['location'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-textarea" rows="3" placeholder="Info tambahan tentang reuni..."><?= htmlspecialchars($reunion['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">🎊 Simpan Pengaturan Reuni</button>
      </form>
    </div>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
