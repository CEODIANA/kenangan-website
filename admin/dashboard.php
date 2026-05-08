<?php
require_once '../config.php';
requireAdmin();
$db = getDB();

$totalPhotos = $db->query("SELECT COUNT(*) as c FROM photos")->fetch_assoc()['c'];
$totalVideos = $db->query("SELECT COUNT(*) as c FROM videos")->fetch_assoc()['c'];
$totalMessages = $db->query("SELECT COUNT(*) as c FROM guestbook")->fetch_assoc()['c'];
$totalQuotes = $db->query("SELECT COUNT(*) as c FROM quotes")->fetch_assoc()['c'];
$totalSecrets = $db->query("SELECT COUNT(*) as c FROM secret_messages")->fetch_assoc()['c'];

$recentPhotos = $db->query("SELECT * FROM photos ORDER BY upload_date DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recentMessages = $db->query("SELECT * FROM guestbook ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Admin Kenangan Kita</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="live-bg">
  <div class="stars"></div>
  <div class="orb orb-1" style="opacity:0.05;"></div>
  <div class="orb orb-2" style="opacity:0.05;"></div>
</div>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-logo">Kenangan Kita</div>
    <ul class="sidebar-nav">
      <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
      <li><a href="upload.php">📸 Upload Foto</a></li>
      <li><a href="upload_video.php">🎬 Upload Video</a></li>
      <li><a href="manage_photos.php">🖼️ Kelola Foto</a></li>
      <li><a href="manage_videos.php">📹 Kelola Video</a></li>
      <li><a href="manage_quotes.php">💬 Kelola Quotes</a></li>
      <li><a href="manage_timeline.php">📅 Kelola Timeline</a></li>
      <li><a href="manage_guestbook.php">✉️ Guest Book</a></li>
      <li><a href="manage_secrets.php">🔐 Pesan Rahasia</a></li>
      <li><a href="manage_reunion.php">🎊 Pengaturan Reuni</a></li>
      <li style="margin-top:2rem;border-top:1px solid var(--glass-border);padding-top:1rem;">
        <a href="<?= BASE_URL ?>/public/index.php">🌐 Lihat Website</a>
      </li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>

  <!-- Main -->
  <main class="admin-main">
    <div class="admin-header">
      <div>
        <h1 class="admin-title">Dashboard</h1>
        <p style="color:var(--text-muted);font-size:0.85rem;">Selamat datang, <?= htmlspecialchars($_SESSION['admin_name']) ?>! 👋</p>
      </div>
      <div style="display:flex;gap:1rem;align-items:center;">
        <span style="font-size:0.8rem;color:var(--text-muted);"><?= date('d F Y, H:i') ?></span>
        <a href="<?= BASE_URL ?>/public/index.php" class="btn btn-outline" style="padding:0.6rem 1.25rem;font-size:0.8rem;">🌐 View Site</a>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number"><?= $totalPhotos ?></div>
        <div class="stat-label">📸 Total Foto</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $totalVideos ?></div>
        <div class="stat-label">🎬 Total Video</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $totalMessages ?></div>
        <div class="stat-label">✉️ Pesan Tamu</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $totalQuotes ?></div>
        <div class="stat-label">💬 Quotes</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $totalSecrets ?></div>
        <div class="stat-label">🔐 Pesan Rahasia</div>
      </div>
    </div>

    <!-- Quick Upload -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:2rem;">
      <a href="upload.php" class="glass-card" style="text-decoration:none;text-align:center;padding:2rem;">
        <div style="font-size:3rem;margin-bottom:1rem;">📸</div>
        <h3 style="font-family:var(--font-display);">Upload Foto</h3>
        <p style="color:var(--text-muted);font-size:0.85rem;margin-top:0.5rem;">Tambah foto kenangan baru</p>
      </a>
      <a href="upload_video.php" class="glass-card" style="text-decoration:none;text-align:center;padding:2rem;">
        <div style="font-size:3rem;margin-bottom:1rem;">🎬</div>
        <h3 style="font-family:var(--font-display);">Upload Video</h3>
        <p style="color:var(--text-muted);font-size:0.85rem;margin-top:0.5rem;">Tambah video memories baru</p>
      </a>
    </div>

    <!-- Recent Photos -->
    <div class="glass-card" style="margin-bottom:2rem;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h3 style="font-family:var(--font-display);font-size:1.2rem;">Foto Terbaru</h3>
        <a href="manage_photos.php" style="color:var(--accent-1);font-size:0.8rem;text-decoration:none;">Lihat Semua →</a>
      </div>
      <?php if(!empty($recentPhotos)): ?>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Foto</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($recentPhotos as $photo): ?>
            <tr>
              <td><img src="<?= PHOTO_URL ?><?= htmlspecialchars($photo['filename']) ?>" alt=""></td>
              <td><?= htmlspecialchars($photo['title']) ?></td>
              <td><span style="background:var(--glass);padding:0.2rem 0.75rem;border-radius:50px;font-size:0.75rem;"><?= $photo['category'] ?></span></td>
              <td style="color:var(--text-muted);font-size:0.8rem;"><?= date('d M Y', strtotime($photo['upload_date'])) ?></td>
              <td>
                <a href="edit.php?type=photo&id=<?= $photo['id'] ?>" style="color:var(--accent-2);text-decoration:none;font-size:0.8rem;margin-right:0.75rem;">✏️ Edit</a>
                <a href="delete.php?type=photo&id=<?= $photo['id'] ?>" style="color:var(--accent-1);text-decoration:none;font-size:0.8rem;" onclick="return confirm('Yakin hapus foto ini?')">🗑️ Hapus</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <p style="color:var(--text-muted);text-align:center;padding:2rem;">Belum ada foto. <a href="upload.php" style="color:var(--accent-1);">Upload sekarang!</a></p>
      <?php endif; ?>
    </div>

    <!-- Recent Messages -->
    <div class="glass-card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h3 style="font-family:var(--font-display);font-size:1.2rem;">Pesan Terbaru</h3>
        <a href="manage_guestbook.php" style="color:var(--accent-1);font-size:0.8rem;text-decoration:none;">Lihat Semua →</a>
      </div>
      <?php if(!empty($recentMessages)): ?>
      <?php foreach($recentMessages as $msg): ?>
      <div style="display:flex;gap:1rem;align-items:flex-start;padding:1rem 0;border-bottom:1px solid var(--glass-border);">
        <div style="width:38px;height:38px;border-radius:50%;background:<?= htmlspecialchars($msg['avatar_color']) ?>;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;flex-shrink:0;">
          <?= strtoupper(substr($msg['name'], 0, 1)) ?>
        </div>
        <div>
          <div style="font-weight:600;font-size:0.9rem;"><?= htmlspecialchars($msg['name']) ?></div>
          <div style="color:var(--text-secondary);font-size:0.85rem;margin-top:0.25rem;"><?= htmlspecialchars(substr($msg['message'], 0, 100)) ?>...</div>
          <div style="color:var(--text-muted);font-size:0.75rem;margin-top:0.25rem;"><?= timeAgo($msg['created_at']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php else: ?>
      <p style="color:var(--text-muted);text-align:center;padding:2rem;">Belum ada pesan.</p>
      <?php endif; ?>
    </div>
  </main>
</div>

<script>
document.body.style.cursor = 'auto';
</script>
</body>
</html>
