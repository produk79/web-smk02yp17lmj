<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$slug = qs('slug');
$post = get_post_by_slug($slug);

if (!$post || $post['category'] !== 'pengumuman') {
    header('Location: ' . url_pages('pengumuman.php'));
    exit;
}

$pageTitle = $post['title'];
$activeNav = 'pengumuman.php';
$pengumumanLain = get_posts('pengumuman', 5, $post['id']);

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero page-hero-mini" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Pengumuman</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span>
            <a href="<?= url_pages('pengumuman.php') ?>">Pengumuman</a> <span>/</span>
            <span>Detail</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container artikel-layout">
        <article class="artikel">
            <div class="artikel-meta">
                <span class="berita-cat cat-announce">Pengumuman</span>
                <span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M12 12h5v6h-2v-4h-3v-2Zm0-10a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                    <?= e(hari_tanggal($post['published_at'])) ?>
                </span>
                <span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.3 0-8 1.7-8 5v3h16v-3c0-3.3-4.7-5-8-5Z"/></svg>
                    <?= e($post['author'] ?? 'Humas') ?>
                </span>
            </div>

            <h1 class="artikel-title"><?= e($post['title']) ?></h1>

            <div class="artikel-body">
                <?= $post['content'] ?>
            </div>
        </article>

        <aside class="artikel-side">
            <h3>Pengumuman Lainnya</h3>
            <?php foreach ($pengumumanLain as $p): ?>
                <a href="<?= url_pages('pengumuman-detail.php') ?>?slug=<?= e($p['slug']) ?>" class="side-card">
                    <div class="side-date">
                        <strong><?= e(date('d', strtotime($p['published_at']))) ?></strong>
                        <span><?= e(date('M', strtotime($p['published_at']))) ?></span>
                    </div>
                    <div>
                        <small><?= e(tanggal_pendek($p['published_at'])) ?></small>
                        <h4><?= e(cuplikan($p['title'], 60)) ?></h4>
                    </div>
                </a>
            <?php endforeach; ?>

            <div class="side-cta side-cta-accent">
                <h3>Info PPDB <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?></h3>
                <p>Pendaftaran Peserta Didik Baru telah dibuka. Kuota terbatas!</p>
                <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent btn-block">Daftar Sekarang</a>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
