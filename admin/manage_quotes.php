<?php
// manage_quotes.php
require_once '../config.php';
requireAdmin();
$db = getDB();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quote_text = sanitize($_POST['quote_text'] ?? '');
    $author = sanitize($_POST['author'] ?? 'Anonymous');
    if ($quote_text) {
        $stmt = $db->prepare("INSERT INTO quotes (quote_text, author) VALUES (?,?)");
        $stmt->bind_param('ss', $quote_text, $author);
        $stmt->execute();
        $success = '✅ Quote berhasil ditambahkan!';
    }
}

$quotes = $db->query("SELECT * FROM quotes ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Quotes — Admin</title>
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
      <li><a href="manage_quotes.php" class="active">💬 Kelola Quotes</a></li>
      <li><a href="manage_timeline.php">📅 Kelola Timeline</a></li>
      <li><a href="manage_guestbook.php">✉️ Guest Book</a></li>
      <li><a href="manage_secrets.php">🔐 Pesan Rahasia</a></li>
      <li><a href="manage_reunion.php">🎊 Pengaturan Reuni</a></li>
      <li style="margin-top:2rem;border-top:1px solid var(--glass-border);padding-top:1rem;"><a href="<?= BASE_URL ?>/public/index.php">🌐 Lihat Website</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">💬 Kelola Quotes</h1></div>
    <?php if($success): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;"><?= $success ?></div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;">✅ Quote dihapus!</div><?php endif; ?>

    <div class="glass-card" style="margin-bottom:2rem;">
      <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">➕ Tambah Quote Baru</h3>
      <form method="POST">
        <div class="form-group"><label class="form-label">Teks Quote *</label><textarea name="quote_text" class="form-textarea" rows="3" placeholder="Tuliskan kata-kata indah tentang persahabatan..." required></textarea></div>
        <div class="form-group"><label class="form-label">Penulis</label><input type="text" name="author" class="form-input" placeholder="Anonymous" value="Anonymous"></div>
        <button type="submit" class="btn btn-primary">💬 Tambah Quote</button>
      </form>
    </div>

    <div class="glass-card">
      <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Semua Quotes (<?= count($quotes) ?>)</h3>
      <?php if(!empty($quotes)): ?>
      <div style="display:flex;flex-direction:column;gap:1rem;">
        <?php foreach($quotes as $q): ?>
        <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:1rem;background:var(--glass);border-radius:var(--radius-sm);gap:1rem;">
          <div>
            <p style="font-style:italic;margin-bottom:0.5rem;">"<?= htmlspecialchars($q['quote_text']) ?>"</p>
            <p style="color:var(--accent-3);font-size:0.85rem;">— <?= htmlspecialchars($q['author']) ?></p>
          </div>
          <a href="delete.php?type=quote&id=<?= $q['id'] ?>" onclick="return confirm('Hapus quote ini?')" style="color:var(--accent-1);text-decoration:none;white-space:nowrap;font-size:0.8rem;flex-shrink:0;">🗑️ Hapus</a>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?><p style="color:var(--text-muted);">Belum ada quotes.</p><?php endif; ?>
    </div>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
