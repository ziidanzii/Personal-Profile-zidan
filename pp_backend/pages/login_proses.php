<?php
session_start();

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
$_SESSION['LAST_ACTIVITY'] = time();

header("Location: /pkl/pp/pp_backend/admin/index.php");
exit;
?>