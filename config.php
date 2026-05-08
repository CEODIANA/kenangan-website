<?php
// ============================================
// DATABASE CONFIGURATION
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'memory_gallery');

// ── Auto-detect base path (works in any subfolder) ──
// e.g. localhost/kenangan-website/kenangan → BASE_PATH = /kenangan-website/kenangan
$scriptDir   = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));
$docRoot     = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$currentPath = str_replace($docRoot, '', $scriptDir);

// Walk up until we find config.php (= project root)
$configDir = str_replace('\\', '/', dirname(__FILE__));
$BASE_DIR  = $configDir; // Absolute filesystem path to project root
$BASE_URL  = str_replace($docRoot, '', $configDir); // e.g. /kenangan-website/kenangan

define('BASE_DIR', rtrim($BASE_DIR, '/'));
define('BASE_URL', rtrim($BASE_URL, '/'));   // e.g. /kenangan-website/kenangan

// Upload directories (filesystem)
define('UPLOAD_DIR', BASE_DIR . '/uploads/');
define('PHOTO_DIR',  BASE_DIR . '/uploads/photos/');
define('VIDEO_DIR',  BASE_DIR . '/uploads/videos/');

// Upload URL paths (for <img src="...">)
define('UPLOAD_URL', BASE_URL . '/uploads/');
define('PHOTO_URL',  BASE_URL . '/uploads/photos/');
define('VIDEO_URL',  BASE_URL . '/uploads/videos/');

// Allowed file types
define('ALLOWED_IMAGES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_VIDEOS', ['mp4', 'webm', 'mov', 'avi']);

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('<h2 style="font-family:sans-serif;color:red;padding:2rem">❌ Database Error: ' . $conn->connect_error . '<br><small>Pastikan MySQL aktif dan database sudah di-import.</small></h2>');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Redirect if not admin
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

function sanitize($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Baru saja';
    if ($diff < 3600) return floor($diff/60) . ' menit lalu';
    if ($diff < 86400) return floor($diff/3600) . ' jam lalu';
    if ($diff < 2592000) return floor($diff/86400) . ' hari lalu';
    return date('d M Y', $time);
}

// Ensure upload folders exist
foreach ([UPLOAD_DIR, PHOTO_DIR, VIDEO_DIR] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}
?>
