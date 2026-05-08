<?php
// api/random_memory.php
require_once dirname(__FILE__) . '/../config.php';
header('Content-Type: application/json');

$db = getDB();
$photo = $db->query("SELECT * FROM photos ORDER BY RAND() LIMIT 1")->fetch_assoc();

if ($photo) {
    echo json_encode(['type' => 'photo', 'filename' => $photo['filename'], 'title' => $photo['title'], 'description' => $photo['description']]);
} else {
    echo json_encode(['type' => 'empty']);
}
