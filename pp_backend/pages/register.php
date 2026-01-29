<?php $is_front = true; include __DIR__ . '/../partials/header.php'; ?>
<?php include __DIR__ . '/../partials/koneksi.php'; ?>

<?php
$errors = [];
$success_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // validations
    if ($username === '' || strlen($username) > 50) $errors[] = 'Username harus diisi (maks 50 karakter).';
    if ($password === '' || strlen($password) < 6) $errors[] = 'Password harus diisi (minimal 6 karakter).';
    if ($password !== $password2) $errors[] = 'Password dan konfirmasi tidak cocok.';
    if ($email !== '' && strlen($email) > 100) $errors[] = 'Email maksimal 100 karakter.';
    if ($name !== '' && strlen($name) > 100) $errors[] = 'Nama maksimal 100 karakter.';
    if (!isset($db_available) || !$db_available) $errors[] = 'Koneksi database tidak tersedia.';

    if (empty($errors)) {
        // check unique username
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username sudah digunakan.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("INSERT INTO users (username, password, name, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $username, $hash, $name, $email);
        if ($stmt->execute()) {
            $success_msg = 'Pendaftaran berhasil. Silakan login.';
            // optionally redirect to login
            // header('Location: /pkl/pp/pp_backend/pages/login.php'); exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Register</h2>
    <?php if ($success_msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div>
    <?php endforeach; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input class="form-control" name="username" maxlength="50" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" class="form-control" name="password2" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Nama (opsional)</label>
        <input class="form-control" name="name" maxlength="100" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" />
      </div>
      <div class="mb-3">
        <label class="form-label">Email (opsional)</label>
        <input type="email" class="form-control" name="email" maxlength="100" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" />
      </div>
      <button class="btn btn-primary">Daftar</button>
      <a href="/pkl/pp/pp_backend/pages/login.php" class="btn btn-link">Sudah punya akun? Login</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>