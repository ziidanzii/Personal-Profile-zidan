<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// timeout 5 menit
$timeout_duration = 300;

/**
 * Cek apakah admin sudah login
 */
function is_logged_in()
{
    return isset($_SESSION['admin_id']);
}

/**
 * Logout dan redirect ke login
 */
function logout_and_redirect($timeout = false)
{
    session_unset();
    session_destroy();

    $url = '/pkl/pp/pp_backend/pages/login.php';
    if ($timeout) {
        $url .= '?timeout=1';
    }

    header("Location: $url");
    exit;
}

/**
 * Wajib login + cek timeout
 */
function require_login()
{
    global $timeout_duration;

    if (!isset($_SESSION['admin_id'])) {
        header("Location: /pkl/pp/pp_backend/pages/login.php");
        exit;
    }

    if (isset($_SESSION['LAST_ACTIVITY']) &&
        (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration)
    ) {
        logout_and_redirect(true);
    }

    // update waktu aktivitas
    $_SESSION['LAST_ACTIVITY'] = time();
}
