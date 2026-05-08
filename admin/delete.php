<?php
// delete.php
require_once '../config.php';
requireAdmin();
$db = getDB();

$type = sanitize($_GET['type'] ?? '');
$id = (int)($_GET['id'] ?? 0);

if (!$id || !in_array($type, ['photo','video','quote','timeline','guestbook','secret'])) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

switch($type) {
    case 'photo':
        $row = $db->query("SELECT filename FROM photos WHERE id=$id")->fetch_assoc();
        if ($row) {
            @unlink(PHOTO_DIR . $row['filename']);
            $db->query("DELETE FROM photos WHERE id=$id");
            $db->query("DELETE FROM reactions WHERE content_type='photo' AND content_id=$id");
        }
        header('Location: ' . BASE_URL . '/admin/manage_photos.php?deleted=1');
        break;
    case 'video':
        $row = $db->query("SELECT filename FROM videos WHERE id=$id")->fetch_assoc();
        if ($row) {
            @unlink(VIDEO_DIR . $row['filename']);
            $db->query("DELETE FROM videos WHERE id=$id");
        }
        header('Location: ' . BASE_URL . '/admin/manage_videos.php?deleted=1');
        break;
    case 'quote':
        $db->query("DELETE FROM quotes WHERE id=$id");
        header('Location: ' . BASE_URL . '/admin/manage_quotes.php?deleted=1');
        break;
    case 'timeline':
        $db->query("DELETE FROM timeline WHERE id=$id");
        header('Location: ' . BASE_URL . '/admin/manage_timeline.php?deleted=1');
        break;
    case 'guestbook':
        $db->query("DELETE FROM guestbook WHERE id=$id");
        header('Location: ' . BASE_URL . '/admin/manage_guestbook.php?deleted=1');
        break;
    case 'secret':
        $db->query("DELETE FROM secret_messages WHERE id=$id");
        header('Location: ' . BASE_URL . '/admin/manage_secrets.php?deleted=1');
        break;
}
exit;
