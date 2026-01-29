<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// remove image if exists
$sel = $mysqli->prepare("SELECT gambar FROM blog WHERE id = ? LIMIT 1");
$sel->bind_param('i', $id);
$sel->execute();
$res = $sel->get_result();
$row = $res->fetch_assoc();
$sel->close();
if (!empty($row['gambar'])) {
    $p = __DIR__ . '/../../../public/img/blog/' . $row['gambar'];
    if (file_exists($p)) @unlink($p);
}

$stmt = $mysqli->prepare("DELETE FROM blog WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $_SESSION['flash'] = 'Blog berhasil dihapus.';
} else {
    $_SESSION['flash'] = 'Gagal menghapus: ' . $stmt->error;
}
$stmt->close();
header('Location: index.php'); exit;