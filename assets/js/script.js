// ============================================
// MEMORY GALLERY - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Loading Screen ──
  const loadingScreen = document.getElementById('loading-screen');
  if (loadingScreen) {
    setTimeout(() => {
      loadingScreen.classList.add('hidden');
      document.body.style.overflow = '';
    }, 2500);
    document.body.style.overflow = 'hidden';
  }

  // ── Custom Cursor ──
  const cursor = document.querySelector('.cursor');
  const follower = document.querySelector('.cursor-follower');
  if (cursor && follower) {
    let mouseX = 0, mouseY = 0;
    let followerX = 0, followerY = 0;

    document.addEventListener('mousemove', e => {
      mouseX = e.clientX; mouseY = e.clientY;
      cursor.style.left = mouseX + 'px';
      cursor.style.top = mouseY + 'px';
    });

    function animateFollower() {
      followerX += (mouseX - followerX) * 0.12;
      followerY += (mouseY - followerY) * 0.12;
      follower.style.left = followerX + 'px';
      follower.style.top = followerY + 'px';
      requestAnimationFrame(animateFollower);
    }
    animateFollower();

    document.querySelectorAll('a, button, .gallery-item, .video-card, .reaction-btn').forEach(el => {
      el.addEventListener('mouseenter', () => follower.classList.add('hover'));
      el.addEventListener('mouseleave', () => follower.classList.remove('hover'));
    });
  }

  // ── Scroll Progress Bar ──
  const progressBar = document.querySelector('.scroll-progress');
  window.addEventListener('scroll', () => {
    if (progressBar) {
      const scrolled = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
      progressBar.style.width = scrolled + '%';
    }
  });

  // ── Scroll Reveal ──
  const reveals = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  reveals.forEach(el => revealObserver.observe(el));

  // ── Typing Animation ──
  const typingEl = document.querySelector('.typing-text');
  if (typingEl) {
    const words = [
      'Kebersamaan yang takkan terlupakan',
      'Momen-momen berharga bersama kalian',
      'Setiap kenangan adalah hadiah',
      'Teman terbaik, kenangan terbaik',
      'Bersama kita menulis cerita'
    ];
    let wordIndex = 0, charIndex = 0, isDeleting = false;

    function type() {
      const currentWord = words[wordIndex];
      if (isDeleting) {
        typingEl.textContent = currentWord.substring(0, charIndex - 1);
        charIndex--;
      } else {
        typingEl.textContent = currentWord.substring(0, charIndex + 1);
        charIndex++;
      }

      if (!isDeleting && charIndex === currentWord.length) {
        setTimeout(() => { isDeleting = true; }, 2000);
      } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        wordIndex = (wordIndex + 1) % words.length;
      }

      const speed = isDeleting ? 50 : 90;
      setTimeout(type, speed);
    }
    type();
  }

  // ── Navigation ──
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      hamburger.classList.toggle('open');
    });
    navLinks.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        navLinks.classList.remove('open');
        hamburger.classList.remove('open');
      });
    });
  }

  // ── Active Nav on Scroll ──
  const sections = document.querySelectorAll('section[id]');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(sec => {
      if (window.scrollY >= sec.offsetTop - 200) current = sec.id;
    });
    document.querySelectorAll('.nav-links a').forEach(a => {
      a.classList.remove('active');
      if (a.getAttribute('href') === '#' + current) a.classList.add('active');
    });
  });

  // ── Theme Toggle ──
  const themeBtn = document.getElementById('theme-toggle');
  if (themeBtn) {
    const saved = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', saved);
    themeBtn.textContent = saved === 'dark' ? '☀️' : '🌙';

    themeBtn.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme');
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      localStorage.setItem('theme', next);
      themeBtn.textContent = next === 'dark' ? '☀️' : '🌙';
    });
  }

  // ── Gallery Filters ──
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');
  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.filter;
      galleryItems.forEach(item => {
        if (cat === 'all' || item.dataset.category === cat) {
          item.style.display = '';
          item.style.animation = 'fadeInUp 0.5s ease';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  // ── Lightbox ──
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxTitle = document.getElementById('lightbox-title');
  const lightboxDesc = document.getElementById('lightbox-desc');
  const lightboxMeta = document.getElementById('lightbox-meta');

  document.querySelectorAll('.gallery-item[data-src]').forEach(item => {
    item.addEventListener('click', () => {
      if (!lightbox) return;
      lightboxImg.src = item.dataset.src;
      if (lightboxTitle) lightboxTitle.textContent = item.dataset.title || '';
      if (lightboxDesc) lightboxDesc.textContent = item.dataset.desc || '';
      if (lightboxMeta) lightboxMeta.textContent = [item.dataset.friend, item.dataset.location, item.dataset.date].filter(Boolean).join(' · ');
      lightbox.classList.add('active');
      document.body.style.overflow = 'hidden';
    });
  });

  function closeLightbox() {
    if (lightbox) {
      lightbox.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  document.querySelector('.lightbox-close')?.addEventListener('click', closeLightbox);
  lightbox?.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });

  // ── Quotes Carousel ──
  const slides = document.querySelectorAll('.quote-slide');
  const dots = document.querySelectorAll('.quote-dot');
  let currentSlide = 0;

  function showSlide(idx) {
    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));
    slides[idx]?.classList.add('active');
    dots[idx]?.classList.add('active');
    currentSlide = idx;
  }

  dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));

  if (slides.length > 0) {
    showSlide(0);
    setInterval(() => showSlide((currentSlide + 1) % slides.length), 5000);
  }

  // ── Countdown Timer ──
  const countdownEl = document.getElementById('countdown-date');
  if (countdownEl) {
    const targetDate = new Date(countdownEl.dataset.date);

    function updateCountdown() {
      const now = new Date();
      const diff = targetDate - now;
      if (diff <= 0) {
        document.getElementById('cd-days').textContent = '00';
        document.getElementById('cd-hours').textContent = '00';
        document.getElementById('cd-minutes').textContent = '00';
        document.getElementById('cd-seconds').textContent = '00';
        return;
      }
      const days = Math.floor(diff / 86400000);
      const hours = Math.floor((diff % 86400000) / 3600000);
      const mins = Math.floor((diff % 3600000) / 60000);
      const secs = Math.floor((diff % 60000) / 1000);
      document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
      document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
      document.getElementById('cd-minutes').textContent = String(mins).padStart(2, '0');
      document.getElementById('cd-seconds').textContent = String(secs).padStart(2, '0');
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
  }

  // ── Reactions ──
  document.querySelectorAll('.reaction-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const contentId = btn.dataset.id;
      const contentType = btn.dataset.type;
      const reaction = btn.dataset.reaction;

      try {
        const res = await fetch((window.BASE_URL||'') + '/api/reaction.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ content_id: contentId, content_type: contentType, reaction_type: reaction })
        });
        const data = await res.json();
        if (data.success) {
          btn.classList.toggle('active');
          const countEl = btn.querySelector('.r-count');
          if (countEl) countEl.textContent = data.count;
          showToast(btn.classList.contains('active') ? '❤️ Reaksi ditambahkan!' : 'Reaksi dihapus', 'success');
        }
      } catch (e) {
        // Fallback: toggle visually
        btn.classList.toggle('active');
      }
    });
  });

  // ── Guest Book Form ──
  const guestForm = document.getElementById('guestbook-form');
  if (guestForm) {
    guestForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = new FormData(guestForm);
      try {
        const res = await fetch((window.BASE_URL||'') + '/api/guestbook.php', { method: 'POST', body: data });
        const json = await res.json();
        if (json.success) {
          showToast('✉️ Pesan berhasil dikirim!', 'success');
          guestForm.reset();
          // Reload messages
          setTimeout(() => location.reload(), 1500);
        } else {
          showToast('❌ Gagal mengirim pesan', 'error');
        }
      } catch {
        showToast('❌ Terjadi kesalahan', 'error');
      }
    });
  }

  // ── Secret Message ──
  const secretForm = document.getElementById('secret-form');
  if (secretForm) {
    secretForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = new FormData(secretForm);
      try {
        const res = await fetch((window.BASE_URL||'') + '/api/secret.php', { method: 'POST', body: data });
        const json = await res.json();
        if (json.success) {
          showToast('🔐 Pesan rahasia terkirim!', 'success');
          secretForm.reset();
        } else {
          showToast('❌ Gagal mengirim', 'error');
        }
      } catch {
        showToast('❌ Terjadi kesalahan', 'error');
      }
    });
  }

  // ── Random Memory Generator ──
  const randomBtn = document.getElementById('random-memory-btn');
  if (randomBtn) {
    randomBtn.addEventListener('click', async () => {
      const card = document.getElementById('random-memory-card');
      if (!card) return;
      card.style.opacity = '0';
      card.style.transform = 'scale(0.95)';
      try {
        const res = await fetch((window.BASE_URL||'') + '/api/random_memory.php');
        const data = await res.json();
        setTimeout(() => {
          if (data.type === 'photo') {
            card.innerHTML = `
              <div class="memory-content-random">
                <img src="/uploads/photos/${data.filename}" style="max-width:300px;border-radius:12px;margin-bottom:1rem;">
                <h3>${data.title}</h3>
                <p>${data.description || 'Kenangan indah bersama kalian 💕'}</p>
              </div>`;
          } else {
            card.innerHTML = `
              <div class="memory-content-random">
                <div class="memory-emoji">✨</div>
                <h3>Belum ada kenangan</h3>
                <p>Tambahkan foto dan video dulu ya!</p>
              </div>`;
          }
          card.style.opacity = '1';
          card.style.transform = 'scale(1)';
          card.style.transition = 'all 0.4s ease';
        }, 300);
      } catch {
        card.style.opacity = '1';
        card.style.transform = 'scale(1)';
      }
    });
  }

  // ── Music Player ──
  const musicBtn = document.getElementById('music-btn');
  const audio = document.getElementById('bg-audio');
  const visualizer = document.querySelector('.music-visualizer');

  if (musicBtn && audio) {
    musicBtn.addEventListener('click', () => {
      if (audio.paused) {
        audio.play();
        musicBtn.textContent = '⏸';
        visualizer?.classList.add('playing');
      } else {
        audio.pause();
        musicBtn.textContent = '🎵';
        visualizer?.classList.remove('playing');
      }
    });
  }

  // ── Video Popup ──
  const videoModal = document.getElementById('video-modal');
  const videoPlayer = document.getElementById('video-player');

  document.querySelectorAll('.video-card[data-src]').forEach(card => {
    card.addEventListener('click', () => {
      if (!videoModal || !videoPlayer) return;
      videoPlayer.src = '/uploads/videos/' + card.dataset.src;
      videoModal.classList.add('active');
      videoPlayer.play();
      document.body.style.overflow = 'hidden';
    });
  });

  document.getElementById('close-video')?.addEventListener('click', () => {
    if (videoPlayer) { videoPlayer.pause(); videoPlayer.src = ''; }
    videoModal?.classList.remove('active');
    document.body.style.overflow = '';
  });

  // ── Parallax on Hero ──
  window.addEventListener('scroll', () => {
    const hero = document.querySelector('.hero');
    if (hero) {
      const scrolled = window.scrollY;
      hero.style.transform = `translateY(${scrolled * 0.3}px)`;
    }
  });

  // ── Photo Rain Effect ──
  const rainBtn = document.getElementById('rain-btn');
  const photoRain = document.querySelector('.photo-rain');
  if (rainBtn && photoRain) {
    let rainActive = false;
    rainBtn.addEventListener('click', () => {
      rainActive = !rainActive;
      photoRain.classList.toggle('active', rainActive);
    });
  }

  // ── Toast Utility ──
  window.showToast = function(msg, type = 'success') {
    const container = document.querySelector('.toast-container') || (() => {
      const c = document.createElement('div');
      c.className = 'toast-container';
      document.body.appendChild(c);
      return c;
    })();
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = msg;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3200);
  };

  // ── Smooth anchor scroll ──
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Slideshow Hero ──
  const slideshowImgs = document.querySelectorAll('.slideshow-item');
  if (slideshowImgs.length > 1) {
    let si = 0;
    setInterval(() => {
      slideshowImgs[si].classList.remove('active');
      si = (si + 1) % slideshowImgs.length;
      slideshowImgs[si].classList.add('active');
    }, 4000);
    slideshowImgs[0].classList.add('active');
  }

});
