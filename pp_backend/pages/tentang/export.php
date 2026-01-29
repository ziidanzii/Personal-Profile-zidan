<?php
session_start();
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

// **AMBIL & VALIDASI PARAMETER**
$format = $_GET['format'] ?? 'html';
$format = in_array($format, ['excel', 'html']) ? $format : 'html';

// Query data tentang
$query = "SELECT * FROM about WHERE id = 1 LIMIT 1";
$result = $mysqli->query($query);
$about = $result->fetch_assoc();

// **EXPORT EXCEL (CSV)**
if ($format === 'excel') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="profil_tentang_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, ['Field', 'Value']);
    
    if ($about) {
        fputcsv($output, ['Nama Lengkap', $about['nama'] ?? '']);
        fputcsv($output, ['Pekerjaan', $about['pekerjaan'] ?? '']);
        fputcsv($output, ['Tanggal Lahir', $about['tanggal_lahir'] ?? '']);
        fputcsv($output, ['Email', $about['email'] ?? '']);
        fputcsv($output, ['Telepon', $about['telepon'] ?? '']);
        fputcsv($output, ['Instagram', $about['instagram'] ?? '']);
        fputcsv($output, ['Alamat/Kota', $about['kota'] ?? '']);
        fputcsv($output, ['Link CV', $about['link_cv'] ?? '']);
        fputcsv($output, ['Perkenalan', $about['perkenalan'] ?? '']);
    }
    
    fclose($output);
    exit;
}

// Path gambar
$url_gambar = '';
if (!empty($about['gambar'])) {
    $path_fisik_gambar = __DIR__ . '/../../../public/img/tentang/' . $about['gambar'];
    if (file_exists($path_fisik_gambar)) {
        $url_gambar = '/pkl/pp/public/img/tentang/' . $about['gambar'];
    }
}
if (empty($url_gambar)) {
    $url_gambar = "https://via.placeholder.com/150?text=No+Image";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Profil - <?= date('d-m-Y') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ==========================================
           1. STYLE PRINT
           ========================================== */
        @media print {
            .screen-only { display: none !important; }
            body { 
                background: #fff !important; 
                margin: 0; padding: 10mm; 
                font-family: Arial, sans-serif;
            }
            .report-header {
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 3px solid #000;
                padding-bottom: 10px;
            }
            .report-title { font-size: 22pt; font-weight: bold; text-transform: uppercase; }
            .profile-photo { 
                width: 120px; height: 120px; 
                border: 2px solid #000;
                margin: 20px auto;
                display: block;
            }
            table { 
                width: 100%; border-collapse: collapse; 
                border: 2px solid #000;
            }
            th { 
                background: #e9ecef !important; 
                border: 1.5px solid #000;
                padding: 10px; font-weight: bold;
                font-size: 11pt;
                width: 30%;
                text-align: left;
            }
            td { 
                border: 1px solid #000; 
                padding: 10px; font-size: 10pt;
            }
            .perkenalan-box {
                border: 2px solid #000;
                padding: 15px;
                margin-top: 20px;
                background: #f8f9fa;
            }
        }

        /* ==========================================
           2. STYLE SCREEN
           ========================================== */
        @media screen {
            body {
                background-color: #f8f9fa;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0; padding: 30px;
            }
            .container { max-width: 900px; margin: auto; }
            
            .screen-only {
                background: #212529;
                padding: 15px 25px;
                border-radius: 10px;
                margin-bottom: 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            .nav-brand { color: #fd7e14; font-weight: bold; font-size: 1.2rem; }
            
            .report-header {
                background: #fff;
                padding: 40px;
                border-radius: 10px;
                border-top: 5px solid #fd7e14;
                text-align: center;
                margin-bottom: 30px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }
            .report-title { font-size: 24pt; font-weight: 800; color: #212529; margin: 0; }
            .report-date { color: #6c757d; margin-top: 10px; }

            .profile-section {
                background: #fff;
                border-radius: 10px;
                padding: 30px;
                margin-bottom: 30px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            }
            
            .profile-photo {
                width: 150px; height: 150px;
                border-radius: 10px;
                border: 3px solid #fd7e14;
                object-fit: cover;
                display: block;
                margin: 0 auto 20px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }

            table { width: 100%; border-collapse: collapse; }
            th {
                background: #343a40;
                color: #fff;
                padding: 15px;
                text-align: left;
                font-size: 13px;
                text-transform: uppercase;
                width: 30%;
            }
            td { 
                padding: 15px; 
                border-bottom: 1px solid #eee; 
                font-size: 14px;
                background: #fff;
            }
            tr:hover td { background-color: #fffaf5; }
            
            .perkenalan-box {
                background: #f8f9fa;
                border-left: 4px solid #fd7e14;
                padding: 20px;
                margin-top: 20px;
                border-radius: 5px;
                line-height: 1.7;
            }
            
            .btn {
                padding: 10px 20px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 600;
                transition: 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border: none; cursor: pointer;
            }
            .btn-orange { background: #fd7e14; color: white; }
            .btn-orange:hover { background: #e66d0a; transform: translateY(-2px); }
            .btn-outline { border: 1px solid #495057; color: #adb5bd; }
            .btn-outline:hover { background: #343a40; color: white; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="screen-only">
        <div class="nav-brand"><i class="fas fa-file-export"></i> EXPORT PROFIL</div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="export.php?format=excel" class="btn btn-outline"><i class="fas fa-file-excel"></i> CSV</a>
            <button onclick="window.print()" class="btn btn-orange"><i class="fas fa-print"></i> CETAK</button>
        </div>
    </div>

    <div class="report-header">
        <div class="report-title">DATA PROFIL / TENTANG SAYA</div>
        <div class="report-date">
            <i class="far fa-calendar-check"></i> Dicetak pada: <?= date('d F Y') ?>
        </div>
    </div>

    <?php if ($about): ?>
    <div class="profile-section">
        <img src="<?= $url_gambar ?>" alt="Foto Profil" class="profile-photo">
        
        <table>
            <tr>
                <th><i class="fas fa-user me-2"></i> Nama Lengkap</th>
                <td><?= htmlspecialchars($about['nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fas fa-briefcase me-2"></i> Pekerjaan</th>
                <td><?= htmlspecialchars($about['pekerjaan'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fas fa-calendar me-2"></i> Tanggal Lahir</th>
                <td><?= htmlspecialchars($about['tanggal_lahir'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fas fa-envelope me-2"></i> Email</th>
                <td><?= htmlspecialchars($about['email'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fas fa-phone me-2"></i> Telepon</th>
                <td><?= htmlspecialchars($about['telepon'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fab fa-instagram me-2"></i> Instagram</th>
                <td><?= htmlspecialchars($about['instagram'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fas fa-map-marker-alt me-2"></i> Alamat</th>
                <td><?= htmlspecialchars($about['kota'] ?? '-') ?></td>
            </tr>
            <tr>
                <th><i class="fas fa-file-pdf me-2"></i> Link CV</th>
                <td>
                    <?php if (!empty($about['link_cv'])): ?>
                        <span class="print-only"><?= htmlspecialchars($about['link_cv']) ?></span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        
        <div class="perkenalan-box">
            <h4 style="margin-top: 0; margin-bottom: 15px; color: #212529;">
                <i class="fas fa-comment-dots me-2"></i>Perkenalan Singkat:
            </h4>
            <div style="color: #495057;">
                <?= nl2br(htmlspecialchars($about['perkenalan'] ?? 'Belum ada perkenalan.')) ?>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="profile-section" style="text-align: center; padding: 60px;">
        <i class="fas fa-exclamation-triangle fa-3x" style="color: #ffc107; margin-bottom: 20px;"></i>
        <h4>Data profil belum tersedia</h4>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
