<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// fetch gambar
$stmt = $mysqli->prepare("SELECT gambar FROM proyek WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

$stmt = $mysqli->prepare("DELETE FROM proyek WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    // delete file
    if ($row && !empty($row['gambar'])) {
        $path = __DIR__ . '/../../../public/img/proyek/' . basename($row['gambar']);
        if (file_exists($path)) @unlink($path);
    }
    $_SESSION['flash'] = 'Proyek berhasil dihapus.';
} else {
    $_SESSION['flash'] = 'Gagal menghapus: ' . $stmt->error;
}
$stmt->close();
header('Location: index.php'); exit;
?>