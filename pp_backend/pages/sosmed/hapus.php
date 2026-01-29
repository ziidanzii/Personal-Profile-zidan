<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// fetch icon
$stmt = $mysqli->prepare("SELECT icon FROM sosmed WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

$stmt = $mysqli->prepare("DELETE FROM sosmed WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    if ($row && !empty($row['icon'])) {
        $path = __DIR__ . '/../../../pp_frontend/img/sosmed/' . basename($row['icon']);
        if (file_exists($path)) @unlink($path);
    }
    $_SESSION['flash'] = 'Sosmed berhasil dihapus.';
} else {
    $_SESSION['flash'] = 'Gagal menghapus: ' . $stmt->error;
}
$stmt->close();
header('Location: index.php'); exit;
?>