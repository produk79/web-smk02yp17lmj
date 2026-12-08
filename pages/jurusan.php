<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'Kompetensi Keahlian';
$activeNav = 'jurusan.php';

$jurusanList = get_jurusan();

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('img/bengkel.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Kompetensi Keahlian</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Kompetensi Keahlian</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Program Keahlian</span>
                <h2 class="section-title">Pilih <span class="text-accent">Jurusan Impianmu</span></h2>
                <p class="section-sub">Seluruh kompetensi keahlian terakreditasi A dan didukung tenaga pendidik bersertifikat serta fasilitas berstandar industri.</p>
            </div>
        </div>

        <?php foreach ($jurusanList as $j): ?>
            <article class="jurusan-detail" id="<?= e($j['slug']) ?>">
                <div class="jurusan-detail-media">
                    <img src="<?= asset('img/' . ($j['image'] ?? 'gedung.jpg')) ?>" alt="<?= e($j['name']) ?>">
                    <span class="jurusan-akreditasi">Akreditasi <?= e($j['akreditasi'] ?? 'A') ?></span>
                </div>
                <div class="jurusan-detail-body">
                    <div class="jurusan-detail-head">
                        <span class="jurusan-icon"><?= jurusan_icon($j['icon'] ?? 'code') ?></span>
                        <div>
                            <h2><?= e($j['short_name']) ?></h2>
                            <h3><?= e($j['name']) ?></h3>
                        </div>
                    </div>
                    <p><?= e($j['deskripsi']) ?></p>
                    <?= $j['detail'] ?>
                    <h4>Prospek Karier</h4>
                    <div class="prospek-tags">
                        <?php foreach (array_map('trim', explode(',', $j['prospek'])) as $prospek): ?>
                            <span class="tag"><?= e($prospek) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent">Daftar di Jurusan Ini</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Lulusan Kami</span>
                <h2 class="section-title">Mereka <span class="text-accent">Bekerja Di Mana?</span></h2>
                <p class="section-sub">85% lulusan terserap di dunia kerja dalam 6 bulan pertama setelah lulus, sisanya melanjutkan pendidikan tinggi dan berwirausaha.</p>
            </div>
        </div>
        <div class="alumni-grid">
            <div class="alumni-card"><strong>PT Astra Daihatsu Motor</strong><span>Teknisi &amp; Operator Produksi</span></div>
            <div class="alumni-card"><strong>Telkom Indonesia</strong><span>Teknisi Jaringan</span></div>
            <div class="alumni-card"><strong>Bank BRI &amp; Bank Jatim</strong><span>Staf Keuangan &amp; Teller</span></div>
            <div class="alumni-card"><strong>Startup Digital (GoTo, Tokopedia)</strong><span>Programmer &amp; Desainer</span></div>
            <div class="alumni-card"><strong>PT Yamaha &amp; AHM</strong><span>Teknisi &amp; Service Advisor</span></div>
            <div class="alumni-card"><strong>Wirausaha Mandiri</strong><span>Pemilik Bengkel, Studio, &amp; UMKM</span></div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
