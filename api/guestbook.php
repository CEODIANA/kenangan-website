<?php
// api/guestbook.php
require_once dirname(__FILE__) . '/../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$name = sanitize($_POST['name'] ?? '');
$message = sanitize($_POST['message'] ?? '');
$avatar_color = sanitize($_POST['avatar_color'] ?? '#ff6b9d');

if (!$name || !$message) {
    echo json_encode(['success' => false, 'error' => 'Nama dan pesan wajib diisi']);
    exit;
}

$db = getDB();
$stmt = $db->prepare("INSERT INTO guestbook (name, message, avatar_color) VALUES (?,?,?)");
$stmt->bind_param('sss', $name, $message, $avatar_color);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Pesan berhasil disimpan!']);
} else {
    echo json_encode(['success' => false, 'error' => 'Gagal menyimpan pesan']);
}
