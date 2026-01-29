<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id && isset($db_available) && $db_available) {
    $stmt = $mysqli->prepare("UPDATE kontak SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = "Pesan berhasil dipulihkan.";
        } else {
            $_SESSION['flash'] = "Gagal memulihkan pesan.";
        }
        $stmt->close();
    } else {
        $_SESSION['flash'] = "Gagal memproses permintaan.";
    }
}

header("Location: sampah.php");
exit;
