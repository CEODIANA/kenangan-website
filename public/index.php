<?php
require_once '../config.php';
$db = getDB();

// Fetch latest photos
$photos = $db->query("SELECT * FROM photos ORDER BY upload_date DESC LIMIT 12")->fetch_all(MYSQLI_ASSOC);

// Fetch quotes
$quotes = $db->query("SELECT * FROM quotes ORDER BY RAND()")->fetch_all(MYSQLI_ASSOC);

// Fetch timeline
$timeline = $db->query("SELECT * FROM timeline ORDER BY event_date ASC")->fetch_all(MYSQLI_ASSOC);

// Fetch guestbook
$messages = $db->query("SELECT * FROM guestbook ORDER BY created_at DESC LIMIT 9")->fetch_all(MYSQLI_ASSOC);

// Fetch reunion
$reunion = $db->query("SELECT * FROM reunion LIMIT 1")->fetch_assoc();

// Fetch videos
$videos = $db->query("SELECT * FROM videos ORDER BY upload_date DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);

// Stats
$totalPhotos = $db->query("SELECT COUNT(*) as c FROM photos")->fetch_assoc()['c'];
$totalVideos = $db->query("SELECT COUNT(*) as c FROM videos")->fetch_assoc()['c'];
$totalMessages = $db->query("SELECT COUNT(*) as c FROM guestbook")->fetch_assoc()['c'];

$categories = ['all' => 'Semua', 'nongkrong' => '☕ Nongkrong', 'sekolah' => '📚 Sekolah', 'jalan-jalan' => '✈️ Jalan-jalan', 'event' => '🎉 Event', 'ulang-tahun' => '🎂 Ulang Tahun', 'random' => '😂 Random', 'nostalgia' => '💕 Nostalgia'];
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kenangan Kita — Galeri Persahabatan</title>
  <meta name="description" content="Galeri kenangan indah bersama sahabat-sahabat terbaik">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>

<!-- Scroll Progress -->
<div class="scroll-progress"></div>

<!-- Custom Cursor -->
<div class="cursor"></div>
<div class="cursor-follower"></div>

<!-- Loading Screen -->
<div id="loading-screen">
  <div class="loading-logo">Kenangan Kita</div>
  <div class="loading-bar"><div class="loading-bar-fill"></div></div>
  <div class="loading-text">Memuat kenangan indah...</div>
</div>

<!-- Live Background -->
<div class="live-bg">
  <div class="stars"></div>
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>

<!-- Photo Rain -->
<div class="photo-rain" id="photo-rain">
  <?php foreach(array_slice($photos, 0, 8) as $i => $p): ?>
  <img class="rain-photo" src="<?= PHOTO_URL ?><?= htmlspecialchars($p['filename']) ?>" 
       style="left:<?= ($i * 12 + 5) ?>%;animation-duration:<?= (6 + $i) ?>s;animation-delay:<?= ($i * 0.8) ?>s">
  <?php endforeach; ?>
</div>

<!-- Navigation -->
<nav>
  <a href="#home" class="nav-logo">Kenangan Kita</a>
  <ul class="nav-links">
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#timeline">Timeline</a></li>
    <li><a href="#gallery">Galeri</a></li>
    <li><a href="#videos">Video</a></li>
    <li><a href="#quotes">Quotes</a></li>
    <li><a href="#guestbook">Guest Book</a></li>
    <li><a href="#countdown">Reuni</a></li>
    <li><a href="#secret">Secret</a></li>
  </ul>
  <div class="nav-actions">
    <button class="btn-icon" id="theme-toggle" title="Toggle tema">☀️</button>
    <button class="btn-icon" id="rain-btn" title="Efek hujan foto">🌧️</button>
    <a href="<?= BASE_URL ?>/admin/login.php" class="btn-icon" title="Admin">⚙️</a>
  </div>
  <div class="hamburger">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ══════════ HERO SECTION ══════════ -->
<section class="hero" id="home">
  <!-- Floating photos -->
  <div class="floating-photos">
    <?php foreach(array_slice($photos, 0, 4) as $p): ?>
    <div class="float-photo">
      <img src="<?= PHOTO_URL ?><?= htmlspecialchars($p['filename']) ?>" alt="">
    </div>
    <?php endforeach; ?>
    <?php if(empty($photos)): ?>
    <div class="float-photo" style="background:linear-gradient(135deg,#ff6b9d,#c77dff);display:flex;align-items:center;justify-content:center;font-size:3rem;">📸</div>
    <div class="float-photo" style="background:linear-gradient(135deg,#f9a825,#ff6b9d);display:flex;align-items:center;justify-content:center;font-size:3rem;">💕</div>
    <div class="float-photo" style="background:linear-gradient(135deg,#00d2ff,#c77dff);display:flex;align-items:center;justify-content:center;font-size:3rem;">🎉</div>
    <div class="float-photo" style="background:linear-gradient(135deg,#c77dff,#f9a825);display:flex;align-items:center;justify-content:center;font-size:3rem;">✨</div>
    <?php endif; ?>
  </div>

  <div class="hero-eyebrow">✦ Galeri Persahabatan ✦</div>
  <h1 class="hero-title">
    <span class="gradient-text">Kenangan</span><br>
    <span class="italic">yang selalu</span><br>
    <span class="gradient-text">hidup</span>
  </h1>

  <div class="typing-container">
    <span class="typing-text"></span><span class="typing-cursor">|</span>
  </div>

  <p class="hero-subtitle">
    Setiap foto, setiap tawa, setiap momen — tersimpan di sini untuk selamanya. 
    Karena kenangan terbaik adalah yang kita buat bersama.
  </p>

  <div class="hero-cta">
    <a href="#gallery" class="btn btn-primary">📸 Lihat Galeri</a>
    <a href="#guestbook" class="btn btn-outline">✍️ Tulis Pesan</a>
  </div>

  <!-- Stats -->
  <div style="display:flex;gap:3rem;margin-top:4rem;flex-wrap:wrap;justify-content:center;">
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:2.5rem;font-weight:900;background:linear-gradient(135deg,var(--accent-1),var(--accent-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"><?= $totalPhotos ?>+</div>
      <div style="color:var(--text-muted);font-size:0.75rem;letter-spacing:0.1em;">FOTO KENANGAN</div>
    </div>
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:2.5rem;font-weight:900;background:linear-gradient(135deg,var(--accent-2),var(--accent-3));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"><?= $totalVideos ?>+</div>
      <div style="color:var(--text-muted);font-size:0.75rem;letter-spacing:0.1em;">VIDEO MEMORIES</div>
    </div>
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:2.5rem;font-weight:900;background:linear-gradient(135deg,var(--accent-3),var(--accent-1));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"><?= $totalMessages ?>+</div>
      <div style="color:var(--text-muted);font-size:0.75rem;letter-spacing:0.1em;">PESAN TEMAN</div>
    </div>
  </div>

  <!-- Scroll indicator -->
  <div style="position:absolute;bottom:2rem;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:0.5rem;color:var(--text-muted);font-size:0.7rem;letter-spacing:0.2em;text-transform:uppercase;">
    <span>Scroll</span>
    <div style="width:1px;height:40px;background:linear-gradient(to bottom,var(--accent-1),transparent);animation:pulse 2s infinite;"></div>
  </div>
</section>

<!-- ══════════ ABOUT ══════════ -->
<section id="about" style="padding:6rem 2rem;max-width:1200px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">tentang kita</span>
    <h2 class="section-title">Cerita <span style="color:var(--accent-1);font-style:italic;">Kita</span></h2>
    <p class="section-subtitle">Sebuah perjalanan persahabatan yang mengubah biasa menjadi luar biasa</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.5rem;">
    <?php
    $aboutCards = [
      ['🌟', 'Awal Pertemuan', 'Semua dimulai dari sebuah kesempatan sederhana yang mengubah hidup kita selamanya.'],
      ['💕', 'Tumbuh Bersama', 'Setiap hari ada tawa, ada cerita, ada kenangan yang kita ukir bersama-sama.'],
      ['🎯', 'Perjalanan Panjang', 'Dari hal-hal kecil hingga momen besar, kita selalu ada untuk satu sama lain.'],
      ['✨', 'Selamanya', 'Jarak dan waktu tak pernah memutus ikatan yang sudah terjalin begitu kuat.'],
    ];
    foreach($aboutCards as $card):
    ?>
    <div class="glass-card reveal" style="text-align:center;">
      <div style="font-size:3rem;margin-bottom:1rem;"><?= $card[0] ?></div>
      <h3 style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:0.75rem;"><?= $card[1] ?></h3>
      <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.7;"><?= $card[2] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════ TIMELINE ══════════ -->
<section id="timeline" style="padding:6rem 2rem;max-width:800px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">perjalanan kita</span>
    <h2 class="section-title">Timeline <span style="color:var(--accent-2);font-style:italic;">Memories</span></h2>
    <p class="section-subtitle">Setiap momen penting dalam perjalanan persahabatan kita</p>
  </div>
  <div class="timeline-container">
    <?php foreach($timeline as $item): ?>
    <div class="timeline-item reveal">
      <div class="timeline-dot"><?= htmlspecialchars($item['icon']) ?></div>
      <div class="timeline-date"><?= date('d F Y', strtotime($item['event_date'])) ?></div>
      <div class="timeline-content">
        <h3><?= htmlspecialchars($item['title']) ?></h3>
        <p><?= htmlspecialchars($item['description']) ?></p>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($timeline)): ?>
    <div class="timeline-item">
      <div class="timeline-dot">⭐</div>
      <div class="timeline-date">Hari Ini</div>
      <div class="timeline-content">
        <h3>Menunggu Kenangan Baru</h3>
        <p>Admin bisa menambahkan momen-momen penting dari dashboard.</p>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ══════════ PHOTO GALLERY ══════════ -->
<section id="gallery" style="padding:6rem 2rem;max-width:1300px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">foto kenangan</span>
    <h2 class="section-title">Galeri <span style="color:var(--accent-1);font-style:italic;">Foto</span></h2>
    <p class="section-subtitle">Kumpulan momen terbaik yang terabadikan selamanya</p>
  </div>

  <!-- Filters -->
  <div class="gallery-filters reveal">
    <?php foreach($categories as $key => $label): ?>
    <button class="filter-btn <?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= $key ?>">
      <?= $label ?>
    </button>
    <?php endforeach; ?>
  </div>

  <!-- Masonry Gallery -->
  <div class="masonry-gallery">
    <?php if(!empty($photos)): ?>
      <?php foreach($photos as $i => $photo): ?>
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
          </div>
          <div class="reactions" style="margin-top:0.75rem;">
            <?php
            $reactions = [
              'love' => ['❤️', 'Love'],
              'funny' => ['😂', 'Lucu'],
              'nostalgia' => ['😭', 'Nostalgia'],
              'cool' => ['🔥', 'Keren'],
            ];
            foreach($reactions as $rKey => $rVal):
              $count = $db->query("SELECT COUNT(*) as c FROM reactions WHERE content_type='photo' AND content_id={$photo['id']} AND reaction_type='$rKey'")->fetch_assoc()['c'];
            ?>
            <button class="reaction-btn" data-id="<?= $photo['id'] ?>" data-type="photo" data-reaction="<?= $rKey ?>">
              <span><?= $rVal[0] ?></span>
              <span class="r-count"><?= $count ?></span>
            </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="grid-column:1/-1;text-align:center;padding:4rem;color:var(--text-muted);">
        <div style="font-size:4rem;margin-bottom:1rem;">📸</div>
        <p>Belum ada foto. Admin bisa mengupload dari <a href="<?= BASE_URL ?>/admin/login.php" style="color:var(--accent-1);">Dashboard</a>.</p>
      </div>
    <?php endif; ?>
  </div>

  <div style="text-align:center;margin-top:3rem;">
    <a href="<?= BASE_URL ?>/public/gallery.php" class="btn btn-outline">Lihat Semua Foto →</a>
  </div>
</section>

<!-- ══════════ VIDEO MEMORIES ══════════ -->
<section id="videos" style="padding:6rem 2rem;max-width:1200px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">video kenangan</span>
    <h2 class="section-title">Video <span style="color:var(--accent-3);font-style:italic;">Cinematic</span></h2>
    <p class="section-subtitle">Momen-momen hidup yang terekam dalam setiap frame</p>
  </div>
  <div class="video-grid">
    <?php if(!empty($videos)): ?>
      <?php foreach($videos as $video): ?>
      <div class="video-card <?= $video['filter_style'] !== 'normal' ? 'filter-'.$video['filter_style'] : '' ?>"
           data-src="<?= htmlspecialchars($video['filename']) ?>">
        <?php if($video['thumbnail']): ?>
        <img class="video-thumbnail" src="<?= PHOTO_URL ?><?= htmlspecialchars($video['thumbnail']) ?>" alt="">
        <?php else: ?>
        <div class="video-thumbnail" style="background:linear-gradient(135deg,var(--accent-1),var(--accent-2));display:flex;align-items:center;justify-content:center;font-size:3rem;">🎬</div>
        <?php endif; ?>
        <div class="video-play-btn">▶</div>
        <div class="video-info">
          <h3><?= htmlspecialchars($video['title']) ?></h3>
          <p><?= htmlspecialchars($video['description'] ?? '') ?></p>
          <?php if($video['friend_name']): ?>
          <p style="margin-top:0.5rem;color:var(--accent-2);font-size:0.8rem;">👤 <?= htmlspecialchars($video['friend_name']) ?></p>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <?php
      $demoVideos = [
        ['🎬', 'Nongkrong Seru', 'Momen terbaik saat kita ngumpul bareng'],
        ['🎥', 'Trip ke Pantai', 'Petualangan seru di tepi laut biru'],
        ['📹', 'Ulang Tahun', 'Perayaan penuh tawa dan canda'],
      ];
      foreach($demoVideos as $dv):
      ?>
      <div class="video-card" style="cursor:default;">
        <div class="video-thumbnail" style="background:linear-gradient(135deg,var(--bg-mid),var(--glass));display:flex;align-items:center;justify-content:center;font-size:3rem;"><?= $dv[0] ?></div>
        <div class="video-info">
          <h3><?= $dv[1] ?></h3>
          <p style="color:var(--text-muted);"><?= $dv[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<!-- ══════════ QUOTES ══════════ -->
<section id="quotes" style="padding:6rem 2rem;max-width:800px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">kata-kata indah</span>
    <h2 class="section-title">Quotes <span style="color:var(--accent-2);font-style:italic;">Persahabatan</span></h2>
  </div>
  <div class="glass-card reveal" style="position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,107,157,0.05),rgba(199,125,255,0.05));pointer-events:none;"></div>
    <div class="quotes-carousel">
      <?php
      $defaultQuotes = [
        ['Teman sejati adalah mereka yang ada saat semua orang pergi.', 'Anonymous'],
        ['Kenangan indah tidak pernah benar-benar pergi.', 'Anonymous'],
        ['Bersama kalian, setiap momen biasa menjadi luar biasa.', 'Anonymous'],
      ];
      $allQuotes = !empty($quotes) ? $quotes : array_map(fn($q) => ['quote_text' => $q[0], 'author' => $q[1]], $defaultQuotes);
      foreach($allQuotes as $q):
      ?>
      <div class="quote-slide">
        <div class="quote-text"><?= htmlspecialchars($q['quote_text']) ?></div>
        <div class="quote-author">— <?= htmlspecialchars($q['author'] ?? 'Anonymous') ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="quote-dots">
      <?php for($i = 0; $i < count($allQuotes); $i++): ?>
      <div class="quote-dot <?= $i === 0 ? 'active' : '' ?>"></div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ══════════ RANDOM MEMORY ══════════ -->
<section style="padding:4rem 2rem;max-width:700px;margin:0 auto;text-align:center;">
  <div class="section-header reveal">
    <span class="section-eyebrow">kejutan</span>
    <h2 class="section-title">Random <span style="color:var(--accent-3);font-style:italic;">Memory</span></h2>
    <p class="section-subtitle">Klik tombol di bawah untuk melihat kenangan acak!</p>
  </div>
  <div class="memory-card-random reveal" id="random-memory-card">
    <div class="memory-content-random">
      <div class="memory-emoji">🎲</div>
      <h3>Kejutkan Aku!</h3>
      <p style="color:var(--text-secondary);">Klik tombol di bawah untuk membuka kenangan acak yang mungkin sudah lama terlupakan.</p>
    </div>
  </div>
  <button class="btn btn-primary" id="random-memory-btn">✨ Tampilkan Kenangan Acak</button>
</section>

<!-- ══════════ GUEST BOOK ══════════ -->
<section id="guestbook" style="padding:6rem 2rem;max-width:1100px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">buku tamu</span>
    <h2 class="section-title">Guest <span style="color:var(--accent-1);font-style:italic;">Book</span></h2>
    <p class="section-subtitle">Tinggalkan pesan untuk kenangan yang abadi</p>
  </div>

  <div class="guestbook-form reveal">
    <h3 style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:1.5rem;">✍️ Tulis Pesanmu</h3>
    <form id="guestbook-form">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div class="form-group">
          <label class="form-label">Namamu</label>
          <input type="text" name="name" class="form-input" placeholder="Siapa kamu?" required>
        </div>
        <div class="form-group">
          <label class="form-label">Warna Avatar</label>
          <input type="color" name="avatar_color" class="form-input" value="#ff6b9d" style="height:50px;padding:0.5rem;">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Pesanmu</label>
        <textarea name="message" class="form-textarea" rows="4" placeholder="Tuliskan apa yang kamu rasakan..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">💌 Kirim Pesan</button>
    </form>
  </div>

  <div class="messages-grid">
    <?php foreach($messages as $msg): ?>
    <div class="message-card reveal">
      <div class="message-avatar" style="background:<?= htmlspecialchars($msg['avatar_color']) ?>">
        <?= strtoupper(substr($msg['name'], 0, 1)) ?>
      </div>
      <div class="message-name"><?= htmlspecialchars($msg['name']) ?></div>
      <div class="message-time"><?= timeAgo($msg['created_at']) ?></div>
      <div class="message-text"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══════════ COUNTDOWN ══════════ -->
<section id="countdown" style="padding:6rem 2rem;max-width:800px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">coming soon</span>
    <h2 class="section-title">Menuju <span style="color:var(--accent-1);font-style:italic;">Reuni</span></h2>
  </div>
  <?php if($reunion): ?>
  <div class="countdown-container reveal" id="countdown-date" data-date="<?= htmlspecialchars($reunion['reunion_date']) ?>">
    <div class="countdown-title"><?= htmlspecialchars($reunion['title']) ?></div>
    <div class="countdown-location">📍 <?= htmlspecialchars($reunion['location']) ?></div>
    <?php if($reunion['description']): ?>
    <p style="color:var(--text-secondary);margin-bottom:2rem;font-size:0.95rem;"><?= htmlspecialchars($reunion['description']) ?></p>
    <?php endif; ?>
    <div class="countdown-grid">
      <div class="countdown-unit">
        <div class="countdown-number" id="cd-days">00</div>
        <div class="countdown-label">Hari</div>
      </div>
      <div class="countdown-unit">
        <div class="countdown-number" id="cd-hours">00</div>
        <div class="countdown-label">Jam</div>
      </div>
      <div class="countdown-unit">
        <div class="countdown-number" id="cd-minutes">00</div>
        <div class="countdown-label">Menit</div>
      </div>
      <div class="countdown-unit">
        <div class="countdown-number" id="cd-seconds">00</div>
        <div class="countdown-label">Detik</div>
      </div>
    </div>
  </div>
  <?php else: ?>
  <div style="text-align:center;color:var(--text-muted);">Admin belum menetapkan tanggal reuni.</div>
  <?php endif; ?>
</section>

<!-- ══════════ SECRET MESSAGE ══════════ -->
<section id="secret" style="padding:6rem 2rem;max-width:600px;margin:0 auto;">
  <div class="section-header reveal">
    <span class="section-eyebrow">rahasia kecil</span>
    <h2 class="section-title">Secret <span style="color:var(--accent-2);font-style:italic;">Message</span></h2>
    <p class="section-subtitle">Kirim pesan rahasia untuk seseorang yang spesial</p>
  </div>
  <div class="secret-form reveal">
    <div class="secret-icon">🔐</div>
    <form id="secret-form">
      <div class="form-group">
        <label class="form-label">Untuk Siapa?</label>
        <input type="text" name="recipient" class="form-input" placeholder="Nama penerima..." required>
      </div>
      <div class="form-group">
        <label class="form-label">Pesan Rahasiamu</label>
        <textarea name="message" class="form-textarea" rows="4" placeholder="Tuliskan pesan yang hanya dia yang tahu..." required></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Kode Rahasia (opsional)</label>
        <input type="text" name="passcode" class="form-input" placeholder="Kode untuk membuka pesan..." maxlength="10">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">🔐 Kirim Pesan Rahasia</button>
    </form>
  </div>
</section>

<!-- ══════════ FOOTER ══════════ -->
<footer>
  <div class="footer-title">Kenangan Kita</div>
  <p class="footer-quote">
    "Waktu mungkin berlalu, tempat mungkin berubah, tapi kenangan bersama kalian 
    akan selalu menjadi bagian terbaik dari cerita hidupku."
  </p>
  <div class="footer-links">
    <a href="#home">Home</a>
    <a href="#gallery">Galeri</a>
    <a href="#videos">Video</a>
    <a href="#guestbook">Guest Book</a>
    <a href="#countdown">Reuni</a>
    <a href="<?= BASE_URL ?>/admin/login.php">Admin</a>
  </div>
  <div class="footer-credit">Made with ❤️ for our friendship · <?= date('Y') ?></div>
</footer>

<!-- ══════════ LIGHTBOX ══════════ -->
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

<!-- ══════════ VIDEO MODAL ══════════ -->
<div class="lightbox" id="video-modal">
  <button id="close-video" class="lightbox-close">✕</button>
  <div class="lightbox-content">
    <video id="video-player" controls style="max-width:90vw;max-height:80vh;border-radius:var(--radius);"></video>
  </div>
</div>

<!-- ══════════ MUSIC PLAYER ══════════ -->
<div class="music-player">
  <div class="music-visualizer">
    <div class="music-bar"></div>
    <div class="music-bar"></div>
    <div class="music-bar"></div>
    <div class="music-bar"></div>
    <div class="music-bar"></div>
  </div>
  <button class="music-btn" id="music-btn" title="Play/Pause musik">🎵</button>
</div>

<!-- Audio (tambahkan file musik ke /assets/) -->
<audio id="bg-audio" loop preload="none">
  <source src="<?= BASE_URL ?>/assets/music/background.mp3" type="audio/mpeg">
</audio>

<!-- Toast Container -->
<div class="toast-container"></div>

<script>
  // Expose server BASE_URL to JavaScript
  window.BASE_URL = '<?= BASE_URL ?>';
</script>
<script src="<?= BASE_URL ?>/assets/js/script.js"></script>
</body>
</html>
