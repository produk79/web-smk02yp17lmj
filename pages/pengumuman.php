<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'Pengumuman';
$activeNav = 'pengumuman.php';

$pengumumanList = get_posts('pengumuman');

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Pengumuman</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Pengumuman</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container artikel-layout">
        <div class="pengumuman-list pengumuman-list-page">
            <?php foreach ($pengumumanList as $p): ?>
                <a href="<?= url_pages('pengumuman-detail.php') ?>?slug=<?= e($p['slug']) ?>" class="pengumuman-item">
                    <div class="pengumuman-date">
                        <strong><?= e(date('d', strtotime($p['published_at']))) ?></strong>
                        <span><?= e(date('M', strtotime($p['published_at']))) ?></span>
                    </div>
                    <div>
                        <h3><?= e($p['title']) ?></h3>
                        <p><?= e(cuplikan($p['excerpt'] ?: $p['content'], 140)) ?></p>
                        <span class="link-more">Baca Selengkapnya
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M13 5l7 7-7 7v-5H4v-4h9V5Z"/></svg>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <aside class="artikel-side">
            <div class="side-cta">
                <h3>Jadwal UAS Ganjil</h3>
                <p>Ujian Akhir Semester Ganjil TA <?= e(SITE_TAHUN_AJARAN) ?> dilaksanakan 15—20 Desember 2026.</p>
                <a href="<?= url_pages('pengumuman-detail.php') ?>?slug=jadwal-uas-ganjil-2026-2027" class="btn btn-primary btn-block">Lihat Jadwal</a>
            </div>
            <div class="side-cta side-cta-accent">
                <h3>Info PPDB <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?></h3>
                <p>Pendaftaran Peserta Didik Baru telah dibuka. Kuota terbatas!</p>
                <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent btn-block">Daftar Sekarang</a>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
