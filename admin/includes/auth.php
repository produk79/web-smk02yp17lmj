<?php
/**
 * Panel Admin — keamanan sesi (berbasis akun & peran), CSRF, unggah gambar, kerangka tampilan.
 * Peran yang boleh masuk panel: administrator, tu, guru.
 */

require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/konten.php';
require_once dirname(__DIR__, 2) . '/includes/users.php';

user_session_start();

function admin_login_cek() {
    return user_login_cek() && in_array(user_role(), ['administrator', 'tu', 'guru'], true);
}

/** Wajib login staf. $roles opsional: daftar peran yang diizinkan (mis. ['administrator','tu']). */
function admin_require_login($roles = []) {
    if (!admin_login_cek()) {
        header('Location: ' . base_path('/pages/login.php'));
        exit;
    }
    if ($roles && !in_array(user_role(), $roles, true)) {
        admin_flash_set('gagal', 'Anda tidak punya akses ke halaman tersebut.');
        header('Location: ' . base_path('/admin/index.php'));
        exit;
    }
}

function admin_boleh($roles) {
    return empty($roles) || in_array(user_role(), $roles, true);
}

/** Samarkan teks rahasia agar tidak tampil penuh di layar. */
function admin_mask_teks($teks) {
    if (!is_string($teks) || $teks === '') return '';
    if (strlen($teks) <= 10) return '••••••';
    return substr($teks, 0, 6) . '…' . substr($teks, -4);
}

function admin_csrf_token() {
    if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['admin_csrf'];
}

function admin_csrf_cek() {
    return isset($_POST['csrf']) && is_string($_POST['csrf'])
        && hash_equals($_SESSION['admin_csrf'] ?? '', $_POST['csrf']);
}

function admin_flash_set($tipe, $pesan) {
    $_SESSION['admin_flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function admin_flash_get() {
    $f = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);
    return $f;
}

/**
 * Unggah gambar (JPG/PNG/WebP/GIF, maks 3 MB) ke folder uploads/.
 * Kembalian: ['kosong'=>true] | ['path'=>'uploads/...'] | ['error'=>'...']
 */
function admin_upload_gambar($file, $prefix = 'admin') {
    $file = $file ?: ['error' => UPLOAD_ERR_NO_FILE];
    if (empty($file['tmp_name'])) {
        return ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
            ? ['kosong' => true]
            : ['error' => 'Gagal mengunggah file (kode ' . (int)($file['error'] ?? 0) . ').'];
    }
    if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
        return ['error' => 'Gagal mengunggah file (kode ' . (int)$file['error'] . ').'];
    }
    if ((int)$file['size'] > 3 * 1024 * 1024) {
        return ['error' => 'Ukuran gambar maksimal 3 MB.'];
    }
    $info = @getimagesize($file['tmp_name']);
    $extMap = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($extMap[$info[2]])) {
        return ['error' => 'File harus berupa gambar (JPG, PNG, WebP, atau GIF).'];
    }
    $nama = $prefix . '-' . date('Ymd') . '-' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $extMap[$info[2]];
    $dest = dirname(__DIR__, 2) . '/uploads/' . $nama;
    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        return ['error' => 'Gagal menyimpan file, periksa izin folder uploads/.'];
    }
    return ['path' => 'uploads/' . $nama];
}

/** Nilai form yang aman untuk ditampilkan kembali */
function admin_old($key, $default = '') {
    return $_POST[$key] ?? $default;
}

/** Bangun URL admin tanpa salah menaruh ? / & (mis. ?kategori=berita + aksi=baru). */
function admin_url($base, $params = []) {
    $base = (string)$base;
    if (!$params) return $base;
    $sep = strpos($base, '?') === false ? '?' : '&';
    return $base . $sep . http_build_query($params);
}

function admin_sidebar($aktif) {
    // [label, url, ikon, peran yang boleh akses]
    $menu = [
        'dashboard'  => ['Dashboard', 'index.php', 'M3 13l9 9V5l-9 9Z', []],
        'berita'     => ['Berita', 'artikel.php?kategori=berita', 'M4 3h16v2H4V3Zm0 4h16v2H4V7Zm0 4h10v2H4v-2Zm0 4h16v2H4v-2Zm0 4h10v2H4v-2Z', []],
        'pengumuman' => ['Pengumuman', 'artikel.php?kategori=pengumuman', 'M12 2a7 7 0 0 0-7 7v4l-2 3v1h18v-1l-2-3V9a7 7 0 0 0-7-7Zm0 19a3 3 0 0 1-2.8-2h5.6A3 3 0 0 1 12 21Z', []],
        'kegiatan'   => ['Kegiatan', 'kegiatan.php', 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Zm1 17H9v-2h6v2Zm0-4H9v-2h6v2Zm-3-5V3.5L18.5 10H12Z', []],
        'agenda'     => ['Agenda', 'agenda.php', 'M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 16H5V10h14v10Z', []],
        'galeri'     => ['Galeri', 'galeri.php', 'M21 3H3a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Zm0 2v8l-3-3-2 2-3-3-4 4V5h12ZM3 19l4-4 3 3 2-2 3 3 3-3 3 3v-2l-3-3-3 3-2-2-3 3-4-4v2Z', []],
        'prestasi'   => ['Prestasi', 'prestasi.php', 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16Zm-1 3h2v4.3l3.7 2.1-1 1.7-4.7-2.7V7Z', []],
        'sarana'     => ['Sarana &amp; Prasarana', 'sarana.php', 'M3 21V9l9-5 9 5v12h-8v-7h-2v7H3Z', []],
        'jurusan'    => ['Jurusan', 'jurusan.php', 'M12 3 1 9l11 6 9-4.9V17h2V9L12 3Zm0 13.7L3.7 9.7 12 5.2l8.3 4.5-8.3 5Z', ['administrator', 'tu']],
        'ppdb'       => ['grup', 'PPDB', 'M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm6 8v-1a7 7 0 0 0-14 0v1h2v-1a5 5 0 0 1 10 0v1h2Zm-6-10a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z', ['administrator', 'tu'], [
            'pendaftar'   => ['Pendaftar PPDB', 'pendaftar.php'],
            'ppdb-jalur'  => ['Jalur PPDB', 'ppdb-jalur.php'],
            'ppdb-jadwal' => ['Jadwal PPDB', 'ppdb-jadwal.php'],
            'ppdb'        => ['Pengaturan PPDB', 'ppdb.php'],
        ]],
        'pesan'      => ['Pesan Kontak', 'pesan.php', 'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z', ['administrator', 'tu']],
        'mitra'      => ['Mitra Industri', 'mitra.php', 'M3 21V8l9-5 9 5v13h-6v-7h-6v7H3Z', ['administrator', 'tu']],
        'pengunjung' => ['Pengunjung', 'pengunjung.php', 'M4 20v-8h3v8H4Zm6 0V4h3v16h-3Zm6 0v-5h3v5h-3Z', ['administrator']],
        'visi-misi'  => ['Visi &amp; Misi', 'visi-misi.php', 'M12 3l9 5-9 5-9-5 9-5Zm-7 8.7V17a7 7 0 0 0 14 0v-5.3l-7 3.9-7-3.9Z', ['administrator', 'tu']],
        'sekolah'    => ['Data Sekolah', 'sekolah.php', 'M12 3 1 9l11 6 9-4.9V17h2V9L12 3Zm0 13.7L3.7 9.7 12 5.2l8.3 4.5-8.3 5ZM5 18h14v2H5v-2Z', ['administrator', 'tu']],
        'profil'     => ['Profil Sekolah', 'profil.php', 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 3a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 14c-2.8 0-6-1.5-7.8-4.2.2-2.3 5.3-3.6 7.8-3.6s7.6 1.3 7.8 3.6C18 17.5 14.8 19 12 19Z', ['administrator', 'tu']],
        'sambutan'   => ['Sambutan Kepsek', 'sambutan.php', 'M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.3 0-8 1.7-8 5v3h16v-3c0-3.3-4.7-5-8-5Z', ['administrator', 'tu']],
        'pengguna'   => ['Pengguna', 'pengguna.php', 'M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4 0-8 2-8 5v1h16v-1c0-3-4-5-8-5Z', ['administrator']],
        'server'     => ['Pengaturan Server', 'server.php', 'M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm0 4h16v8H4V8Zm3 1H5v2h2V9Zm3 0H8v2h2V9Z', ['administrator']],
        'api'        => ['API Eksternal', 'api-eksternal.php', 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm0 2a8 8 0 1 1-8 8 8 8 0 0 1 8-8Zm0 11a3 3 0 1 1 3-3 3 3 0 0 1-3 3Zm-1-10h2v6h-2V5Z', ['administrator']],
    ];
    ?>
    <aside class="admin-sidebar">
        <a href="<?= base_path('/admin/index.php') ?>" class="admin-brand">
            <img src="<?= asset('img/logo.svg') ?>" alt="Logo" width="36" height="36">
            <span>
                <strong><?= e(SITE_SHORT) ?></strong>
                <small>Panel Admin</small>
            </span>
        </a>
        <nav class="admin-nav">
            <?php foreach ($menu as $k => $m): ?>
                <?php if (!admin_boleh($m[3])) continue; ?>
                <?php if ($m[0] === 'grup'): ?>
                    <div class="admin-nav-grup">
                        <span class="admin-nav-grup-judul">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="<?= $m[2] ?>"/></svg>
                            <?= $m[1] ?>
                        </span>
                        <div class="admin-nav-grup-sub">
                            <?php foreach ($m[4] as $sk => $sm): ?>
                                <a href="<?= base_path('/admin/' . $sm[1]) ?>" class="<?= $aktif === $sk ? 'active' : '' ?>">
                                    <?= $sm[0] ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= base_path('/admin/' . $m[1]) ?>" class="<?= $aktif === $k ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="<?= $m[2] ?>"/></svg>
                        <?= $m[0] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar-bawah">
            <a href="<?= base_path('/') ?>" target="_blank" rel="noopener" class="admin-btn-putih">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M14 3v5h5L14 3Zm-2 7V1H5a2 2 0 0 0-2 2v18a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10h-7Zm1 9H8v-2h5v2Zm3-4H8v-2h8v2Z"/></svg>
                Lihat Website
            </a>
            <a href="<?= base_path('/pages/logout.php') ?>" class="admin-btn-keluar">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M16 13v-2H7V8l-5 4 5 4v-3h9Zm-9 8H3V3h14v5h-2V5H5v14h10v-3h2v5a2 2 0 0 1-2 2H7Z"/></svg>
                Keluar
            </a>
        </div>
    </aside>
    <?php
}

function admin_header($judul, $aktif = '') {
    $u = user_sekarang();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($judul) ?> — Panel Admin <?= e(SITE_SHORT) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
    <script src="<?= asset('js/admin.js') ?>" defer></script>
</head>
<body class="admin-body">
<?php admin_sidebar($aktif); ?>
<main class="admin-main">
    <header class="admin-topbar">
        <h1><?= e($judul) ?></h1>
        <div class="admin-topbar-kanan">
            <span class="admin-mode <?= DEMO_MODE ? '' : 'admin-mode-live' ?>">
                <?= DEMO_MODE ? 'Mode Demo (data lokal)' : 'Terhubung ke Turso' ?>
            </span>
            <span class="admin-user">
                <strong><?= e($u['nama']) ?></strong>
                <small class="admin-role-badge admin-role-<?= e($u['role']) ?>"><?= e(user_label_role($u['role'])) ?></small>
            </span>
        </div>
    </header>
    <?php $flash = admin_flash_get(); ?>
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>
    <div class="admin-content">
    <?php
}

function admin_footer() {
    ?>
    </div>
    <footer class="admin-footer">Panel Admin <?= e(SITE_NAME) ?> — © <?= date('Y') ?></footer>
</main>

<!-- Modal konfirmasi hapus (dipakai semua halaman admin) -->
<div class="admin-modal-overlay" id="adminHapusModal" aria-hidden="true">
    <div class="admin-modal admin-modal-sm" role="alertdialog" aria-modal="true" aria-labelledby="adminHapusJudul">
        <div class="admin-modal-head">
            <h2 id="adminHapusJudul">Hapus data?</h2>
            <button type="button" class="admin-modal-close" data-hapus-batal aria-label="Tutup">&times;</button>
        </div>
        <div class="admin-modal-body">
            <p class="admin-modal-teks" id="adminHapusPesan">Data yang dihapus tidak bisa dikembalikan.</p>
            <form method="post" id="adminHapusForm" action="">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
                <input type="hidden" name="mode" value="hapus">
                <input type="hidden" name="id" value="">
                <div class="admin-form-aksi admin-modal-aksi">
                    <button type="submit" class="admin-btn-primary admin-btn-danger">Ya, Hapus</button>
                    <button type="button" class="admin-btn-batal" data-hapus-batal>Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
    <?php
}
