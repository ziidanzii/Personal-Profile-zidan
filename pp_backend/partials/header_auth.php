<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = '/pkl/pp/pp_backend';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin</title>

<link rel="icon" type="image/png" href="/pkl/pp/public/img/icon/logo.png">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">


<!-- CSS LOGIN -->
<link href="<?= $base ?>/css/auth.css" rel="stylesheet">
</head>
<body class="auth-body">
