<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'Galeri';
$activeNav = 'galeri.php';

$kategoriAktif = qs('kategori', 'semua');
$galeriList = get_galeri($kategoriAktif);
$kategoriList = ['semua', 'kegiatan', 'lomba', 'fasilitas'];

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('img/pramuka.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Galeri Kegiatan</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Galeri</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="galeri-filter">
            <?php foreach ($kategoriList as $k): ?>
                <a href="?kategori=<?= e($k) ?>" class="filter-btn <?= $kategoriAktif === $k ? 'active' : '' ?>">
                    <?= e(ucfirst($k === 'semua' ? 'Semua' : $k)) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="galeri-grid">
            <?php foreach ($galeriList as $g): ?>
                <figure class="galeri-item" data-full="<?= e(img_url($g['image'] ?? '')) ?>" data-caption="<?= e($g['title']) ?>">
                    <img src="<?= e(img_url($g['image'] ?? '')) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
                    <figcaption>
                        <strong><?= e($g['title']) ?></strong>
                        <span><?= e(ucfirst($g['category'] ?? '')) ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
