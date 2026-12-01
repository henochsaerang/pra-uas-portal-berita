-- =====================================================================
-- Database  : portal_berita
-- Aplikasi  : PortalBerita (Tugas Pra-UAS Framework Programming)
-- Nama      : Henoch Abraham Saerang  |  NIM: 23210035
-- Deskripsi : Skema + data contoh (5 kategori, 8 berita, 1 admin)
-- Dibuat    : dump dari database aplikasi (SQLite) ke MySQL/MariaDB
-- Catatan   : jalankan seluruh isi file ini di phpMyAdmin/MySQL,
--             atau cukup `php artisan migrate --seed` pada proyek Laravel.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = '+08:00';

CREATE DATABASE IF NOT EXISTS `portal_berita` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portal_berita`;

-- ----------------------------------------------------------------
-- Tabel `users`
-- ----------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `role`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
  (1, 'Admin Portal Berita', 'admin@portalberita.test', NULL, 'admin', '$2y$12$gU/wCp.1jGvNA6ocOCBjJeiy.wsT6IfI7iOG7F2t4ijrYN7oC5RNm', NULL, '2026-12-01 12:03:46', '2026-12-01 12:03:46');

-- ----------------------------------------------------------------
-- Tabel `categories`
-- ----------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
  (1, 'Nasional', 'nasional', 'Kumpulan berita seputar nasional.', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (2, 'Teknologi', 'teknologi', 'Kumpulan berita seputar teknologi.', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (3, 'Ekonomi', 'ekonomi', 'Kumpulan berita seputar ekonomi.', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (4, 'Olahraga', 'olahraga', 'Kumpulan berita seputar olahraga.', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (5, 'Hiburan', 'hiburan', 'Kumpulan berita seputar hiburan.', '2026-12-01 12:03:46', '2026-12-01 12:03:46');

-- ----------------------------------------------------------------
-- Tabel `posts`
-- ----------------------------------------------------------------
DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_category_id_foreign` (`category_id`),
  KEY `posts_user_id_foreign` (`user_id`),
  CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `posts` (`id`, `category_id`, `user_id`, `title`, `slug`, `excerpt`, `body`, `image`, `is_featured`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
  (1, 1, 1, 'Festival Budaya Nusantara Meriahkan Kota Tua', 'festival-budaya-nusantara-meriahkan-kota-tua', 'Ribuan warga memadati kawasan Kota Tua pada akhir pekan lalu.', 'Ribuan warga memadati kawasan Kota Tua pada akhir pekan lalu untuk menyaksikan Festival Budaya Nusantara.

Acara yang digelar selama tiga hari ini menampilkan tari tradisional, musik daerah, dan pameran kuliner dari 12 provinsi.

Panitia mencatat lebih dari 25 ribu pengunjung hadir pada malam puncak. Pemerintah kota berharap festival ini menjadi agenda tahunan.', 'posts/festival-budaya-nusantara.jpg', 1, 1, '2026-11-23 12:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (2, 2, 1, 'Startup Lokal Rilis Aplikasi AI untuk UMKM', 'startup-lokal-rilis-aplikasi-ai-untuk-umkm', 'Aplikasi ini membantu pemilik usaha kecil menyusun katalog produk secara otomatis.', 'Sebuah startup asal Bandung merilis aplikasi berbasis kecerdasan buatan yang ditujukan untuk pelaku UMKM.

Aplikasi tersebut dapat membuat deskripsi produk, katalog digital, dan caption media sosial dalam hitungan detik.

Pada tahap awal, layanan ini dibuka gratis untuk 1.000 UMKM di Jawa Barat.', 'posts/startup-ai-umkm.jpg', 1, 1, '2026-11-24 11:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (3, 3, 1, 'Harga Cabai Turun di Sejumlah Pasar Tradisional', 'harga-cabai-turun-di-sejumlah-pasar-tradisional', 'Panen raya di sentra produksi membuat harga cabai merah turun signifikan.', 'Harga cabai merah di sejumlah pasar tradisional turun hingga 30 persen dalam dua pekan terakhir.

Penurunan dipicu panen raya di sentra produksi sekaligus lancarnya distribusi antar daerah.

Pedagang berharap pemerintah menjaga stabilitas harga menjelang akhir tahun.', 'posts/harga-cabai-turun.jpg', 1, 1, '2026-11-25 10:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (4, 4, 1, 'Timnas U-23 Melaju ke Semifinal Piala Asia', 'timnas-u-23-melaju-ke-semifinal-piala-asia', 'Gol tunggal di menit ke-78 membawa Indonesia ke babak semifinal.', 'Timnas Indonesia U-23 memastikan tiket semifinal Piala Asia setelah mengalahkan lawannya dengan skor 1-0.

Gol tunggal dicetak pada menit ke-78 melalui serangan balik cepat dari sisi kanan.

Pelatih menyebut kemenangan ini sebagai hasil kerja keras seluruh pemain dan staf.', 'posts/timnas-semifinal.jpg', 1, 1, '2026-11-26 09:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (5, 1, 1, 'Pemerintah Perluas Program Bantuan Pendidikan', 'pemerintah-perluas-program-bantuan-pendidikan', 'Program beasiswa diperluas ke 500 kabupaten/kota mulai tahun depan.', 'Pemerintah mengumumkan perluasan program bantuan pendidikan ke 500 kabupaten dan kota.

Bantuan mencakup biaya sekolah, transportasi, dan peralatan belajar bagi siswa dari keluarga prasejahtera.

Pendaftaran dibuka melalui portal resmi mulai bulan depan.', 'posts/bantuan-pendidikan.jpg', 0, 1, '2026-11-27 08:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (6, 3, 1, 'Perdagangan Digital Tumbuh Dua Digit Tahun Ini', 'perdagangan-digital-tumbuh-dua-digit-tahun-ini', 'Transaksi e-commerce nasional tumbuh 18 persen dibandingkan tahun lalu.', 'Nilai transaksi perdagangan digital nasional tumbuh 18 persen dibandingkan periode yang sama tahun lalu.

Kategori fashion, makanan, dan elektronik menjadi penyumbang terbesar.

Pelaku usaha didorong memperkuat layanan purna jual untuk mempertahankan pelanggan.', 'posts/perdagangan-digital.jpg', 0, 1, '2026-11-28 07:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (7, 5, 1, 'Film Dokumenter Indonesia Raih Penghargaan Festival', 'film-dokumenter-indonesia-raih-penghargaan-festival', 'Karya dokumenter tentang nelayan tradisional mendapat penghargaan juri.', 'Film dokumenter berjudul \'Laut yang Menyimpan Cerita\' meraih penghargaan juri di sebuah festival film internasional.

Film ini mengisahkan kehidupan nelayan tradisional di pesisir Sulawesi.

Sutradara berharap karya ini memantik perhatian pada isu lingkungan laut.', 'posts/film-dokumenter.jpg', 0, 1, '2026-11-29 06:03:46', '2026-12-01 12:03:46', '2026-12-01 12:03:46'),
  (8, 2, 1, 'Uji Coba Kereta Cepat Diperpanjang hingga Surabaya', 'uji-coba-kereta-cepat-diperpanjang-hingga-surabaya', 'Rencana perpanjangan jalur masih dalam tahap kajian kelayakan.', 'Rencana perpanjangan jalur kereta cepat hingga Surabaya masih dalam tahap kajian kelayakan.

Pemerintah menargetkan studi selesai akhir tahun depan.

Berita ini masih berstatus draft dan belum dipublikasikan ke pengunjung.', 'posts/kereta-cepat.jpg', 0, 0, NULL, '2026-12-01 12:03:46', '2026-12-01 12:03:46');

SET FOREIGN_KEY_CHECKS = 1;

-- Selesai. Akun admin: admin@portalberita.test / password