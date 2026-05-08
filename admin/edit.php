<?php
require_once '../config.php';
requireAdmin();
$db = getDB();

$type = sanitize($_GET['type'] ?? 'photo');
$id = (int)($_GET['id'] ?? 0);

if (!$id) { header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit; }

$success = '';
$error = '';

// Load existing data
if ($type === 'photo') {
    $item = $db->query("SELECT * FROM photos WHERE id=$id")->fetch_assoc();
    if (!$item) { header('Location: manage_photos.php'); exit; }
} else {
    $item = $db->query("SELECT * FROM videos WHERE id=$id")->fetch_assoc();
    if (!$item) { header('Location: manage_videos.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $friend_name = sanitize($_POST['friend_name'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $is_favorite = isset($_POST['is_favorite']) ? 1 : 0;

    if ($type === 'photo') {
        $category = sanitize($_POST['category'] ?? 'random');
        $frame_style = sanitize($_POST['frame_style'] ?? 'polaroid');
        $story = sanitize($_POST['story'] ?? '');
        $stmt = $db->prepare("UPDATE photos SET title=?,description=?,friend_name=?,location=?,story=?,category=?,frame_style=?,is_favorite=? WHERE id=?");
        $stmt->bind_param('sssssssii', $title, $description, $friend_name, $location, $story, $category, $frame_style, $is_favorite, $id);
    } else {
        $filter_style = sanitize($_POST['filter_style'] ?? 'normal');
        $stmt = $db->prepare("UPDATE videos SET title=?,description=?,friend_name=?,location=?,filter_style=?,is_favorite=? WHERE id=?");
        $stmt->bind_param('sssssii', $title, $description, $friend_name, $location, $filter_style, $is_favorite, $id);
    }
    
    if ($stmt->execute()) {
        $success = '✅ Berhasil diperbarui!';
        // Reload
        if ($type === 'photo') {
            $item = $db->query("SELECT * FROM photos WHERE id=$id")->fetch_assoc();
        } else {
            $item = $db->query("SELECT * FROM videos WHERE id=$id")->fetch_assoc();
        }
    } else {
        $error = 'Gagal memperbarui data.';
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit <?= ucfirst($type) ?> — Admin</title>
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
      <li><a href="manage_photos.php" <?= $type==='photo'?'class="active"':'' ?>>🖼️ Kelola Foto</a></li>
      <li><a href="manage_videos.php" <?= $type==='video'?'class="active"':'' ?>>📹 Kelola Video</a></li>
      <li><a href="<?= BASE_URL ?>/public/index.php" style="margin-top:2rem;">🌐 Lihat Website</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </aside>

  <main class="admin-main">
    <div class="admin-header">
      <h1 class="admin-title">✏️ Edit <?= ucfirst($type) ?></h1>
      <a href="manage_<?= $type ?>s.php" class="btn btn-outline" style="padding:0.6rem 1.25rem;font-size:0.8rem;">← Kembali</a>
    </div>

    <?php if($success): ?>
    <div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;"><?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div style="background:rgba(255,107,157,0.1);border:1px solid rgba(255,107,157,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-1);"><?= $error ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;">
      <!-- Preview -->
      <div class="glass-card" style="text-align:center;">
        <?php if($type === 'photo'): ?>
        <img src="<?= PHOTO_URL ?><?= htmlspecialchars($item['filename']) ?>" style="width:100%;border-radius:var(--radius-sm);margin-bottom:1rem;">
        <?php else: ?>
        <video src="<?= VIDEO_URL ?><?= htmlspecialchars($item['filename']) ?>" style="width:100%;border-radius:var(--radius-sm);margin-bottom:1rem;" controls></video>
        <?php endif; ?>
        <p style="color:var(--text-muted);font-size:0.75rem;">File: <?= htmlspecialchars($item['filename']) ?></p>
      </div>

      <!-- Form -->
      <form method="POST" class="glass-card">
        <div class="form-group">
          <label class="form-label">Judul *</label>
          <input type="text" name="title" class="form-input" value="<?= htmlspecialchars($item['title']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-textarea" rows="3"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
          <div class="form-group">
            <label class="form-label">Nama Teman</label>
            <input type="text" name="friend_name" class="form-input" value="<?= htmlspecialchars($item['friend_name'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Lokasi</label>
            <input type="text" name="location" class="form-input" value="<?= htmlspecialchars($item['location'] ?? '') ?>">
          </div>
        </div>

        <?php if($type === 'photo'): ?>
        <div class="form-group">
          <label class="form-label">Cerita di Balik Foto</label>
          <textarea name="story" class="form-textarea" rows="2"><?= htmlspecialchars($item['story'] ?? '') ?></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-input">
              <?php foreach(['nongkrong'=>'☕ Nongkrong','sekolah'=>'📚 Sekolah','jalan-jalan'=>'✈️ Jalan-jalan','event'=>'🎉 Event','ulang-tahun'=>'🎂 Ulang Tahun','random'=>'😂 Random','nostalgia'=>'💕 Nostalgia'] as $val=>$lbl): ?>
              <option value="<?= $val ?>" <?= $item['category']===$val?'selected':'' ?>><?= $lbl ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Gaya Bingkai</label>
            <select name="frame_style" class="form-input">
              <?php foreach(['polaroid'=>'🖼️ Polaroid','scrapbook'=>'📓 Scrapbook','neon'=>'💫 Neon','vintage'=>'🎞️ Vintage','glass'=>'🪟 Glass'] as $val=>$lbl): ?>
              <option value="<?= $val ?>" <?= $item['frame_style']===$val?'selected':'' ?>><?= $lbl ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <?php else: ?>
        <div class="form-group">
          <label class="form-label">Filter Video</label>
          <select name="filter_style" class="form-input">
            <?php foreach(['normal'=>'Normal','vhs'=>'VHS','retro'=>'Retro','vintage'=>'Vintage','camcorder'=>'Camcorder'] as $val=>$lbl): ?>
            <option value="<?= $val ?>" <?= $item['filter_style']===$val?'selected':'' ?>><?= $lbl ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;">
            <input type="checkbox" name="is_favorite" <?= $item['is_favorite']?'checked':'' ?> style="width:18px;height:18px;accent-color:var(--accent-1);">
            <span class="form-label" style="margin:0;">⭐ Tandai sebagai favorit</span>
          </label>
        </div>

        <div style="display:flex;gap:1rem;margin-top:1rem;">
          <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
          <a href="delete.php?type=<?= $type ?>&id=<?= $id ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-outline" style="color:var(--accent-1);border-color:rgba(255,107,157,0.3);">🗑️ Hapus</a>
        </div>
      </form>
    </div>
  </main>
</div>
<script>document.body.style.cursor='auto';</script>
</body>
</html>
