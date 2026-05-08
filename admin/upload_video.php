<?php
// upload_video.php
require_once '../config.php';
requireAdmin();
$db = getDB();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $friend_name = sanitize($_POST['friend_name'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $filter_style = sanitize($_POST['filter_style'] ?? 'normal');
    $is_favorite = isset($_POST['is_favorite']) ? 1 : 0;

    if (empty($title)) {
        $error = 'Judul video wajib diisi!';
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Pilih file video!';
    } else {
        $tmpName = $_FILES['video']['tmp_name'];
        $origName = $_FILES['video']['name'];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        if (!in_array($ext, ALLOWED_VIDEOS)) {
            $error = 'Format video tidak didukung. Gunakan MP4, WEBM, MOV, atau AVI.';
        } else {
            $newName = uniqid('video_', true) . '.' . $ext;
            $dest = VIDEO_DIR . $newName;

            if (!is_dir(VIDEO_DIR)) mkdir(VIDEO_DIR, 0755, true);

            if (move_uploaded_file($tmpName, $dest)) {
                $stmt = $db->prepare("INSERT INTO videos (title, description, filename, friend_name, location, filter_style, is_favorite) VALUES (?,?,?,?,?,?,?)");
                $stmt->bind_param('ssssssi', $title, $description, $newName, $friend_name, $location, $filter_style, $is_favorite);
                if ($stmt->execute()) {
                    $success = '✅ Video berhasil diupload!';
                } else {
                    $error = 'Gagal menyimpan ke database.';
                }
            } else {
                $error = 'Gagal memindahkan file.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Video — Admin</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="live-bg"><div class="stars"></div><div class="orb orb-1" style="opacity:0.05;"></div></div>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="sidebar-logo">Kenangan Kita</div>
    <ul class="sidebar-nav">
      <li><a href="dashboard.php">🏠 Dashboard</a></li>
      <li><a href="upload.php">📸 Upload Foto</a></li>
      <li><a href="upload_video.php" class="active">🎬 Upload Video</a></li>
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
  <main class="admin-main">
    <div class="admin-header">
      <h1 class="admin-title">🎬 Upload Video</h1>
    </div>

    <?php if($success): ?><div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;"><?= $success ?></div><?php endif; ?>
    <?php if($error): ?><div style="background:rgba(255,107,157,0.1);border:1px solid rgba(255,107,157,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-1);">⚠️ <?= $error ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
          <div class="glass-card">
            <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Pilih Video</h3>
            <div class="upload-zone" id="upload-zone">
              <input type="file" name="video" accept="video/*" id="video-input">
              <div class="upload-icon">🎬</div>
              <div class="upload-text">Drag & drop video atau klik untuk memilih</div>
              <div class="upload-hint">Format: MP4, WEBM, MOV, AVI · Max 500MB</div>
            </div>
            <div id="video-preview" style="margin-top:1rem;display:none;">
              <video id="preview-video" controls style="width:100%;border-radius:var(--radius-sm);"></video>
            </div>
          </div>
          <div class="glass-card">
            <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Informasi Video</h3>
            <div class="form-group">
              <label class="form-label">Judul Video *</label>
              <input type="text" name="title" class="form-input" placeholder="Contoh: Trip ke Pantai Bareng Genk" required>
            </div>
            <div class="form-group">
              <label class="form-label">Deskripsi</label>
              <textarea name="description" class="form-textarea" rows="3" placeholder="Ceritakan tentang video ini..."></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
              <div class="form-group">
                <label class="form-label">Nama Teman</label>
                <input type="text" name="friend_name" class="form-input" placeholder="Siapa yang ada?">
              </div>
              <div class="form-group">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" class="form-input" placeholder="Di mana?">
              </div>
            </div>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
          <div class="glass-card">
            <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Pengaturan</h3>
            <div class="form-group">
              <label class="form-label">Filter Video</label>
              <select name="filter_style" class="form-input">
                <option value="normal">🎥 Normal</option>
                <option value="vhs">📼 VHS</option>
                <option value="retro">🎞️ Retro</option>
                <option value="vintage">🌅 Vintage</option>
                <option value="camcorder">📹 Camcorder</option>
              </select>
            </div>
            <div class="form-group">
              <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;">
                <input type="checkbox" name="is_favorite" style="width:18px;height:18px;accent-color:var(--accent-1);">
                <span class="form-label" style="margin:0;">⭐ Tandai sebagai favorit</span>
              </label>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:1.2rem;">🎬 Upload Video Sekarang</button>
        </div>
      </div>
    </form>
  </main>
</div>
<script>
document.body.style.cursor='auto';
const vi = document.getElementById('video-input');
const vp = document.getElementById('preview-video');
const vpDiv = document.getElementById('video-preview');
vi.addEventListener('change', () => {
  if (vi.files[0]) {
    vp.src = URL.createObjectURL(vi.files[0]);
    vpDiv.style.display = 'block';
  }
});
</script>
</body>
</html>
