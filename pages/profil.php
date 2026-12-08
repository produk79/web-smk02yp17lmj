<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'Profil Sekolah';
$activeNav = 'profil.php';

$sambutan = konten_sambutan();
$profil = konten_profil();
$visiMisi = konten_visi_misi();

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('img/gedung.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Profil Sekolah</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Profil Sekolah</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container profil-sambutan">
        <div class="profil-foto">
            <img src="<?= e(img_url($sambutan['foto'])) ?>" alt="<?= e($sambutan['nama']) ?>">
            <div class="profil-foto-caption">
                <strong><?= e($sambutan['nama']) ?></strong>
                <span><?= e($sambutan['jabatan'] ?: 'Kepala Sekolah') ?> <?= e(SITE_NAME) ?></span>
            </div>
        </div>
        <div class="profil-teks">
            <span class="section-eyebrow">Sambutan Kepala Sekolah</span>
            <h2 class="section-title"><?= e($sambutan['salam_pembuka']) ?></h2>
            <?= $sambutan['isi'] ?>
            <p class="profil-ttd"><?= e($sambutan['salam_penutup']) ?></p>
            <p class="profil-nama"><?= e($sambutan['nama']) ?><br><small><?= e($sambutan['jabatan'] ?: 'Kepala Sekolah') ?></small></p>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Perjalanan Kami</span>
                <h2 class="section-title">Sejarah <span class="text-accent">Sekolah</span></h2>
            </div>
        </div>
        <p class="profil-tentang"><?= e($profil['tentang']) ?></p>
        <div class="timeline">
            <?php foreach ($profil['sejarah'] as $s): ?>
                <div class="timeline-item">
                    <span class="timeline-year"><?= e($s['tahun']) ?></span>
                    <div>
                        <h3><?= e($s['judul']) ?></h3>
                        <p><?= e($s['deskripsi']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Arah &amp; Tujuan</span>
                <h2 class="section-title">Visi &amp; <span class="text-accent">Misi</span></h2>
            </div>
        </div>
        <div class="visi-misi">
            <div class="visi-card">
                <h3>Visi</h3>
                <p>"<?= e($visiMisi['visi']) ?>"</p>
            </div>
            <div class="misi-card">
                <h3>Misi</h3>
                <ol>
                    <?php foreach ($visiMisi['misi'] as $m): ?>
                        <li><?= e($m) ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Dukungan Pembelajaran</span>
                <h2 class="section-title">Sarana &amp; <span class="text-accent">Prasarana</span></h2>
            </div>
        </div>
        <div class="sarpra-grid">
            <?php
            $sarpra = get_sarana();
            if (!$sarpra) {
                $sarpra = [['ikon' => '🏫', 'nama' => 'Gedung Sekolah Representatif', 'deskripsi' => 'Ruang kelas nyaman dan aman untuk kegiatan belajar.']];
            }
            foreach ($sarpra as $s):
            ?>
                <div class="sarpra-card">
                    <span class="sarpra-ikon"><?= e($s['ikon']) ?></span>
                    <h3><?= e($s['nama']) ?></h3>
                    <p><?= e($s['deskripsi']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
