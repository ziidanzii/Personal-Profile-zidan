<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$ids = $_POST['ids'] ?? '';
$action = $_POST['action'] ?? '';

if ($ids && isset($db_available) && $db_available) {
    $id_array = array_map('intval', explode(',', $ids));
    $id_list = implode(',', $id_array);
    
    if ($action === 'delete') {
        // Hard delete (permanent)
        $stmt = $mysqli->prepare("DELETE FROM kontak WHERE id IN ($id_list) AND is_deleted = 1");
        $msg_success = count($id_array) . " pesan dihapus permanen.";
        $msg_fail = "Gagal menghapus pesan.";
    } else if ($action === 'restore') {
        // Restore from trash
        $stmt = $mysqli->prepare("UPDATE kontak SET is_deleted = 0, deleted_at = NULL WHERE id IN ($id_list) AND is_deleted = 1");
        $msg_success = count($id_array) . " pesan berhasil dipulihkan.";
        $msg_fail = "Gagal memulihkan pesan.";
    }
    
    if (isset($stmt) && $stmt) {
        if ($stmt->execute()) {
            $_SESSION['flash'] = $msg_success;
        } else {
            $_SESSION['flash'] = $msg_fail;
        }
        $stmt->close();
    } else {
        $_SESSION['flash'] = "Gagal memproses permintaan.";
    }
}

header("Location: sampah.php");
exit;
