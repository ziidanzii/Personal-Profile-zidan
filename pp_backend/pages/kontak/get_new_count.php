<?php
header('Content-Type: application/json');

include __DIR__ . '/../../partials/koneksi.php';

$count = 0;
if (isset($mysqli) && !$mysqli->connect_error) {
    $res = $mysqli->query("SELECT COUNT(*) AS jumlah FROM kontak WHERE is_read = 0 AND is_deleted = 0");
    if ($res) {
        $row = $res->fetch_assoc();
        $count = isset($row['jumlah']) ? (int)$row['jumlah'] : 0;
    }
}

echo json_encode(['count' => $count]);
