<?php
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
    $story = sanitize($_POST['story'] ?? '');
    $category = sanitize($_POST['category'] ?? 'random');
    $frame_style = sanitize($_POST['frame_style'] ?? 'polaroid');
    $is_favorite = isset($_POST['is_favorite']) ? 1 : 0;

    if (empty($title)) {
        $error = 'Judul foto wajib diisi!';
    } elseif (!isset($_FILES['photos']) || empty($_FILES['photos']['name'][0])) {
        $error = 'Pilih minimal satu foto!';
    } else {
        $uploaded = 0;
        $fileCount = count($_FILES['photos']['name']);

        for ($i = 0; $i < $fileCount; $i++) {
            if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) continue;

            $tmpName = $_FILES['photos']['tmp_name'][$i];
            $origName = $_FILES['photos']['name'][$i];
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            if (!in_array($ext, ALLOWED_IMAGES)) continue;

            $newName = uniqid('photo_', true) . '.' . $ext;
            $dest = PHOTO_DIR . $newName;

            if (!is_dir(PHOTO_DIR)) mkdir(PHOTO_DIR, 0755, true);

            if (move_uploaded_file($tmpName, $dest)) {
                $photoTitle = $fileCount > 1 ? $title . ' (' . ($i + 1) . ')' : $title;
                $stmt = $db->prepare("INSERT INTO photos (title, description, filename, friend_name, location, story, category, frame_style, is_favorite) VALUES (?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param('ssssssssi', $photoTitle, $description, $newName, $friend_name, $location, $story, $category, $frame_style, $is_favorite);
                $stmt->execute();
                $uploaded++;
            }
        }

        if ($uploaded > 0) {
            $success = "✅ Berhasil mengupload $uploaded foto!";
        } else {
            $error = 'Gagal mengupload foto. Pastikan format benar (JPG, PNG, GIF, WEBP).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Foto — Admin</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="live-bg"><div class="stars"></div><div class="orb orb-1" style="opacity:0.05;"></div></div>

<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="sidebar-logo">Kenangan Kita</div>
    <ul class="sidebar-nav">
      <li><a href="dashboard.php">🏠 Dashboard</a></li>
      <li><a href="upload.php" class="active">📸 Upload Foto</a></li>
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

  <main class="admin-main">
    <div class="admin-header">
      <h1 class="admin-title">📸 Upload Foto</h1>
    </div>

    <?php if($success): ?>
    <div style="background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:#4ade80;">
      <?= $success ?>
    </div>
    <?php endif; ?>
    <?php if($error): ?>
    <div style="background:rgba(255,107,157,0.1);border:1px solid rgba(255,107,157,0.3);border-radius:var(--radius-sm);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-1);">
      ⚠️ <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">
        <!-- Left: Form -->
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
          <!-- Upload Zone -->
          <div class="glass-card">
            <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Pilih Foto</h3>
            <div class="upload-zone" id="upload-zone">
              <input type="file" name="photos[]" multiple accept="image/*" id="photo-input">
              <div class="upload-icon">📸</div>
              <div class="upload-text">Drag & drop foto di sini atau klik untuk memilih</div>
              <div class="upload-hint">Format: JPG, PNG, GIF, WEBP · Bisa pilih banyak sekaligus</div>
            </div>
            <div class="preview-grid" id="preview-grid"></div>
          </div>

          <!-- Info -->
          <div class="glass-card">
            <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Informasi Foto</h3>
            <div class="form-group">
              <label class="form-label">Judul Foto *</label>
              <input type="text" name="title" class="form-input" placeholder="Contoh: Nongkrong Seru di Kafe" required>
            </div>
            <div class="form-group">
              <label class="form-label">Deskripsi</label>
              <textarea name="description" class="form-textarea" rows="3" placeholder="Ceritakan tentang foto ini..."></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
              <div class="form-group">
                <label class="form-label">Nama Teman</label>
                <input type="text" name="friend_name" class="form-input" placeholder="Siapa saja di foto?">
              </div>
              <div class="form-group">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" class="form-input" placeholder="Di mana momen ini?">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Cerita di Balik Foto</label>
              <textarea name="story" class="form-textarea" rows="3" placeholder="Ada cerita seru di balik foto ini?"></textarea>
            </div>
          </div>
        </div>

        <!-- Right: Options -->
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
          <div class="glass-card">
            <h3 style="font-family:var(--font-display);margin-bottom:1.5rem;">Pengaturan</h3>
            <div class="form-group">
              <label class="form-label">Kategori</label>
              <select name="category" class="form-input">
                <option value="nongkrong">☕ Nongkrong</option>
                <option value="sekolah">📚 Sekolah/Kampus</option>
                <option value="jalan-jalan">✈️ Jalan-jalan</option>
                <option value="event">🎉 Event</option>
                <option value="ulang-tahun">🎂 Ulang Tahun</option>
                <option value="random" selected>😂 Random</option>
                <option value="nostalgia">💕 Nostalgia</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Gaya Bingkai</label>
              <select name="frame_style" class="form-input">
                <option value="polaroid">🖼️ Polaroid</option>
                <option value="scrapbook">📓 Scrapbook</option>
                <option value="neon">💫 Neon</option>
                <option value="vintage">🎞️ Vintage</option>
                <option value="glass">🪟 Glass</option>
              </select>
            </div>
            <div class="form-group">
              <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;">
                <input type="checkbox" name="is_favorite" style="width:18px;height:18px;accent-color:var(--accent-1);">
                <span class="form-label" style="margin:0;">⭐ Tandai sebagai favorit</span>
              </label>
            </div>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:1.2rem;">
            📸 Upload Foto Sekarang
          </button>

          <a href="manage_photos.php" class="btn btn-outline" style="width:100%;justify-content:center;text-align:center;">
            🖼️ Lihat Semua Foto
          </a>
        </div>
      </div>
    </form>
  </main>
</div>

<script>
document.body.style.cursor = 'auto';

const input = document.getElementById('photo-input');
const previewGrid = document.getElementById('preview-grid');
const zone = document.getElementById('upload-zone');

input.addEventListener('change', showPreviews);

zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
zone.addEventListener('drop', e => {
  e.preventDefault();
  zone.classList.remove('dragover');
  const dt = new DataTransfer();
  [...e.dataTransfer.files].forEach(f => dt.items.add(f));
  input.files = dt.files;
  showPreviews();
});

function showPreviews() {
  previewGrid.innerHTML = '';
  [...input.files].forEach((file, i) => {
    if (!file.type.startsWith('image/')) return;
    const div = document.createElement('div');
    div.className = 'preview-item';
    const img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    const btn = document.createElement('button');
    btn.className = 'preview-remove';
    btn.type = 'button';
    btn.textContent = '✕';
    btn.onclick = () => {
      const dt = new DataTransfer();
      [...input.files].filter((_, j) => j !== i).forEach(f => dt.items.add(f));
      input.files = dt.files;
      showPreviews();
    };
    div.append(img, btn);
    previewGrid.appendChild(div);
  });
}
</script>
</body>
</html>
