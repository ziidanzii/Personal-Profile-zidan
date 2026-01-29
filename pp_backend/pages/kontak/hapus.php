<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$force_delete = isset($_GET['force']) && (int) $_GET['force'] === 1;
// Safe redirect target within this module
$redirect = $_GET['redirect'] ?? 'index.php';
$allowed_redirects = ['index.php', 'sampah.php'];
if (!in_array($redirect, $allowed_redirects, true)) {
    $redirect = 'index.php';
}

if ($id) {
    if ($force_delete) {
        // Hard delete when explicitly requested
        $stmt = $mysqli->prepare("DELETE FROM kontak WHERE id = ?");
        $msg_success = "Pesan dihapus permanen.";
        $msg_fail = "Gagal menghapus pesan permanen.";
    } else {
        // Soft delete: move to trash
        $stmt = $mysqli->prepare("UPDATE kontak SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
        $msg_success = "Pesan dipindahkan ke sampah.";
        $msg_fail = "Gagal memindahkan ke sampah.";
    }

    if ($stmt) {
        $stmt->bind_param("i", $id);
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

header("Location: " . $redirect);
exit;