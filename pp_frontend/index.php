<?php
// 1. KONEKSI & KONFIGURASI
include __DIR__ . '/config/koneksi.php';

// Perbaikan Keamanan: Menggunakan Prepared Statements untuk semua query
// --- Query Blog ---
$stmt_blog = $conn->prepare("SELECT * FROM blog ORDER BY tanggal DESC");
$stmt_blog->execute();
$query_blog = $stmt_blog->get_result();

// --- Query Keahlian ---
$stmt_keahlian = $conn->prepare("SELECT * FROM keahlian ORDER BY id ASC");
$stmt_keahlian->execute();
$query_keahlian = $stmt_keahlian->get_result();

// --- Query Riwayat ---
$stmt_riwayat = $conn->prepare("SELECT * FROM riwayat ORDER BY id DESC");
$stmt_riwayat->execute();
$query_riwayat = $stmt_riwayat->get_result();

// --- Query Proyek ---
$stmt_proyek = $conn->prepare("SELECT * FROM proyek ORDER BY id DESC");
$stmt_proyek->execute();
$query_proyek = $stmt_proyek->get_result();

// --- Query Sosmed (Hanya string query sesuai struktur lama Anda) ---
$query_sosmed = "SELECT * FROM sosmed ORDER BY id ASC";

// --- Query Hero ---
$hero = [
    'greeting' => 'Hallo, Saya',
    'nama' => 'Azzidan Irsyad Nur Rahmat',
    'pekerjaan' => 'Web Developer',
    'gambar' => null
];

$stmt_hero = $conn->prepare("SELECT * FROM hero WHERE id = ? LIMIT 1");
$hero_id = 1;
$stmt_hero->bind_param("i", $hero_id);
$stmt_hero->execute();
$q_hero = $stmt_hero->get_result();

if ($q_hero && $q_hero->num_rows > 0) {
    $hrow = $q_hero->fetch_assoc();
    $hero = array_merge($hero, $hrow);
} 

// --- Query About ---
$about = [
    'nama'          => 'Azzidan Irsyad Nur Rahmat',
    'pekerjaan'     => 'Web Developer',
    'tanggal_lahir' => date('Y-m-d'),
    'instagram'     => '-',
    'telepon'       => '-',
    'kota'          => '-',
    'email'         => '-',
    'perkenalan'    => 'Halo, saya belum mengisi deskripsi diri.',
    'gambar'        => 'default-profile.jpg'
];

$stmt_about = $conn->prepare("SELECT * FROM about WHERE id = ? LIMIT 1");
$about_id = 1;
$stmt_about->bind_param("i", $about_id);
$stmt_about->execute();
$query_result = $stmt_about->get_result();

if ($query_result && $query_result->num_rows > 0) {
    $about = $query_result->fetch_assoc();
}

// 3. LOGIKA HITUNG UMUR
$umur = '-';
if (!empty($about['tanggal_lahir'])) {
    $lahir = new DateTime($about['tanggal_lahir']);
    $today = new DateTime();
    $umur  = $today->diff($lahir)->y;
}

// 4. LOGIKA GAMBAR
$path_gambar = "img/" . ($about['gambar'] ?: 'default-profile.jpg');
$sumber_foto = (file_exists(__DIR__ . "/" . $path_gambar) && !empty($about['gambar'])) 
               ? $path_gambar 
               : "https://via.placeholder.com/400x500?text=Foto+Tidak+Ditemukan";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'partials/header.php'; ?>
</head>

<body class="index-page">

    <?php include 'partials/navbar.php'; ?>

    

    <?php include 'partials/footer.php'; ?>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>
    <div id="preloader"></div>

    <script src="template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="template/assets/vendor/aos/aos.js"></script>
    <script src="template/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="template/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="template/assets/js/main.js"></script>

</body>
</html>