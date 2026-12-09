<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/users.php';
require_once __DIR__ . '/lacak.php';
require_once __DIR__ . '/konten.php';
user_session_start();
$GLOBALS['lacak_id'] = lacak_mulai();
$sekolah = sekolah_info();
$sosmedSekolah = $sekolah['sosmed'] ?? [];
$pageTitle = $pageTitle ?? ($sekolah['nama'] ?? SITE_NAME);
$activeNav = $activeNav ?? '';
$navItems = [
    ['file' => 'index.php',            'label' => 'Beranda',              'url' => base_path('/')],
    ['file' => 'profil.php',           'label' => 'Profil',               'url' => url_pages('profil.php')],
    ['file' => 'jurusan.php',          'label' => 'Kompetensi Keahlian',  'url' => url_pages('jurusan.php')],
    ['file' => 'berita.php',           'label' => 'Berita',               'url' => url_pages('berita.php')],
    ['file' => 'pengumuman.php',       'label' => 'Pengumuman',           'url' => url_pages('pengumuman.php')],
    ['file' => 'galeri.php',           'label' => 'Galeri',               'url' => url_pages('galeri.php')],
    ['file' => 'ppdb.php',             'label' => 'PPDB',                 'url' => url_pages('ppdb.php')],
    ['file' => 'kontak.php',           'label' => 'Kontak',               'url' => url_pages('kontak.php')],
];
$currentFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — <?= e($sekolah['nama'] ?? SITE_NAME) ?></title>
<meta name="description" content="<?= e($sekolah['nama'] ?? SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?>. Sekolah menengah kejuruan dengan 6 kompetensi keahlian berstandar industri.">
<?php $logoSekolah = !empty($sekolah['logo']) ? img_url($sekolah['logo']) : asset('img/logo.svg'); $faviconSekolah = !empty($sekolah['favicon']) ? img_url($sekolah['favicon']) : $logoSekolah; ?>
<link rel="icon" href="<?= e($faviconSekolah) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<!-- ===== Topbar ===== -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <?php if (!empty($sekolah['telepon'])): ?>
            <a href="<?= tel_link($sekolah['telepon']) ?>">
                <?= sosmed_icon_svg('phone', 14) ?>
                <?= e($sekolah['telepon']) ?>
            </a>
            <?php endif; ?>
            <?php if (!empty($sekolah['email'])): ?>
            <a href="mailto:<?= e($sekolah['email']) ?>">
                <?= sosmed_icon_svg('email', 14) ?>
                <?= e($sekolah['email']) ?>
            </a>
            <?php endif; ?>
        </div>
        <div class="topbar-right">
            <span class="topbar-year">TA <?= e(SITE_TAHUN_AJARAN) ?></span>
            <div class="topbar-socmed">
                <?php foreach ($sosmedSekolah as $sm): ?>
                    <?php if (empty($sm['url'])) continue; ?>
                    <a href="<?= e($sm['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($sm['nama']) ?>">
                        <?= sosmed_icon_svg($sm['ikon'] ?? 'website', 15) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== Header ===== -->
<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="<?= base_path('/') ?>" class="brand">
            <img src="<?= e($logoSekolah) ?>" alt="Logo <?= e($sekolah['nama'] ?? SITE_NAME) ?>" class="brand-logo" width="48" height="48">
            <span class="brand-text">
                <strong><?= e($sekolah['nama'] ?? SITE_NAME) ?></strong>
                <small><?= e(SITE_TAGLINE) ?></small>
            </span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="Menu utama">
            <ul>
                <?php foreach ($navItems as $item): ?>
                    <?php $cls = ($activeNav === $item['file']) ? ' class="active"' : ''; ?>
                    <li><a href="<?= e($item['url']) ?>"<?= $cls ?>><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header-actions">
            <?php if (user_login_cek()): ?>
                <?php $userLogin = user_sekarang(); ?>
                <a href="<?= e(in_array($userLogin['role'], ['administrator', 'tu', 'guru'], true) ? base_path('/admin/index.php') : url_pages('portal.php')) ?>" class="btn btn-outline btn-sm">Akun: <?= e(cuplikan((string)$userLogin['nama'], 12)) ?></a>
            <?php else: ?>
                <a href="<?= url_pages('login.php') ?>" class="btn btn-outline btn-sm">Login</a>
            <?php endif; ?>
            <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent btn-sm">Daftar PPDB <?= e(date('Y') + 1) ?></a>
            <button class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main>
