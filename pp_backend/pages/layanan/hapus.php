<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// Ambil data layanan untuk mendapatkan nama file icon
$stmt = $mysqli->prepare("SELECT icon FROM layanan WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if ($row) {
    // Hapus file gambar jika ada dan bukan Bootstrap Icon
    if (!empty($row['icon']) && !preg_match('/\\bbi\\b|\\bbi\-/i', $row['icon'])) {
        $file_path = __DIR__ . '/../../../public/img/layanan/' . $row['icon'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Hapus dari database
    $stmt = $mysqli->prepare("DELETE FROM layanan WHERE id = ?");
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        $_SESSION['flash'] = 'Layanan berhasil dihapus';
    } else {
        $_SESSION['flash'] = 'Gagal menghapus layanan: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $_SESSION['flash'] = 'Data tidak ditemukan';
}

header('Location: index.php');
exit;
?>