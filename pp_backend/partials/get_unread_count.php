<?php
/**
 * Hitung jumlah pesan yang belum dibaca
 * File ini dapat di-include di header atau sidebar untuk menampilkan counter
 */

if (!function_exists('getUnreadContactCount')) {
    function getUnreadContactCount($mysqli) {
        $res = $mysqli->query("SELECT COUNT(*) as count FROM kontak WHERE is_read = 0 AND is_deleted = 0");
        if ($res) {
            $row = $res->fetch_assoc();
            return $row['count'] ?? 0;
        }
        return 0;
    }
}
?>
