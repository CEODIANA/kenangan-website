<?php
// api/secret.php
require_once dirname(__FILE__) . '/../config.php';
header('Content-Type: application/json');

$recipient = sanitize($_POST['recipient'] ?? '');
$message = sanitize($_POST['message'] ?? '');
$passcode = sanitize($_POST['passcode'] ?? '');

if (!$recipient || !$message) {
    echo json_encode(['success' => false, 'error' => 'Data tidak lengkap']);
    exit;
}

$db = getDB();
$stmt = $db->prepare("INSERT INTO secret_messages (recipient, message, passcode) VALUES (?,?,?)");
$stmt->bind_param('sss', $recipient, $message, $passcode);

echo json_encode(['success' => $stmt->execute()]);
