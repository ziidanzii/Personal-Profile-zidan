<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $mysqli->prepare("DELETE FROM riwayat WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $_SESSION['flash'] = 'Riwayat berhasil dihapus.';
} else {
    $_SESSION['flash'] = 'Gagal menghapus: ' . $stmt->error;
}
$stmt->close();
header('Location: index.php'); exit;
?>