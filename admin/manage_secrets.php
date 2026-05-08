<?php
// manage_secrets.php
require_once '../config.php';
requireAdmin();
$db = getDB();
$secrets = $db->query("SELECT * FROM secret_messages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <title>Pesan Rahasia — Admin</title>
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
      <li><a href="manage_secrets.php" class="active">🔐 Pesan Rahasia</a></li>
      <li><a href="manage_reunion.php">🎊 Pengaturan Reuni</a></li>
      <li style="margin-top:2rem;border-top:1px solid var(--glass-border);padding-top:1rem;"><a href="<?= BASE_URL ?>/public/index.php">🌐 Lihat Website</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">🔐 Pesan Rahasia (<?= count($secrets) ?>)</h1></div>
    <?php if(isset($_GET['deleted'])): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;">✅ Pesan dihapus!</div><?php endif; ?>
    <div class="glass-card">
      <?php if(!empty($secrets)): ?>
      <table class="admin-table">
        <thead><tr><th>Untuk</th><th>Pesan</th><th>Kode</th><th>Dibaca</th><th>Waktu</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach($secrets as $s): ?>
          <tr>
            <td style="font-weight:600;color:var(--accent-2);">@<?= htmlspecialchars($s['recipient']) ?></td>
            <td style="max-width:250px;color:var(--text-secondary);"><?= htmlspecialchars(substr($s['message'], 0, 80)) ?>...</td>
            <td style="font-family:var(--font-mono);font-size:0.8rem;"><?= $s['passcode'] ?: '—' ?></td>
            <td><?= $s['is_read'] ? '✅' : '⏳' ?></td>
            <td style="color:var(--text-muted);font-size:0.8rem;"><?= timeAgo($s['created_at']) ?></td>
            <td><a href="delete.php?type=secret&id=<?= $s['id'] ?>" onclick="return confirm('Hapus pesan ini?')" style="color:var(--accent-1);text-decoration:none;font-size:0.8rem;">🗑️</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?><p style="color:var(--text-muted);text-align:center;padding:2rem;">Belum ada pesan rahasia.</p><?php endif; ?>
    </div>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
