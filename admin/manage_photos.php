<?php
require_once '../config.php';
requireAdmin();
$db = getDB();

$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

$total = $db->query("SELECT COUNT(*) as c FROM photos")->fetch_assoc()['c'];
$totalPages = ceil($total / $limit);
$photos = $db->query("SELECT * FROM photos ORDER BY upload_date DESC LIMIT $limit OFFSET $offset")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Foto — Admin</title>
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
      <li><a href="manage_photos.php" class="active">🖼️ Kelola Foto</a></li>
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

  <main class="admin-main">
    <div class="admin-header">
      <h1 class="admin-title">🖼️ Kelola Foto</h1>
      <a href="upload.php" class="btn btn-primary" style="padding:0.7rem 1.5rem;font-size:0.85rem;">+ Upload Foto</a>
    </div>

    <?php if(isset($_GET['deleted'])): ?>
    <div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;">
      ✅ Foto berhasil dihapus!
    </div>
    <?php endif; ?>

    <?php if(!empty($photos)): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.25rem;margin-bottom:2rem;">
      <?php foreach($photos as $photo): ?>
      <div class="glass-card" style="padding:0;overflow:hidden;">
        <div style="position:relative;aspect-ratio:1;">
          <img src="<?= PHOTO_URL ?><?= htmlspecialchars($photo['filename']) ?>" 
               style="width:100%;height:100%;object-fit:cover;" alt="">
          <?php if($photo['is_favorite']): ?>
          <div style="position:absolute;top:0.5rem;right:0.5rem;background:rgba(249,168,37,0.9);border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;">⭐</div>
          <?php endif; ?>
          <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(0,0,0,0.9),transparent);padding:1rem 0.75rem 0.75rem;">
            <div style="font-size:0.7rem;background:var(--glass);padding:0.2rem 0.6rem;border-radius:50px;display:inline-block;color:var(--text-secondary);"><?= $photo['category'] ?></div>
          </div>
        </div>
        <div style="padding:1rem;">
          <h4 style="font-size:0.9rem;margin-bottom:0.5rem;font-weight:600;"><?= htmlspecialchars($photo['title']) ?></h4>
          <p style="color:var(--text-muted);font-size:0.75rem;margin-bottom:1rem;"><?= date('d M Y', strtotime($photo['upload_date'])) ?></p>
          <div style="display:flex;gap:0.5rem;">
            <a href="edit.php?type=photo&id=<?= $photo['id'] ?>" 
               style="flex:1;text-align:center;padding:0.5rem;background:rgba(199,125,255,0.15);border:1px solid rgba(199,125,255,0.3);border-radius:var(--radius-sm);color:var(--accent-2);text-decoration:none;font-size:0.8rem;">
              ✏️ Edit
            </a>
            <a href="delete.php?type=photo&id=<?= $photo['id'] ?>" 
               onclick="return confirm('Yakin hapus foto ini?')"
               style="flex:1;text-align:center;padding:0.5rem;background:rgba(255,107,157,0.1);border:1px solid rgba(255,107,157,0.2);border-radius:var(--radius-sm);color:var(--accent-1);text-decoration:none;font-size:0.8rem;">
              🗑️ Hapus
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
    <div style="display:flex;justify-content:center;gap:0.5rem;">
      <?php for($i = 1; $i <= $totalPages; $i++): ?>
      <a href="?page=<?= $i ?>" 
         style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:50%;<?= $i === $page ? 'background:var(--accent-1);color:white;' : 'background:var(--glass);color:var(--text-secondary);' ?>text-decoration:none;font-size:0.85rem;">
        <?= $i ?>
      </a>
      <?php endfor; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <div style="text-align:center;padding:4rem;color:var(--text-muted);">
      <div style="font-size:4rem;margin-bottom:1rem;">📭</div>
      <p>Belum ada foto. <a href="upload.php" style="color:var(--accent-1);">Upload sekarang!</a></p>
    </div>
    <?php endif; ?>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
