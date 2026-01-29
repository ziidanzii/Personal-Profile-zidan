<?php
require_once __DIR__ . '/../../partials/koneksi.php';

if (isset($db_available) && $db_available) {
    $mysqli->query("UPDATE kontak SET is_read = 1 WHERE is_read = 0 AND is_deleted = 0");
}

echo json_encode(['status' => 'ok']);
