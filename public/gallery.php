<?php
require_once '../config.php';
$db = getDB();

$cat = sanitize($_GET['cat'] ?? 'all');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$where = ($cat !== 'all') ? "WHERE category = '$cat'" : '';
$total = $db->query("SELECT COUNT(*) as c FROM photos $where")->fetch_assoc()['c'];
$totalPages = ceil($total / $limit);
$photos = $db->query("SELECT * FROM photos $where ORDER BY upload_date DESC LIMIT $limit OFFSET $offset")->fetch_all(MYSQLI_ASSOC);

$categories = ['all' => '✨ Semua', 'nongkrong' => '☕ Nongkrong', 'sekolah' => '📚 Sekolah', 'jalan-jalan' => '✈️ Jalan-jalan', 'event' => '🎉 Event', 'ulang-tahun' => '🎂 Ultah', 'random' => '😂 Random', 'nostalgia' => '💕 Nostalgia'];
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri Foto — Kenangan Kita</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="scroll-progress"></div>
<div class="cursor"></div>
<div class="cursor-follower"></div>

<div class="live-bg">
  <div class="stars"></div>
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>

<nav>
  <a href="<?= BASE_URL ?>/public/index.php" class="nav-logo">Kenangan Kita</a>
  <ul class="nav-links">
    <li><a href="<?= BASE_URL ?>/public/index.php">Home</a></li>
    <li><a href="/public/gallery.php" style="color:var(--accent-1);">Galeri</a></li>
    <li><a href="/public/index.php#videos">Video</a></li>
    <li><a href="/public/index.php#quotes">Quotes</a></li>
    <li><a href="/public/index.php#guestbook">Guest Book</a></li>
  </ul>
  <div class="nav-actions">
    <button class="btn-icon" id="theme-toggle">☀️</button>
  </div>
  <div class="hamburger"><span></span><span></span><span></span></div>
</nav>

<!-- Page Header -->
<div style="padding:10rem 2rem 4rem;text-align:center;max-width:800px;margin:0 auto;">
  <span class="section-eyebrow">📸 koleksi foto</span>
  <h1 style="font-family:var(--font-display);font-size:clamp(2.5rem,6vw,5rem);font-weight:900;margin:1rem 0;">
    Galeri <span style="background:linear-gradient(135deg,var(--accent-1),var(--accent-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;font-style:italic;">Kenangan</span>
  </h1>
  <p style="color:var(--text-secondary);"><?= $total ?> foto kenangan tersimpan di sini</p>
</div>

<!-- Filters -->
<div style="max-width:1300px;margin:0 auto;padding:0 2rem 3rem;">
  <div class="gallery-filters">
    <?php foreach($categories as $key => $label): ?>
    <a href="?cat=<?= $key ?>" class="filter-btn <?= $cat === $key ? 'active' : '' ?>" style="text-decoration:none;">
      <?= $label ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Masonry Gallery -->
  <?php if(!empty($photos)): ?>
  <div class="masonry-gallery">
    <?php foreach($photos as $photo): ?>
    <div class="gallery-item frame-<?= htmlspecialchars($photo['frame_style']) ?>"
         data-category="<?= htmlspecialchars($photo['category']) ?>"
         data-src="<?= PHOTO_URL ?><?= htmlspecialchars($photo['filename']) ?>"
         data-title="<?= htmlspecialchars($photo['title']) ?>"
         data-desc="<?= htmlspecialchars($photo['description'] ?? '') ?>"
         data-friend="<?= htmlspecialchars($photo['friend_name'] ?? '') ?>"
         data-location="<?= htmlspecialchars($photo['location'] ?? '') ?>"
         data-date="<?= date('d M Y', strtotime($photo['upload_date'])) ?>">
      <img src="<?= PHOTO_URL ?><?= htmlspecialchars($photo['filename']) ?>" 
           alt="<?= htmlspecialchars($photo['title']) ?>"
           loading="lazy">
      <div class="gallery-overlay">
        <div class="photo-title"><?= htmlspecialchars($photo['title']) ?></div>
        <div class="photo-meta">
          <?php if($photo['friend_name']): ?><span>👤 <?= htmlspecialchars($photo['friend_name']) ?></span><?php endif; ?>
          <?php if($photo['location']): ?><span>📍 <?= htmlspecialchars($photo['location']) ?></span><?php endif; ?>
          <span>📅 <?= date('d M Y', strtotime($photo['upload_date'])) ?></span>
        </div>
        <?php if($photo['story']): ?>
        <p style="font-size:0.8rem;color:rgba(255,255,255,0.7);margin-top:0.5rem;"><?= htmlspecialchars(substr($photo['story'], 0, 80)) ?>...</p>
        <?php endif; ?>
        <div class="reactions">
          <?php
          $reactions = ['love' => '❤️', 'funny' => '😂', 'nostalgia' => '😭', 'cool' => '🔥'];
          foreach($reactions as $rKey => $rEmoji):
            $count = $db->query("SELECT COUNT(*) as c FROM reactions WHERE content_type='photo' AND content_id={$photo['id']} AND reaction_type='$rKey'")->fetch_assoc()['c'];
          ?>
          <button class="reaction-btn" data-id="<?= $photo['id'] ?>" data-type="photo" data-reaction="<?= $rKey ?>">
            <span><?= $rEmoji ?></span><span class="r-count"><?= $count ?></span>
          </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <?php if($totalPages > 1): ?>
  <div style="display:flex;justify-content:center;gap:0.75rem;margin-top:4rem;flex-wrap:wrap;">
    <?php if($page > 1): ?>
    <a href="?cat=<?= $cat ?>&page=<?= $page-1 ?>" class="btn btn-outline" style="padding:0.6rem 1.25rem;font-size:0.85rem;">← Sebelumnya</a>
    <?php endif; ?>
    <?php for($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
    <a href="?cat=<?= $cat ?>&page=<?= $i ?>" 
       style="width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:50%;<?= $i===$page?'background:var(--accent-1);color:white;':'background:var(--glass);color:var(--text-secondary);border:1px solid var(--glass-border);' ?>text-decoration:none;font-size:0.9rem;">
      <?= $i ?>
    </a>
    <?php endfor; ?>
    <?php if($page < $totalPages): ?>
    <a href="?cat=<?= $cat ?>&page=<?= $page+1 ?>" class="btn btn-outline" style="padding:0.6rem 1.25rem;font-size:0.85rem;">Selanjutnya →</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?php else: ?>
  <div style="text-align:center;padding:6rem 2rem;color:var(--text-muted);">
    <div style="font-size:5rem;margin-bottom:1.5rem;">📭</div>
    <h3 style="font-family:var(--font-display);font-size:1.5rem;margin-bottom:1rem;color:var(--text-secondary);">Belum Ada Foto</h3>
    <p>Admin belum mengupload foto untuk kategori ini.</p>
    <?php if($cat !== 'all'): ?>
    <a href="<?= BASE_URL ?>/public/gallery.php" class="btn btn-outline" style="margin-top:2rem;">Lihat Semua Foto</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>

<!-- Footer -->
<footer style="text-align:center;padding:4rem 2rem;border-top:1px solid var(--glass-border);">
  <a href="<?= BASE_URL ?>/public/index.php" style="font-family:var(--font-script);font-size:2rem;color:var(--accent-1);text-decoration:none;">Kenangan Kita</a>
  <p style="color:var(--text-muted);margin-top:1rem;font-size:0.85rem;">Made with ❤️ for our friendship</p>
</footer>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
  <button class="lightbox-close">✕</button>
  <div class="lightbox-content">
    <img id="lightbox-img" src="" alt="">
    <div class="lightbox-info">
      <h3 id="lightbox-title" style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:0.5rem;"></h3>
      <p id="lightbox-desc" style="color:var(--text-secondary);font-size:0.9rem;margin-bottom:0.5rem;"></p>
      <p id="lightbox-meta" style="color:var(--text-muted);font-size:0.8rem;"></p>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
</body>
</html>
