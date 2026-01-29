<?php
// Simple MySQLi connection (edit credentials to match your environment)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'portofolio_pkl';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    $db_available = false;
    // Log connection error for debugging (not shown to users)
    error_log('DB connection failed: ' . $mysqli->connect_error);
} else {
    $db_available = true;
    $mysqli->set_charset('utf8mb4');
}
