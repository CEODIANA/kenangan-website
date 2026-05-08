# 🎭 Kenangan Kita — Galeri Persahabatan
### Website Kenangan Modern, Aesthetic & Emosional

---

## ✨ Fitur Utama

| Fitur | Status |
|-------|--------|
| 🏠 Homepage cinematic & hero section | ✅ |
| 📸 Galeri foto masonry + filter kategori | ✅ |
| 🖼️ 5 gaya bingkai foto (Polaroid, Neon, Vintage, dll) | ✅ |
| ❤️ Sistem reaksi per foto/video | ✅ |
| 🎬 Galeri video dengan filter VHS/Retro/Vintage | ✅ |
| 💬 Quotes persahabatan carousel | ✅ |
| 📅 Timeline perjalanan pertemanan | ✅ |
| ✉️ Guest Book / Buku Tamu | ✅ |
| 🔐 Secret Message | ✅ |
| ⏰ Countdown Reuni | ✅ |
| 🎲 Random Memory Generator | ✅ |
| 🌧️ Efek Hujan Foto | ✅ |
| 🎵 Music Player | ✅ |
| 🌙 Dark/Light Mode | ✅ |
| ✨ Cursor efek kustom | ✅ |
| 📱 Responsive mobile & desktop | ✅ |
| 🔐 Admin Dashboard lengkap | ✅ |
| 📸 Upload foto multi-file + drag & drop | ✅ |
| 🎬 Upload video | ✅ |
| ✏️ Edit & hapus konten | ✅ |

---

## ⚙️ Cara Instalasi

### 1. Persyaratan
- **PHP** 7.4 atau lebih baru
- **MySQL** 5.7 atau lebih baru
- **Web Server**: Apache (dengan mod_rewrite) atau Nginx
- Disarankan: **XAMPP**, **WAMP**, atau **Laragon** untuk lokal

### 2. Setup Database
```sql
-- Buka phpMyAdmin atau MySQL CLI
-- Import file database:
mysql -u root -p < database/memory.sql
```

Atau buka phpMyAdmin → Import → pilih file `database/memory.sql`

### 3. Konfigurasi Database
Edit file `config.php`:
```php
define('DB_HOST', 'localhost');    // Host database
define('DB_USER', 'root');        // Username MySQL
define('DB_PASS', '');            // Password MySQL
define('DB_NAME', 'memory_gallery'); // Nama database
```

### 4. Upload ke Server / XAMPP
Letakkan folder `kenangan/` di:
- **XAMPP**: `C:\xampp\htdocs\kenangan\`
- **WAMP**: `C:\wamp\www\kenangan\`
- **Linux**: `/var/www/html/kenangan/`

### 5. Atur Izin Folder Upload
```bash
chmod -R 755 uploads/
chmod -R 755 uploads/photos/
chmod -R 755 uploads/videos/
```

### 6. Akses Website
- **Website Utama**: `http://localhost/kenangan/public/`
- **Admin Panel**: `http://localhost/kenangan/admin/login.php`

---

## 🔐 Login Admin Default

| Username | Password |
|----------|----------|
| `admin` | `admin123` |

> ⚠️ **Segera ganti password setelah login pertama!**

Untuk mengubah password, jalankan di MySQL:
```sql
UPDATE admins SET password = '$2y$10$...' WHERE username = 'admin';
```

---

## 📁 Struktur Folder

```
kenangan/
├── 📄 config.php              ← Konfigurasi database
├── 📄 .htaccess               ← Konfigurasi Apache
├── 📁 public/                 ← Halaman publik
│   ├── index.php              ← Homepage utama
│   └── gallery.php            ← Halaman galeri penuh
├── 📁 admin/                  ← Panel admin
│   ├── login.php              ← Login admin
│   ├── dashboard.php          ← Dashboard utama
│   ├── upload.php             ← Upload foto
│   ├── upload_video.php       ← Upload video
│   ├── edit.php               ← Edit konten
│   ├── delete.php             ← Hapus konten
│   ├── manage_photos.php      ← Kelola foto
│   ├── manage_videos.php      ← Kelola video
│   ├── manage_quotes.php      ← Kelola quotes
│   ├── manage_timeline.php    ← Kelola timeline
│   ├── manage_guestbook.php   ← Kelola guest book
│   ├── manage_secrets.php     ← Kelola pesan rahasia
│   ├── manage_reunion.php     ← Pengaturan reuni
│   └── logout.php             ← Logout
├── 📁 api/                    ← API endpoints
│   ├── guestbook.php          ← API kirim pesan
│   ├── reaction.php           ← API reaksi foto
│   ├── secret.php             ← API pesan rahasia
│   └── random_memory.php      ← API kenangan acak
├── 📁 assets/
│   ├── 📁 css/
│   │   └── style.css          ← Stylesheet utama
│   ├── 📁 js/
│   │   └── script.js          ← JavaScript utama
│   └── 📁 music/
│       └── background.mp3     ← (Tambahkan sendiri)
├── 📁 uploads/
│   ├── 📁 photos/             ← Foto yang diupload
│   └── 📁 videos/             ← Video yang diupload
└── 📁 database/
    └── memory.sql             ← Schema database
```

---

## 🎨 Cara Penggunaan

### Menambah Foto
1. Login ke Admin Panel
2. Klik **"Upload Foto"**
3. Drag & drop atau pilih foto (bisa multi-file)
4. Isi judul, deskripsi, kategori, nama teman, lokasi
5. Pilih gaya bingkai (Polaroid/Neon/Vintage/dll)
6. Klik **"Upload Foto Sekarang"**

### Menambah Video
1. Login ke Admin Panel
2. Klik **"Upload Video"**
3. Pilih file video (MP4, WEBM, MOV, AVI)
4. Isi informasi video
5. Pilih filter (Normal/VHS/Retro/Vintage/Camcorder)
6. Klik **"Upload Video Sekarang"**

### Menambah Musik Background
1. Siapkan file musik format `.mp3`
2. Upload ke folder `/assets/music/background.mp3`
3. Pengunjung bisa toggle musik dengan tombol 🎵

### Setup Countdown Reuni
1. Login Admin → **"Pengaturan Reuni"**
2. Masukkan judul, tanggal & waktu, lokasi
3. Simpan → otomatis muncul di website

---

## 🎨 Kustomisasi Tampilan

### Mengubah Warna Utama
Edit variabel di `assets/css/style.css`:
```css
:root {
  --accent-1: #ff6b9d;   /* Warna pink utama */
  --accent-2: #c77dff;   /* Warna ungu */
  --accent-3: #f9a825;   /* Warna emas */
  --accent-4: #00d2ff;   /* Warna biru */
}
```

### Mengubah Font
Ganti di bagian `@import` di `style.css`, lalu update variabel:
```css
--font-display: 'Playfair Display', serif;
--font-body: 'DM Sans', sans-serif;
--font-script: 'Sacramento', cursive;
```

---

## 🛡️ Keamanan

- ✅ Password admin di-hash dengan bcrypt
- ✅ Session-based authentication
- ✅ Input sanitization di semua form
- ✅ Prepared statements untuk SQL
- ✅ File type validation saat upload
- ✅ Direct PHP execution disabled di folder uploads

---

## 📞 Troubleshooting

**Upload tidak berhasil?**
- Cek izin folder `uploads/` (harus writable: chmod 755)
- Cek limit upload di `php.ini`: `upload_max_filesize` dan `post_max_size`

**Database error?**
- Pastikan MySQL berjalan
- Cek konfigurasi di `config.php`
- Pastikan database sudah di-import

**Halaman tidak ditemukan?**
- Aktifkan `mod_rewrite` di Apache
- Pastikan `.htaccess` di-allow

---

*Made with ❤️ — Untuk semua kenangan indah bersama sahabat*
