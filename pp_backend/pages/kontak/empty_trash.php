<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

if (isset($db_available) && $db_available) {
    $stmt = $mysqli->prepare("DELETE FROM kontak WHERE is_deleted = 1");
    if ($stmt) {
        if ($stmt->execute()) {
            $_SESSION['flash'] = "Sampah berhasil dikosongkan.";
        } else {
            $_SESSION['flash'] = "Gagal mengosongkan sampah.";
        }
        $stmt->close();
    } else {
        $_SESSION['flash'] = "Gagal memproses permintaan.";
    }
}

header("Location: sampah.php");
exit;
