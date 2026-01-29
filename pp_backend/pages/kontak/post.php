<?php
// Public endpoint to receive contact form submissions from frontend
// Accepts POST fields: name/nama, email, subject/judul, message/pesan
// Returns JSON for AJAX requests, otherwise redirects back to referrer with ?sent=1#kontak

include __DIR__ . '/../../partials/koneksi.php';

// Simple helper for JSON response
function json_response($code, $payload) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_response(405, ['success' => false, 'message' => 'Method Not Allowed']);
    }
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$nama     = trim($_POST['name'] ?? $_POST['nama'] ?? '');
$email    = trim($_POST['email'] ?? '');
$telepon  = trim($_POST['telepon'] ?? $_POST['phone'] ?? '');
$judul    = trim($_POST['subject'] ?? $_POST['judul'] ?? 'Pesan dari website');
$pesan    = trim($_POST['message'] ?? $_POST['pesan'] ?? '');

$errors = [];
if (!$nama) $errors[] = 'Nama wajib diisi.';
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
if (!$telepon) {
    $errors[] = 'Nomor telepon wajib diisi.';
} elseif (!preg_match('/^[0-9+\-\s().]{8,20}$/', $telepon)) {
    $errors[] = 'Nomor telepon tidak valid.';
}
if (!$pesan) $errors[] = 'Pesan tidak boleh kosong.';

if (!empty($errors)) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_response(422, ['success' => false, 'errors' => $errors]);
    }
    // Redirect back with errors (simple approach)
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $sep = (parse_url($ref, PHP_URL_QUERY) ? '&' : '?');
    header('Location: ' . $ref . $sep . 'sent=0#kontak');
    exit;
}

if (!isset($db_available) || !$db_available) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_response(500, ['success' => false, 'message' => 'Database unavailable']);
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $sep = (parse_url($ref, PHP_URL_QUERY) ? '&' : '?');
    header('Location: ' . $ref . $sep . 'sent=0#kontak');
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO kontak (nama, email, telepon, judul, pesan) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_response(500, ['success' => false, 'message' => 'Prepare failed', 'error' => $mysqli->error]);
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $sep = (parse_url($ref, PHP_URL_QUERY) ? '&' : '?');
    header('Location: ' . $ref . $sep . 'sent=0#kontak');
    exit;
}

$stmt->bind_param('sssss', $nama, $email, $telepon, $judul, $pesan);
$ok = $stmt->execute();

if ($ok) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_response(200, ['success' => true, 'message' => 'Pesan terkirim']);
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $sep = (parse_url($ref, PHP_URL_QUERY) ? '&' : '?');
    header('Location: ' . $ref . $sep . 'sent=1#kontak');
    exit;
} else {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        json_response(500, ['success' => false, 'message' => 'Gagal simpan', 'error' => $stmt->error]);
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $sep = (parse_url($ref, PHP_URL_QUERY) ? '&' : '?');
    header('Location: ' . $ref . $sep . 'sent=0#kontak');
    exit;
}
