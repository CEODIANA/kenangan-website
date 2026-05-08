<?php
require_once '../config.php';
requireAdmin();
$db = getDB();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $event_date = sanitize($_POST['event_date'] ?? '');
    $icon = sanitize($_POST['icon'] ?? '⭐');
    if ($title && $event_date) {
        $stmt = $db->prepare("INSERT INTO timeline (title, description, event_date, icon) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $title, $description, $event_date, $icon);
        $stmt->execute();
        $success = '✅ Event timeline ditambahkan!';
    }
}

$events = $db->query("SELECT * FROM timeline ORDER BY event_date ASC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Timeline — Admin</title>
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
      <li><a href="manage_timeline.php" class="active">📅 Kelola Timeline</a></li>
      <li><a href="manage_guestbook.php">✉️ Guest Book</a></li>
      <li><a href="manage_secrets.php">🔐 Pesan Rahasia</a></li>
      <li><a href="manage_reunion.php">🎊 Pengaturan Reuni</a></li>
      <li style="margin-top:2rem;border-top:1px solid var(--glass-border);padding-top:1rem;"><a href="<?= BASE_URL ?>/public/index.php">🌐 Lihat Website</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>
  <main class="admin-main">
    <div class="admin-header"><h1 class="admin-title">📅 Kelola Timeline</h1></div>
    <?php if($success): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;"><?= $success ?></div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;">✅ Event dihapus!</div><?php endif; ?>

    <div class="glass-card" style="margin-bottom:2rem;">
      <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">➕ Tambah Momen Timeline</h3>
      <form method="POST">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
          <div class="form-group"><label class="form-label">Judul Momen *</label><input type="text" name="title" class="form-input" placeholder="Contoh: Trip ke Bali" required></div>
          <div class="form-group"><label class="form-label">Tanggal *</label><input type="date" name="event_date" class="form-input" required></div>
        </div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-textarea" rows="2" placeholder="Ceritakan momen ini..."></textarea></div>
        <div class="form-group">
          <label class="form-label">Icon (emoji)</label>
          <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.75rem;">
            <?php foreach(['⭐','🎂','🏖️','🎉','☕','✈️','🎓','💕','🔥','🌟','🎬','🎮'] as $em): ?>
            <button type="button" onclick="document.getElementById('icon-input').value=this.textContent" 
                    style="width:40px;height:40px;background:var(--glass);border:1px solid var(--glass-border);border-radius:8px;cursor:pointer;font-size:1.2rem;">
              <?= $em ?>
            </button>
            <?php endforeach; ?>
          </div>
          <input type="text" name="icon" id="icon-input" class="form-input" value="⭐" style="width:100px;">
        </div>
        <button type="submit" class="btn btn-primary">📅 Tambah ke Timeline</button>
      </form>
    </div>

    <div class="glass-card">
      <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Timeline Saat Ini (<?= count($events) ?> momen)</h3>
      <?php if(!empty($events)): ?>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Icon</th><th>Judul</th><th>Tanggal</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach($events as $e): ?>
            <tr>
              <td style="font-size:1.5rem;"><?= htmlspecialchars($e['icon']) ?></td>
              <td><?= htmlspecialchars($e['title']) ?></td>
              <td style="color:var(--text-muted);"><?= date('d M Y', strtotime($e['event_date'])) ?></td>
              <td style="max-width:200px;"><?= htmlspecialchars(substr($e['description'] ?? '', 0, 60)) ?>...</td>
              <td><a href="delete.php?type=timeline&id=<?= $e['id'] ?>" onclick="return confirm('Hapus momen ini?')" style="color:var(--accent-1);text-decoration:none;font-size:0.8rem;">🗑️ Hapus</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?><p style="color:var(--text-muted);">Belum ada momen timeline.</p><?php endif; ?>
    </div>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
