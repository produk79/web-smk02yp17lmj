<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'Berita';
$activeNav = 'berita.php';

$perHalaman = 6;
$semuaBerita = get_posts('berita');
$total = count($semuaBerita);
$halaman = max(1, (int)qs('hal', 1));
$totalHalaman = max(1, (int)ceil($total / $perHalaman));
if ($halaman > $totalHalaman) $halaman = $totalHalaman;
$beritaList = array_slice($semuaBerita, ($halaman - 1) * $perHalaman, $perHalaman);

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('img/lab-komputer.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Berita Sekolah</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Berita</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="berita-grid">
            <?php foreach ($beritaList as $b): ?>
                <article class="berita-card">
                    <a href="<?= url_pages('berita-detail.php') ?>?slug=<?= e($b['slug']) ?>" class="berita-thumb" style="background-image:url('<?= e(img_url($b['image'])) ?>')">
                        <span class="berita-cat">Berita</span>
                    </a>
                    <div class="berita-body">
                        <div class="berita-meta">
                            <span>
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 12h5v6h-2v-4h-3v-2Zm0-10a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                                <?= e(tanggal_id($b['published_at'])) ?>
                            </span>
                            <span>
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.3 0-8 1.7-8 5v3h16v-3c0-3.3-4.7-5-8-5Z"/></svg>
                                <?= e($b['author'] ?? 'Humas') ?>
                            </span>
                        </div>
                        <h3><a href="<?= url_pages('berita-detail.php') ?>?slug=<?= e($b['slug']) ?>"><?= e($b['title']) ?></a></h3>
                        <p><?= e(cuplikan($b['excerpt'] ?: $b['content'], 120)) ?></p>
                        <a href="<?= url_pages('berita-detail.php') ?>?slug=<?= e($b['slug']) ?>" class="link-more">Baca Selengkapnya
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M13 5l7 7-7 7v-5H4v-4h9V5Z"/></svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalHalaman > 1): ?>
            <nav class="pagination" aria-label="Navigasi halaman">
                <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                    <a href="?hal=<?= $i ?>" class="<?= $i === $halaman ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
