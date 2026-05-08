<?php
// api/reaction.php
require_once dirname(__FILE__) . '/../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$content_id = (int)($input['content_id'] ?? 0);
$content_type = sanitize($input['content_type'] ?? '');
$reaction_type = sanitize($input['reaction_type'] ?? '');
$session_id = session_id();

if (!$content_id || !in_array($content_type, ['photo','video']) || !in_array($reaction_type, ['love','funny','nostalgia','cool'])) {
    echo json_encode(['success' => false, 'error' => 'Data tidak valid']);
    exit;
}

$db = getDB();

// Check existing reaction
$stmt = $db->prepare("SELECT id FROM reactions WHERE content_type=? AND content_id=? AND reaction_type=? AND session_id=?");
$stmt->bind_param('siss', $content_type, $content_id, $reaction_type, $session_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    // Remove reaction
    $db->prepare("DELETE FROM reactions WHERE id=?")->execute([$existing['id']]);
    $removed = true;
} else {
    // Add reaction
    $stmt = $db->prepare("INSERT INTO reactions (content_type, content_id, reaction_type, session_id) VALUES (?,?,?,?)");
    $stmt->bind_param('siss', $content_type, $content_id, $reaction_type, $session_id);
    $stmt->execute();
    $removed = false;
}

// Get updated count
$stmt = $db->prepare("SELECT COUNT(*) as c FROM reactions WHERE content_type=? AND content_id=? AND reaction_type=?");
$stmt->bind_param('sis', $content_type, $content_id, $reaction_type);
$stmt->execute();
$count = $stmt->get_result()->fetch_assoc()['c'];

echo json_encode(['success' => true, 'count' => $count, 'removed' => $removed]);
