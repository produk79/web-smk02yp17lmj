<?php
/**
 * Panel Admin — keamanan sesi (berbasis akun & peran), CSRF, unggah gambar, kerangka tampilan.
 * Peran yang boleh masuk panel: administrator, tu, guru.
 */


user_session_start();

function admin_login_cek() {
    return user_login_cek() && in_array(user_role(), ['administrator', 'tu', 'guru'], true);
}

function admin_permission_file() { return WRITEPATH . 'data/role_permissions.json'; }

/** Daftar fitur panel yang dapat diberikan kepada TU/GURU. */
function admin_permission_features() {
    return [
        'dashboard' => 'Dashboard', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman',
        'kegiatan' => 'Kegiatan', 'agenda' => 'Agenda', 'galeri' => 'Galeri', 'prestasi' => 'Prestasi',
        'sarana' => 'Sarana & Prasarana', 'jurusan' => 'Jurusan', 'ppdb' => 'Pengaturan PPDB',
        'pendaftar' => 'Pendaftar PPDB', 'ppdb-laporan' => 'Laporan Administrasi PPDB',
        'ppdb-jalur' => 'Jalur PPDB', 'ppdb-jadwal' => 'Jadwal PPDB', 'pesan' => 'Pesan Kontak',
        'mitra' => 'Mitra Industri', 'sekolah' => 'Data Sekolah', 'profil' => 'Profil Sekolah',
        'sambutan' => 'Sambutan Kepala Sekolah', 'visi-misi' => 'Visi & Misi', 'hero' => 'Slider Beranda',
        'karyawan' => 'Data Karyawan',
        'pengunjung' => 'Pengunjung', 'pengguna' => 'Pengguna', 'server' => 'Pengaturan Server',
        'api' => 'API Eksternal',
    ];
}

function admin_permission_defaults() {
    return [
        'tu' => ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana','jurusan','ppdb','pendaftar','ppdb-laporan','ppdb-jalur','ppdb-jadwal','pesan','mitra','sekolah','profil','sambutan','visi-misi','hero','karyawan'],
        'guru' => ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana'],
    ];
}

function admin_permission_all() {
    static $all = null;
    if ($all !== null) return $all;
    $all = [];
    foreach (['tu','guru'] as $role) {
        foreach (array_keys(admin_permission_features()) as $feature) $all[$role][$feature] = null;
    }
    if (turso_enabled()) {
        try {
            foreach (turso_query('SELECT role, feature, allowed FROM role_permissions WHERE role IN (\'tu\',\'guru\')') as $row) {
                if (isset($all[$row['role']]) && array_key_exists($row['feature'], $all[$row['role']])) $all[$row['role']][$row['feature']] = (int)$row['allowed'] === 1;
            }
        } catch (Throwable $e) { /* tabel akan dibuat saat halaman hak akses dibuka */ }
    } else {
        $file = admin_permission_file();
        $json = is_file($file) ? json_decode((string)file_get_contents($file), true) : [];
        foreach ($json as $role => $items) foreach ((array)$items as $feature => $allowed) if (isset($all[$role]) && array_key_exists($feature, $all[$role])) $all[$role][$feature] = (bool)$allowed;
    }
    $defaults = admin_permission_defaults();
    foreach ($all as $role => &$items) foreach ($items as $feature => $value) if ($value === null) $items[$feature] = in_array($feature, $defaults[$role] ?? [], true);
    unset($items);
    return $all;
}

function admin_permission_save($permissions) {
    $features = array_keys(admin_permission_features());
    $clean = ['tu' => [], 'guru' => []];
    foreach (['tu','guru'] as $role) foreach ($features as $feature) $clean[$role][$feature] = !empty($permissions[$role][$feature]);
    if (turso_enabled()) {
        turso_exec('CREATE TABLE IF NOT EXISTS role_permissions (id INTEGER PRIMARY KEY AUTOINCREMENT, role TEXT NOT NULL, feature TEXT NOT NULL, allowed INTEGER NOT NULL DEFAULT 0, UNIQUE(role, feature))');
        foreach ($clean as $role => $items) foreach ($items as $feature => $allowed) {
            turso_exec('INSERT OR REPLACE INTO role_permissions (role, feature, allowed) VALUES (?, ?, ?)', [$role, $feature, $allowed ? 1 : 0]);
        }
    } else {
        $dir = dirname(admin_permission_file()); if (!is_dir($dir)) @mkdir($dir, 0775, true);
        @file_put_contents(admin_permission_file(), json_encode($clean, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT), LOCK_EX);
    }
    return $clean;
}

function admin_feature_key($feature = null) {
    if ($feature) return (string)$feature;

    // Route CI4: /admin/<fitur> — ambil segmen setelah "admin".
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $key = 'dashboard';
    if (preg_match('#/admin(?:/([^/]+))?#', $path, $m)) {
        $key = $m[1] ?? 'dashboard';
    }

    if ($key === '' || $key === 'index') return 'dashboard';
    if ($key === 'artikel') return qs('kategori', 'berita') === 'pengumuman' ? 'pengumuman' : 'berita';
    if ($key === 'api-eksternal') return 'api';

    return preg_replace('/\.php$/', '', $key);
}

function admin_izin_fitur($feature) {
    if (!admin_login_cek()) return false;
    if (user_role() === 'administrator') return true;
    $all = admin_permission_all();
    return !empty($all[user_role()][admin_feature_key($feature)]);
}

/** Wajib login staf. Administrator selalu penuh; TU/GURU mengikuti izin fitur. */
function admin_require_login($roles = [], $feature = null) {
    if (!admin_login_cek()) {
        header('Location: ' . base_path('/pages/login.php'));
        exit;
    }
    $feature = admin_feature_key($feature);
    if (user_role() !== 'administrator' && !admin_izin_fitur($feature)) {
        admin_flash_set('gagal', 'Anda tidak punya akses ke halaman tersebut.');
        header('Location: ' . base_path('/admin/index.php'));
        exit;
    }
}

function admin_boleh($roles) {
    $feature = func_num_args() > 1 ? func_get_arg(1) : null;
    if (!admin_login_cek()) return false;
    if (user_role() === 'administrator') return true;
    if ($feature !== null) return admin_izin_fitur($feature);
    if (empty($roles)) return admin_izin_fitur(admin_feature_key());
    // Legacy role lists menjadi izin bawaan saat belum dikonfigurasi.
    return in_array(user_role(), $roles, true) && admin_izin_fitur(admin_feature_key());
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
    $dest = FCPATH . 'uploads/' . $nama;
    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        return ['error' => 'Gagal menyimpan file, periksa izin folder uploads/.'];
    }
    return ['path' => 'uploads/' . $nama];
}

function admin_upload_brand_asset($file, $prefix = 'brand') {
    $file = $file ?: ['error' => UPLOAD_ERR_NO_FILE];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return ['kosong' => true];
    if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) return ['error' => 'Gagal mengunggah aset (kode ' . (int)$file['error'] . ').'];
    if ((int)($file['size'] ?? 0) > 1572864) return ['error' => 'Ukuran logo/favicon maksimal 1,5 MB.'];
    $info = @getimagesize($file['tmp_name']);
    $extMap = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif', IMAGETYPE_ICO => 'ico'];
    if (!$info || !isset($extMap[$info[2]])) return ['error' => 'File harus berupa gambar JPG, PNG, WebP, GIF, atau ICO.'];
    $nama = preg_replace('/[^a-z0-9-]/i', '', $prefix) . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extMap[$info[2]];
    $dest = FCPATH . 'uploads/' . $nama;
    if (!@move_uploaded_file($file['tmp_name'], $dest)) return ['error' => 'Gagal menyimpan aset ke folder uploads/.'];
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
            'ppdb-laporan' => ['Laporan Administrasi', 'ppdb-laporan.php'],
            'ppdb-jalur'  => ['Jalur PPDB', 'ppdb-jalur.php'],
            'ppdb-jadwal' => ['Jadwal PPDB', 'ppdb-jadwal.php'],
            'ppdb'        => ['Pengaturan PPDB', 'ppdb.php'],
        ]],
        'pesan'      => ['Pesan Kontak', 'pesan.php', 'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z', ['administrator', 'tu']],
        'mitra'      => ['Mitra Industri', 'mitra.php', 'M3 21V8l9-5 9 5v13h-6v-7h-6v7H3Z', ['administrator', 'tu']],
        'pengunjung' => ['Pengunjung', 'pengunjung.php', 'M4 20v-8h3v8H4Zm6 0V4h3v16h-3Zm6 0v-5h3v5h-3Z', ['administrator']],
        'visi-misi'  => ['Visi &amp; Misi', 'visi-misi.php', 'M12 3l9 5-9 5-9-5 9-5Zm-7 8.7V17a7 7 0 0 0 14 0v-5.3l-7 3.9-7-3.9Z', ['administrator', 'tu']],
        'sekolah'    => ['Data Sekolah', 'sekolah.php', 'M12 3 1 9l11 6 9-4.9V17h2V9L12 3Zm0 13.7L3.7 9.7 12 5.2l8.3 4.5-8.3 5ZM5 18h14v2H5v-2Z', ['administrator', 'tu']],
        'hero'       => ['Slider Beranda', 'hero.php', 'M4 5h16v14H4zM7 16l3-4 2 2 2-3 3 5H7Z', ['administrator', 'tu']],
        'profil'     => ['Profil Sekolah', 'profil.php', 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 3a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 14c-2.8 0-6-1.5-7.8-4.2.2-2.3 5.3-3.6 7.8-3.6s7.6 1.3 7.8 3.6C18 17.5 14.8 19 12 19Z', ['administrator', 'tu']],
        'sambutan'   => ['Sambutan Kepsek', 'sambutan.php', 'M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.3 0-8 1.7-8 5v3h16v-3c0-3.3-4.7-5-8-5Z', ['administrator', 'tu']],
        'karyawan'   => ['Data Karyawan', 'karyawan.php', 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-3.3 0-6 1.7-6 4v3h12v-3c0-2.3-2.7-4-6-4Zm7-2h5v2h-5v-2Zm0 4h5v2h-5v-2Z', []],
        'pengguna'   => ['Pengguna', 'pengguna.php', 'M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4 0-8 2-8 5v1h16v-1c0-3-4-5-8-5Z', ['administrator']],
        'server'     => ['Pengaturan Server', 'server.php', 'M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm0 4h16v8H4V8Zm3 1H5v2h2V9Zm3 0H8v2h2V9Z', ['administrator']],
        'api'        => ['API Eksternal', 'api-eksternal.php', 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm0 2a8 8 0 1 1-8 8 8 8 0 0 1 8-8Zm0 11a3 3 0 1 1 3-3 3 3 0 0 1-3 3Zm-1-10h2v6h-2V5Z', ['administrator']],
        'hak-akses'  => ['Hak Akses Role', 'hak-akses.php', 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 5h-2v6h6v-2h-4V7Z', ['administrator']],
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
                <?php
                    $bolehMenu = admin_boleh($m[3], $k);
                    if ($m[0] === 'grup' && !$bolehMenu) {
                        foreach ($m[4] as $subKey => $subItem) { if (admin_boleh([], $subKey)) { $bolehMenu = true; break; } }
                    }
                    if (!$bolehMenu) continue;
                ?>
                <?php if ($m[0] === 'grup'): ?>
                    <?php $grupTerbuka = in_array($aktif, array_keys($m[4]), true); ?>
                    <div class="admin-nav-grup <?= $grupTerbuka ? 'is-open' : '' ?>">
                        <button type="button" class="admin-nav-grup-judul" data-admin-submenu-toggle aria-expanded="<?= $grupTerbuka ? 'true' : 'false' ?>">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="<?= $m[2] ?>"/></svg>
                            <?= $m[1] ?>
                            <span class="admin-nav-chevron" aria-hidden="true">⌄</span>
                        </button>
                        <div class="admin-nav-grup-sub">
                            <?php foreach ($m[4] as $sk => $sm): ?>
                                <?php if (!admin_boleh([], $sk)) continue; ?>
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
        <button type="button" class="admin-mobile-toggle" data-admin-menu-toggle aria-label="Buka menu admin" aria-expanded="false"><span></span><span></span><span></span></button>
        <div class="admin-breadcrumb"><span>Panel Admin</span><strong><?= e($judul) ?></strong></div>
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
<div class="admin-sidebar-backdrop" data-admin-menu-close aria-hidden="true"></div>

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

if (! function_exists('server_mask')) {
    /** Samarkan token/kunci rahasia agar aman ditampilkan di panel admin. */
    function server_mask($teks)
    {
        if (! is_string($teks) || $teks === '') return '';
        if (strlen($teks) <= 10) return "\u{2022}\u{2022}\u{2022}\u{2022}\u{2022}\u{2022}";

        return substr($teks, 0, 6) . "\u{2026}" . substr($teks, -4);
    }
}
