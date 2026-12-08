<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$slug = qs('slug');
$post = get_post_by_slug($slug);

if (!$post || $post['category'] !== 'berita') {
    header('Location: ' . url_pages('berita.php'));
    exit;
}

$pageTitle = $post['title'];
$activeNav = 'berita.php';
$beritaLain = get_posts('berita', 3, $post['id']);

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero page-hero-mini" style="background-image:url('<?= asset('img/lab-komputer.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Berita</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span>
            <a href="<?= url_pages('berita.php') ?>">Berita</a> <span>/</span>
            <span>Detail</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container artikel-layout">
        <article class="artikel">
            <?php if (!empty($post['image'])): ?>
                <img src="<?= e(img_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="artikel-hero-img">
            <?php endif; ?>

            <div class="artikel-meta">
                <span class="berita-cat">Berita</span>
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

            <div class="artikel-share">
                <span>Bagikan:</span>
                <a href="https://wa.me/?text=<?= e(rawurlencode($post['title'])) ?>" target="_blank" rel="noopener" class="share-btn share-wa">WhatsApp</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? ''))) ?>" target="_blank" rel="noopener" class="share-btn share-fb">Facebook</a>
            </div>
        </article>

        <aside class="artikel-side">
            <h3>Berita Lainnya</h3>
            <?php foreach ($beritaLain as $b): ?>
                <a href="<?= url_pages('berita-detail.php') ?>?slug=<?= e($b['slug']) ?>" class="side-card">
                    <img src="<?= e(img_url($b['image'])) ?>" alt="" loading="lazy">
                    <div>
                        <small><?= e(tanggal_pendek($b['published_at'])) ?></small>
                        <h4><?= e(cuplikan($b['title'], 60)) ?></h4>
                    </div>
                </a>
            <?php endforeach; ?>

            <div class="side-cta">
                <h3>Info PPDB <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?></h3>
                <p>Pendaftaran Peserta Didik Baru telah dibuka. Kuota terbatas!</p>
                <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent btn-block">Daftar Sekarang</a>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
