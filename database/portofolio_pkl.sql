-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 05 Bulan Mei 2026 pada 08.08
-- Versi server: 8.0.30
-- Versi PHP: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portofolio_pkl`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `about`
--

CREATE TABLE `about` (
  `id` int NOT NULL,
  `nama` varchar(150) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `instagram` varchar(50) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `perkenalan` text,
  `gambar` varchar(255) DEFAULT NULL,
  `link_cv` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `about`
--

INSERT INTO `about` (`id`, `nama`, `pekerjaan`, `tanggal_lahir`, `instagram`, `telepon`, `kota`, `email`, `perkenalan`, `gambar`, `link_cv`, `created_at`, `updated_at`) VALUES
(1, 'Azzidan Irsyad Nur Rahmat', 'Web Developer', '2008-05-22', '@ziidan_co', '088126676953', 'Gilangharjo, Pandak, Bantul, DIY', 'azzidanirsyad@gmail.com', 'Saya siswa jurusan Rekayasa Perangkat Lunak dari SMK N 1 Bantul yang berfokus pada pengembangan aplikasi web, desain sistem, dan manajemen basis data. Saat ini sedang menempuh Praktik Kerja Lapangan di PT Lauwba Techno Indonesia untuk mengasah keterampilan profesional dalam software development dan implementasi sistem nyata', 'about_1768575368.jpeg', 'https://drive.google.com/file/d/1Fo_LotW9WPrw663mt_hN5afdAeSVgGlh/view?usp=sharing', '2026-01-07 02:37:14', '2026-01-26 02:27:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `blog`
--

CREATE TABLE `blog` (
  `id` int NOT NULL,
  `tanggal` date NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `blog`
--

INSERT INTO `blog` (`id`, `tanggal`, `penulis`, `judul`, `deskripsi`, `gambar`, `created_at`) VALUES
(7, '2026-01-13', 'Azzidan irsyad', 'Belajar Dasar Design: Apa itu UI/UX Design?', 'UI/UX design adalah proses mendesain produk digital (website/aplikasi) yang memadukan UI (User Interface) fokus pada tampilan visual (warna, tombol, layout) dan UX (User Experience) fokus pada pengalaman pengguna secara keseluruhan agar mudah, nyaman, dan efisien digunakan, sehingga produk tidak hanya bagus secara estetika tetapi juga fungsional bagi pengguna.', 'blog_1769069789_08a788c3.jpg', '2026-01-13 02:48:08'),
(8, '2026-01-14', 'Azzidan irsyad', 'Belajar Dasar Laravel: Apa itu laravel?', 'Laravel adalah framework PHP open-source yang mempermudah dan mempercepat pengembangan aplikasi web dengan menyediakan alat dan fitur siap pakai, seperti otentikasi, routing, dan manajemen database, dengan mengikuti pola desain MVC (Model-View-Controller) untuk memisahkan logika aplikasi dari tampilan, sehingga kode lebih terstruktur, efisien, dan mudah dikelola', 'blog_1769069636_701f224c.jpg', '2026-01-14 03:03:48'),
(9, '2026-01-14', 'Azzidan irsyad', 'Belajar Dasar PHP: Apa itu database?', 'Database adalah kumpulan data yang terorganisir dan saling berhubungan, disimpan secara elektronik dalam sistem komputer untuk memudahkan pengelolaan, penyimpanan, pencarian, dan pembaruan informasi secara efisien menggunakan sistem manajemen database (DBMS) seperti SQL.', 'blog_1769069134_c24540b6.jpg', '2026-01-14 03:04:50'),
(10, '2026-01-14', 'Azzidan irsyad', 'Belajar Dasar PHP: Apa Itu PHP?', 'PHP (Hypertext Preprocessor) adalah bahasa pemrograman script open-source sisi server yang populer untuk membuat situs web dan aplikasi web dinamis dan interaktif dengan memproses kode di server sebelum dikirimkan sebagai HTML ke browser pengguna', 'blog_1769068967_81994c58.jpg', '2026-01-14 03:30:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hero`
--

CREATE TABLE `hero` (
  `id` int NOT NULL,
  `greeting` varchar(50) DEFAULT 'Hallo, Saya',
  `nama` varchar(150) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL COMMENT 'Path untuk foto background hero',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `hero`
--

INSERT INTO `hero` (`id`, `greeting`, `nama`, `pekerjaan`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Haloo, saya', 'Azzidan Irsyad Nur Rahmat', 'Pelajar', 'hero_1769397192_f4d117cd.jpg', '2026-01-13 04:09:50', '2026-01-26 03:13:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int NOT NULL,
  `skill` varchar(100) NOT NULL,
  `persen` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `kategori` enum('frontend','backend') NOT NULL DEFAULT 'frontend'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `keahlian`
--

INSERT INTO `keahlian` (`id`, `skill`, `persen`, `created_at`, `updated_at`, `kategori`) VALUES
(1, 'Html', 90, '2026-01-07 04:35:06', '2026-01-07 04:35:06', 'frontend'),
(2, 'Js', 88, '2026-01-07 04:35:06', '2026-01-07 04:35:06', 'frontend'),
(4, 'Php', 90, '2026-01-07 04:35:06', '2026-01-26 04:01:08', 'backend'),
(5, 'Boostrap5', 95, '2026-01-07 04:35:06', '2026-01-26 03:59:57', 'frontend'),
(7, 'laravel', 85, '2026-01-08 07:17:22', '2026-01-26 04:01:14', 'backend'),
(10, 'mysql', 90, '2026-01-26 04:03:45', '2026-01-26 04:03:45', 'backend');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('unread','read') DEFAULT 'unread',
  `is_read` tinyint(1) DEFAULT '0',
  `is_deleted` tinyint(1) DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `email`, `telepon`, `judul`, `pesan`, `created_at`, `status`, `is_read`, `is_deleted`, `deleted_at`) VALUES
(25, 'Anggi Nur Hasanah', 'angginurhasanah20@gmail.com', NULL, 'tes fungsional', 'gaada pesan dari anggi cantikkk, terserah, males, bye', '2026-01-26 03:46:08', 'unread', 1, 0, NULL),
(27, 'Azzidan Irsyad', 'azzidanirsyad@gmail.com', '088126676953', 'aaaa', 'aaaaa', '2026-01-26 07:31:00', 'unread', 1, 0, NULL),
(28, 'Andi Wijaya', 'andi@example.com', '081234567890', 'Tanya Kerjasama', 'Halo, saya tertarik untuk bekerja sama dengan Anda dalam proyek web.', '2026-01-26 08:37:45', 'unread', 1, 0, NULL),
(29, 'Budi Santoso', 'budi.s@provider.net', '085711223344', 'Penawaran Jasa', 'Apakah Anda menerima jasa pembuatan landing page untuk UMKM?', '2026-01-26 08:37:45', 'unread', 1, 0, NULL),
(40, 'Hendra Putra', 'hendra.p@provider.net', '087755443322', 'Update Data Profil', 'Saya ingin mengubah nomor telepon yang terdaftar di sistem.', '2026-01-27 04:05:55', 'read', 1, 0, NULL),
(41, 'Indah Sari', 'indahsari@gmail.com', '081266778899', 'Tanya Lowongan Kerja', 'Apakah saat ini sedang dibuka lowongan untuk posisi Frontend Developer?', '2026-01-27 04:05:55', 'unread', 1, 1, '2026-01-27 11:12:51'),
(42, 'Joko Susilo', 'joko.susilo@perusahaan.id', '0215566778', 'Undangan Rapat', 'Mengundang tim IT untuk hadir dalam rapat koordinasi besok jam 10 pagi.', '2026-01-27 04:05:55', 'unread', 1, 0, NULL),
(43, 'zidan', 'ziidann011@gmail.com', '08812667695', 'tes kontak', 'mencoba tes kontak masuk', '2026-01-27 04:42:40', 'unread', 1, 0, NULL),
(44, 'udin cihuyy', 'udin@example.com', '08968960097', 'ciba', 'coba kontak masuk', '2026-01-27 05:27:55', 'unread', 1, 1, '2026-01-27 12:37:28'),
(45, 'Rizky Ramadhan', 'rizky.r@gmail.com', '081299887766', 'Tanya Kerjasama Project', 'Halo, saya tertarik dengan portofolio Anda. Apakah Anda menerima project freelance untuk bulan depan?', '2026-01-27 05:40:51', 'unread', 1, 0, NULL),
(46, 'Siti Aminah', 'siti_aminah@yahoo.com', '085712345678', 'Masalah Form Kontak', 'Saya mencoba mengirim pesan berkali-kali tapi muncul pesan error di bagian pengiriman file.', '2026-01-27 05:40:51', 'unread', 1, 0, NULL),
(47, 'Kevin Sanjaya', 'kevin.san@perusahaan.id', '0218877665', 'Undangan Interview', 'Kami mengundang Anda untuk sesi wawancara teknis terkait posisi Senior Developer yang Anda lamar.', '2026-01-27 05:40:51', 'read', 1, 0, NULL),
(48, 'Maya Kartika', 'mayakartika@outlook.co.id', '089655443322', 'Konsultasi Desain', 'Berapa lama estimasi pengerjaan untuk desain ulang website profil perusahaan saya?', '2026-01-27 05:40:51', 'unread', 1, 0, NULL),
(49, 'Doni Saputra', 'doni.sap@gmail.com', '081344556677', 'Lupa Akses Login', 'Admin, tolong bantu akun saya tidak bisa diakses, kemungkinan saya lupa email yang terdaftar.', '2026-01-27 05:40:51', 'unread', 1, 0, NULL),
(50, 'Putri Salma', 'putri.salma@student.univ.ac.id', '085211223344', 'Permintaan Referensi', 'Saya mahasiswi tingkat akhir, apakah saya boleh melakukan wawancara untuk keperluan skripsi saya?', '2026-01-27 05:40:51', 'read', 1, 0, NULL),
(51, 'Andi Wijaya', 'andi_wijaya@gmail.com', '087788990011', 'Konfirmasi Jadwal', 'Saya ingin mengonfirmasi jadwal pertemuan kita besok jam 2 siang di kantor pusat.', '2026-01-27 05:40:51', 'unread', 1, 0, NULL),
(52, 'Rina Melati', 'rina.melati@freelance.com', '081233445566', 'Penawaran Jasa SEO', 'Kami menawarkan jasa optimasi SEO agar website Anda masuk halaman pertama Google dalam 3 bulan.', '2026-01-27 05:40:51', 'read', 1, 0, NULL),
(53, 'Fajar Nugraha', 'fajar_nug@gmail.com', '082155667788', 'Laporan Bug Dashboard', 'Saya menemukan bug di bagian ekspor data, file yang terunduh selalu kosong (0 KB).', '2026-01-27 05:40:51', 'unread', 1, 0, NULL),
(54, 'Lilis Suryani', 'lilis.suryani@mail.id', '0215566443', 'Ucapan Terima Kasih', 'Terima kasih atas bantuannya kemarin, masalah akses saya sudah terselesaikan dengan baik.', '2026-01-27 05:40:51', 'unread', 1, 0, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id` int NOT NULL,
  `judul` varchar(150) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id`, `judul`, `icon`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Website Design', 'bi bi-window-sidebar', 'Menciptakan desain antarmuka website yang modern, responsif, dan user-friendly menggunakan teknologi terbaru.', '2026-01-14 03:54:39', '2026-01-14 07:21:30'),
(2, 'Mobile App Development', 'bi-phone', 'Pengembangan aplikasi mobile lintas platform dengan performa tinggi dan pengalaman pengguna yang mulus.', '2026-01-14 03:54:39', '2026-01-14 03:54:39'),
(10, 'UI/UX Research', 'bi bi-clipboard-data', 'Melakukan riset mendalam untuk memastikan setiap elemen desain memiliki fungsi maksimal bagi pengguna.', '2026-01-21 04:52:39', '2026-01-22 04:51:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek`
--

CREATE TABLE `proyek` (
  `id` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `proyek`
--

INSERT INTO `proyek` (`id`, `judul`, `pekerjaan`, `deskripsi`, `gambar`, `created_at`) VALUES
(6, 'Form Login', 'Web Developer', 'wkwkwkwkw', '1768360776_0988c8e8a6f1.png', '2026-01-14 03:19:36'),
(7, 'CRUD sederhana', 'Web Developer', 'membuat tabel CRUD sederhana', '1768361007_feb7b4cce5dd.png', '2026-01-14 03:23:27'),
(8, 'Desain Figma', 'Web Developer', 'desain website menggunakan figma', '1768361082_59b54915880b.png', '2026-01-14 03:24:42'),
(11, 'form login', 'Web Developer', 'membuat form login sederhana', '1769057797_4fa172bd19ac.png', '2026-01-22 04:55:16'),
(12, 'Datatable', 'Web Developer', 'Pengaplikasian datatable bootstrap', '1769068658_fafd42ef7dd9.png', '2026-01-22 07:57:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat`
--

CREATE TABLE `riwayat` (
  `id` int NOT NULL,
  `tahun` varchar(50) NOT NULL,
  `pekerjaan` varchar(255) NOT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `riwayat`
--

INSERT INTO `riwayat` (`id`, `tahun`, `pekerjaan`, `deskripsi`, `created_at`) VALUES
(2, 'Desember 2025 – April 2026 PT LAUWBA', 'Pengalaman Kerja', 'Saat ini saya sedang melaksanakan program Praktik Kerja Lapangan (PKL) di PT Lauwba Techno Indonesia.\r\nFokus utama selama magang adalah mendalami konsep CRUD dan sistem Perulangan PHP untuk pengembangan aplikasi web.', '2026-01-07 04:08:40'),
(3, '2023 – 2026 SMK N 1 BANTUL', 'Pendidikan', 'saya adalah siswa SMKN 1 Bantul jurusan RPL (Rekayasa Perangkat Lunak). Selama masa sekolah, saya aktif mendalami dunia coding dan telah memahami berbagai bahasa pemrograman, khususnya HTML, CSS, JavaScript, dan PHP.', '2026-01-07 04:10:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sosmed`
--

CREATE TABLE `sosmed` (
  `id` int NOT NULL,
  `judul` varchar(100) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `sosmed`
--

INSERT INTO `sosmed` (`id`, `judul`, `icon`, `link`, `created_at`) VALUES
(8, 'youtube', 'fa-brands fa-youtube', 'https://www.youtube.com/', '2026-01-13 07:30:17'),
(9, 'instagram', 'fa-brands fa-instagram', 'https://www.instagram.com/ziidan_co/', '2026-01-13 08:15:25'),
(10, 'facebook', 'fa-brands fa-facebook', 'https://web.facebook.com/', '2026-01-13 09:30:29'),
(15, 'GitHub', 'fa-brands fa-github', 'https://github.com/ziidanzii', '2026-01-27 05:38:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `email`, `created_at`) VALUES
(3, 'alianjaymabar1', '$2y$10$MvxSWgHtmSOfwUHtioy5m.NxYl7Hqd4H71DjbCewF8GtuatHQG8U.', 'alianjaymabar1', 'alianjaymabar1@gm.com', '2026-01-07 02:33:02');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hero`
--
ALTER TABLE `hero`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat`
--
ALTER TABLE `riwayat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sosmed`
--
ALTER TABLE `sosmed`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `about`
--
ALTER TABLE `about`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `hero`
--
ALTER TABLE `hero`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `proyek`
--
ALTER TABLE `proyek`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `riwayat`
--
ALTER TABLE `riwayat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `sosmed`
--
ALTER TABLE `sosmed`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
