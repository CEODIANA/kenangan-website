-- ============================================
-- MEMORY GALLERY - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS memory_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE memory_gallery;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Photos table
CREATE TABLE IF NOT EXISTS photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    filename VARCHAR(255) NOT NULL,
    friend_name VARCHAR(100),
    location VARCHAR(255),
    story TEXT,
    category ENUM('nongkrong','sekolah','jalan-jalan','event','ulang-tahun','random','nostalgia') DEFAULT 'random',
    frame_style ENUM('polaroid','scrapbook','neon','vintage','glass') DEFAULT 'polaroid',
    is_favorite TINYINT(1) DEFAULT 0,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Videos table
CREATE TABLE IF NOT EXISTS videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    filename VARCHAR(255) NOT NULL,
    thumbnail VARCHAR(255),
    friend_name VARCHAR(100),
    location VARCHAR(255),
    filter_style ENUM('normal','vhs','retro','vintage','camcorder') DEFAULT 'normal',
    is_favorite TINYINT(1) DEFAULT 0,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reactions table
CREATE TABLE IF NOT EXISTS reactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_type ENUM('photo','video') NOT NULL,
    content_id INT NOT NULL,
    reaction_type ENUM('love','funny','nostalgia','cool') NOT NULL,
    session_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Guest book messages
CREATE TABLE IF NOT EXISTS guestbook (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    avatar_color VARCHAR(7) DEFAULT '#ff6b9d',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Quotes table
CREATE TABLE IF NOT EXISTS quotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quote_text TEXT NOT NULL,
    author VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Timeline events
CREATE TABLE IF NOT EXISTS timeline (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE,
    icon VARCHAR(10) DEFAULT '⭐',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Secret messages
CREATE TABLE IF NOT EXISTS secret_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    passcode VARCHAR(10),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reunion countdown
CREATE TABLE IF NOT EXISTS reunion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    reunion_date DATETIME,
    location VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- DEFAULT DATA
-- ============================================

-- Admin password will be set by setup.php
-- Run: localhost/kenangan/setup.php once after import

INSERT INTO quotes (quote_text, author) VALUES
('Teman sejati adalah mereka yang ada saat semua orang pergi.', 'Anonymous'),
('Kenangan indah tidak pernah benar-benar pergi, mereka hanya menunggu untuk diingat kembali.', 'Anonymous'),
('Persahabatan bukan soal siapa yang kamu kenal paling lama, tapi siapa yang datang dan tidak pernah pergi.', 'Anonymous'),
('Bersama kalian, setiap momen biasa menjadi luar biasa.', 'Anonymous');

INSERT INTO timeline (title, description, event_date, icon) VALUES
('Pertama Kali Bertemu', 'Awal dari sebuah persahabatan yang luar biasa', '2020-01-15', '🌟'),
('Nongkrong Pertama', 'Malam yang tidak terlupakan bersama semua orang', '2020-03-20', '☕'),
('Jalan-jalan ke Pantai', 'Petualangan seru di tepi laut', '2021-06-10', '🏖️'),
('Ulang Tahun Bersama', 'Perayaan yang penuh tawa dan kenangan', '2022-08-05', '🎂'),
('Event Seru', 'Momen yang tidak akan pernah dilupakan', '2023-12-31', '🎊');

INSERT INTO reunion (title, reunion_date, location, description) VALUES
('Reuni Besar 2025', '2025-12-31 19:00:00', 'Tempat Spesial Kita', 'Saatnya kita berkumpul kembali dan menciptakan kenangan baru!');

INSERT INTO guestbook (name, message, avatar_color) VALUES
('Rizky', 'Terima kasih atas semua kenangan indah ini! Kalian adalah bagian terbaik dari hidupku 💕', '#ff6b9d'),
('Anisa', 'Website ini bikin nangis haha, kangen banget sama kalian semua 😭❤️', '#4ecdc4'),
('Budi', 'Best memories ever! Kapan kita hangout lagi? 🔥', '#ffa500');
