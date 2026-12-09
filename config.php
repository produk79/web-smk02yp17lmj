<?php
/**
 * Konfigurasi Website Sekolah
 * ----------------------------
 * Untuk mengganti nama sekolah / data kontak, cukup ubah nilai di bawah ini.
 * Kredensial Turso sebaiknya diletakkan di config.local.php
 * (salin dari config.local.example.php) agar tidak ikut ter-upload ke publik.
 */

// ===== IDENTITAS SEKOLAH =====
define('SITE_NAME', 'SMK Cendekia Nusantara');
define('SITE_SHORT', 'SMKCN');
define('SITE_TAGLINE', 'Terampil, Berkarakter, Berdaya Saing Global');
define('SITE_ALAMAT', 'Jl. Pendidikan No. 1, Kec. Lowokwaru, Kota Malang, Jawa Timur 65141');
define('SITE_TELP', '(0341) 551-234');
define('SITE_HP', '0812-3456-7890');
define('SITE_EMAIL', 'info@smkcendekia.sch.id');
define('SITE_TAHUN_AJARAN', '2026/2027');
define('SITE_LATITUDE', '-7.9666');
define('SITE_LONGITUDE', '112.6326');
define('SITE_MAPS_URL', 'https://maps.google.com/?q=SMK+Cendekia+Nusantara+Malang');
define('SITE_MAPS_EMBED', 'https://www.google.com/maps?q=SMK+Cendekia+Nusantara+Malang&output=embed');

// ===== AKUN SOSIAL MEDIA =====
define('SOCIAL_IG', 'https://instagram.com/smkcendekianusantara');
define('SOCIAL_YT', 'https://youtube.com/@smkcendekianusantara');
define('SOCIAL_FB', 'https://facebook.com/smkcendekianusantara');
define('SOCIAL_TIKTOK', 'https://tiktok.com/@smkcendekianusantara');

// ===== AKUN PENGGUNA =====
// Akun disimpan di tabel users (mode Turso) atau data/users.json (mode demo).
// Akun administrator bawaan : haris.ys01@gmail.com / 123456789
// Level akun : administrator, TU, guru, siswa, calon siswa (dari PPDB).
// Login semua level : /pages/login.php — panel admin: /admin/

// ===== PPDB =====
define('PPDB_TANGGAL_TUTUP', '2026-12-31');           // dipakai penghitung mundur di beranda
define('PPDB_JAM_TUTUP', '23:59:59');                  // batas akhir (jam lokal server)

// ===== DATABASE TURSO (SQLite via HTTP) =====
// File lokal ini boleh mendefinisikan TURSO_URL / TURSO_TOKEN lebih dulu.
// Contoh isinya:
//   <?php
//   define('TURSO_URL', 'https://db-sekolah-organda.turso.io');
//   define('TURSO_TOKEN', 'token-rahasia-anda');
// Konfigurasi runtime dari panel admin. Fallback ini dipakai pada hosting yang
// mengunci config.local.php, tetapi masih mengizinkan folder data ditulis PHP.
$configRuntime = __DIR__ . '/data/turso-config.php';
if (is_file($configRuntime)) {
    include $configRuntime;
}
$configLocal = __DIR__ . '/config.local.php';
if (file_exists($configLocal) && (!defined('TURSO_URL') || !defined('TURSO_TOKEN'))) {
    include $configLocal;
}

// Format TURSO_URL : https://nama-database-nama-organisasi.turso.io
// Token dibuat dengan : turso db tokens create <nama-database>
if (!defined('TURSO_URL')) {
    define('TURSO_URL', getenv('TURSO_URL') ?: '');
}
if (!defined('TURSO_TOKEN')) {
    define('TURSO_TOKEN', getenv('TURSO_TOKEN') ?: '');
}

// Mode demo aktif otomatis bila Turso belum dikonfigurasi.
// Website tetap tampil penuh dengan konten contoh dari includes/demo-data.php
define('DEMO_MODE', (TURSO_URL === '' || TURSO_TOKEN === ''));
