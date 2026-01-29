<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../partials/koneksi.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username dan password wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare(
            "SELECT id, username, password FROM users WHERE username = ? LIMIT 1"
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $usern, $hash);

        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $usern;
            header('Location: admin/index.php');
            exit;
        } else {
            $errors[] = 'Username atau password salah.';
        }
        $stmt->close();
    }
}

include __DIR__ . '/../partials/header_auth.php';
?>

<style>
  /* Definisi Animasi Berputar Horizontal */
  @keyframes spinHorizontal {
    from {
      transform: rotateY(0deg);
    }
    to {
      transform: rotateY(360deg);
    }
  }

  .logo-spin {
    /* Menjalankan animasi: nama_animasi durasi kecepatan perulangan */
    animation: spinHorizontal 3s linear infinite;
    /* Memberikan efek perspektif agar terlihat 3D saat berputar */
    transform-style: preserve-3d;
  }
</style>

<div class="container vh-100 d-flex justify-content-center align-items-center">
  <div class="col-md-4">
    <?php if (isset($_GET['timeout'])): ?>
      <div class="alert alert-warning border-0 shadow-sm mb-3 d-flex align-items-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <div style="font-size: 0.85rem;">
          Sesi Anda berakhir (5 menit). Silakan login kembali.
        </div>
      </div>
    <?php endif; ?>

    <div class="card shadow border-0">
      <div class="auth-card p-4">
        
        <div class="text-center mb-3">
          <img src="/pkl/pp/public/img/icon/logo.png" 
               alt="Logo" 
               class=" logo-spin" 
               style="width: 80px; height: 80px; object-fit: cover; background-color: #fff; padding: 5px;">
        </div>
        
        <h4 class="auth-title text-center mb-4" style="font-weight: 600;">Login Admin</h4>

        <?php foreach ($errors as $e): ?>
          <div class="alert alert-danger py-2" style="font-size: 0.9rem;"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
          </div>

          <button class="btn btn-primary w-100 py-2 shadow-sm" style="font-weight: 500;">Masuk ke Dashboard</button>
        </form>
      </div>
    </div>
  </div>
</div>




<?php include __DIR__ . '/../partials/footer_auth.php'; ?>
