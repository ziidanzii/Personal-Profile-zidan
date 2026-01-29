<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (!$nama || !$email || !$judul || !$pesan) $errors[] = "Semua field wajib diisi.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO kontak (nama, email, judul, pesan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $judul, $pesan);
        if ($stmt->execute()) {
            $_SESSION['flash'] = "Kontak berhasil ditambahkan.";
            header("Location: index.php"); exit;
        } else {
            $errors[] = "Gagal simpan: " . $stmt->error;
        }
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Kontak</h1>
    <div class="card mb-4 col-md-8">
        <div class="card-body">
            <?php foreach($errors as $e): ?><div class="alert alert-danger"><?= $e ?></div><?php endforeach; ?>
            <form method="POST">
                <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label>Judul</label><input type="text" name="judul" class="form-control" required></div>
                <div class="mb-3"><label>Pesan</label><textarea name="pesan" class="form-control" rows="4" required></textarea></div>
                <button class="btn btn-primary rounded-pill px-4">Simpan</button>
                <a href="index.php" class="btn btn-secondary rounded-pill px-4">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>