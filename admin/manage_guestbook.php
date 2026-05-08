<?php
// manage_guestbook.php
require_once '../config.php';
requireAdmin();
$db = getDB();
$messages = $db->query("SELECT * FROM guestbook ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guest Book — Admin</title>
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
      <li><a href="manage_guestbook.php" class="active">✉️ Guest Book</a></li>
      <li><a href="manage_secrets.php">🔐 Pesan Rahasia</a></li>
      <li><a href="manage_reunion.php">🎊 Pengaturan Reuni</a></li>
      <li style="margin-top:2rem;border-top:1px solid var(--glass-border);padding-top:1rem;"><a href="<?= BASE_URL ?>/public/index.php">🌐 Lihat Website</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">✉️ Guest Book (<?= count($messages) ?> pesan)</h1></div>
    <?php if(isset($_GET['deleted'])): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;">✅ Pesan dihapus!</div><?php endif; ?>

    <div class="glass-card">
      <?php if(!empty($messages)): ?>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Avatar</th><th>Nama</th><th>Pesan</th><th>Waktu</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach($messages as $msg): ?>
            <tr>
              <td>
                <div style="width:36px;height:36px;border-radius:50%;background:<?= htmlspecialchars($msg['avatar_color']) ?>;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">
                  <?= strtoupper(substr($msg['name'], 0, 1)) ?>
                </div>
              </td>
              <td style="font-weight:600;"><?= htmlspecialchars($msg['name']) ?></td>
              <td style="max-width:300px;color:var(--text-secondary);"><?= htmlspecialchars(substr($msg['message'], 0, 100)) ?><?= strlen($msg['message']) > 100 ? '...' : '' ?></td>
              <td style="color:var(--text-muted);font-size:0.8rem;"><?= timeAgo($msg['created_at']) ?></td>
              <td><a href="delete.php?type=guestbook&id=<?= $msg['id'] ?>" onclick="return confirm('Hapus pesan ini?')" style="color:var(--accent-1);text-decoration:none;font-size:0.8rem;">🗑️ Hapus</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?><p style="color:var(--text-muted);text-align:center;padding:2rem;">Belum ada pesan.</p><?php endif; ?>
    </div>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
