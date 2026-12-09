<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Beranda';
$activeNav = 'index.php';

$beritaTerbaru = get_posts('berita', 6);
$pengumumanTerbaru = get_posts('pengumuman', 4);
$agendaTerdekat = get_agenda(4);
$kegiatanList = get_kegiatan(6);
$jurusanList = get_jurusan();
$prestasiList = get_prestasi();
$mitraList = get_mitra();
$stats = get_stats();
$heroSlides = array_values(array_filter(array_map(function ($g) {
    $image = trim((string)($g['image'] ?? $g['gambar'] ?? ''));
    if ($image === '') return null;
    return [
        'image' => $image,
        'title' => trim((string)($g['title'] ?? $g['judul'] ?? 'Kegiatan sekolah')),
    ];
}, array_slice(get_galeri('semua'), 0, 8))));
$heroSlidesDb = konten_hero_slides();
if ($heroSlidesDb) $heroSlides = array_map(fn($s) => ['image' => $s['image'], 'title' => $s['title'], 'caption' => $s['caption'] ?? ''], $heroSlidesDb);
if (!$heroSlides) {
    $heroSlides = [
        ['image' => 'hero-campus.jpg', 'title' => 'Kampus SMK Cendekia Nusantara', 'caption' => 'Lingkungan belajar yang nyaman dan modern.'],
        ['image' => 'gedung.jpg', 'title' => 'Gedung sekolah', 'caption' => 'Fasilitas pendidikan untuk masa depan siswa.'],
        ['image' => 'lab-komputer.jpg', 'title' => 'Laboratorium berstandar industri', 'caption' => 'Belajar melalui praktik dan teknologi.'],
    ];
}
$profilSekolah = konten_profil();
$ppdbInfo = konten_ppdb();
$ppdbTutup = strtotime($ppdbInfo['tanggal_tutup'] . ' ' . $ppdbInfo['jam_tutup']);
$ppdbJumlah = jumlah_pendaftar();
$ppdbSisa = max(0, (int)$ppdbInfo['kuota'] - (int)$ppdbJumlah);

include __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-slider" data-hero-slider data-interval="6000" aria-label="Foto unggulan sekolah">
        <?php foreach ($heroSlides as $i => $slide): ?>
            <div class="hero-bg hero-slide <?= $i === 0 ? 'is-active' : '' ?>"
                 style="background-image:url('<?= e(img_url($slide['image'])) ?>')"
                 role="img" aria-label="<?= e($slide['title']) ?>" data-caption="<?= e($slide['caption'] ?? '') ?>"></div>
        <?php endforeach; ?>
        <?php if (count($heroSlides) > 1): ?>
            <button type="button" class="hero-slider-control hero-slider-prev" data-hero-prev aria-label="Foto sebelumnya">&#10094;</button>
            <button type="button" class="hero-slider-control hero-slider-next" data-hero-next aria-label="Foto berikutnya">&#10095;</button>
            <div class="hero-slider-dots" role="tablist" aria-label="Pilih foto">
                <?php foreach ($heroSlides as $i => $slide): ?>
                    <button type="button" class="hero-slider-dot <?= $i === 0 ? 'is-active' : '' ?>" data-hero-dot="<?= (int)$i ?>" role="tab" aria-label="Foto <?= (int)$i + 1 ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="hero-overlay"></div>
    <div class="container hero-inner">
        <span class="hero-badge">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8-6.1-3.4-6.1 3.4 1.4-6.8L2.2 9.1l6.9-.8Z"/></svg>
            Sekolah Menengah Kejuruan Terakreditasi A
        </span>
        <h1><?= e(SITE_NAME) ?></h1>
        <p class="hero-tagline"><?= e(SITE_TAGLINE) ?></p>
        <p class="hero-desc">Menyiapkan generasi muda yang terampil dan berdaya saing melalui pembelajaran berbasis industri, sertifikasi kompetensi, dan pendidikan karakter.</p>
        <div class="hero-actions">
            <a href="<?= url_pages('ppdb.php') ?>" class="btn btn-accent btn-lg">
                Info PPDB <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M13 5l7 7-7 7v-5H4v-4h9V5Z"/></svg>
            </a>
            <a href="<?= url_pages('galeri.php') ?>" class="btn btn-outline-light btn-lg">Jelajahi Kampus</a>
        </div>
        <?php if (!empty($heroSlides[0]['caption'])): ?><p class="hero-slide-caption"><?= e($heroSlides[0]['caption']) ?></p><?php endif; ?>
    </div>

    <!-- Statistik: kolom terpisah agar tidak menempel ke teks maupun viewport -->
    <div class="container hero-stats-wrap">
        <div class="hero-stats">
            <?php foreach ($stats as $s): ?>
                <div class="stat-item">
                    <span class="stat-angka" data-target="<?= (int)$s['angka'] ?>" data-suffix="<?= e($s['suffix'] ?? '') ?>">0</span>
                    <span class="stat-label"><?= e($s['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</section>

<!-- ===== PENGHITUNG MUNDUR PPDB ===== -->
<section class="ppdb-strip">
    <div class="container ppdb-strip-inner">
        <div class="ppdb-strip-info">
            <span class="section-eyebrow">PPDB Tahun Ajaran <?= e(SITE_TAHUN_AJARAN) ?></span>
            <h2>Pendaftaran <span class="text-accent">Segera Ditutup</span></h2>
            <p>Sudah <strong><?= number_format((int)$ppdbJumlah, 0, ',', '.') ?></strong> calon siswa mendaftar — sisa kuota <strong><?= number_format($ppdbSisa, 0, ',', '.') ?></strong>. Jangan sampai ketinggalan!</p>
            <div class="ppdb-strip-actions">
                <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent">Daftar Sekarang</a>
                <a href="<?= url_pages('cek-status.php') ?>" class="btn btn-outline-light">Cek Status Pendaftaran</a>
            </div>
        </div>
        <div class="ppdb-countdown" data-deadline="<?= e(date('c', $ppdbTutup)) ?>">
            <div class="count-item"><strong data-hari>00</strong><span>Hari</span></div>
            <div class="count-item"><strong data-jam>00</strong><span>Jam</span></div>
            <div class="count-item"><strong data-menit>00</strong><span>Menit</span></div>
            <div class="count-item"><strong data-detik>00</strong><span>Detik</span></div>
        </div>
    </div>
</section>

<!-- ===== SEKILAS ===== -->
<section class="section">
    <div class="container sekilas-grid">
        <div class="sekilas-media">
            <img src="<?= asset('img/gedung.jpg') ?>" alt="Gedung <?= e(SITE_NAME) ?>" class="sekilas-img">
            <div class="sekilas-badge">
                <strong><?= e((int)date('Y') - 1998) ?>+</strong>
                <span>Tahun Mengabdi<br>untuk Pendidikan</span>
            </div>
        </div>
        <div class="sekilas-text">
            <span class="section-eyebrow">Sekilas <?= e(SITE_SHORT) ?></span>
            <h2 class="section-title">Mencetak Lulusan <span class="text-accent">Terampil &amp; Berkarakter</span> Sejak 1998</h2>
            <p><?= e($profilSekolah['tentang']) ?></p>
            <p>Lebih dari 350 prestasi tingkat kota hingga nasional telah diraih siswa kami, dan 85% lulusan terserap di dunia kerja maupun melanjutkan pendidikan tinggi.</p>
            <ul class="checklist">
                <li>Kurikulum sinkron dengan kebutuhan industri (link and match)</li>
                <li>Guru produktif bersertifikat kompetensi dan pengalaman industri</li>
                <li>Fasilitas bengkel &amp; laboratorium berstandar industri</li>
                <li>Program sertifikasi kompetensi (UKK) bersama LSP</li>
            </ul>
            <a href="<?= url_pages('profil.php') ?>" class="btn btn-primary">Selengkapnya Tentang Kami</a>
        </div>
    </div>
</section>

<!-- ===== KOMPETENSI KEAHLIAN ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Program Keahlian</span>
                <h2 class="section-title">6 Kompetensi Keahlian <span class="text-accent">Berstandar Industri</span></h2>
            </div>
            <a href="<?= url_pages('jurusan.php') ?>" class="btn btn-primary">Lihat Semua Jurusan</a>
        </div>

        <div class="jurusan-grid">
            <?php foreach ($jurusanList as $j): ?>
                <a href="<?= url_pages('jurusan.php') ?>#<?= e($j['slug']) ?>" class="jurusan-card">
                    <div class="jurusan-thumb" style="background-image:url('<?= asset('img/' . ($j['image'] ?? 'gedung.jpg')) ?>')">
                        <span class="jurusan-akreditasi">Akreditasi <?= e($j['akreditasi'] ?? 'A') ?></span>
                    </div>
                    <div class="jurusan-body">
                        <span class="jurusan-icon" data-icon="<?= e($j['icon'] ?? 'code') ?>">
                            <?= jurusan_icon($j['icon'] ?? 'code') ?>
                        </span>
                        <h3><?= e($j['short_name']) ?></h3>
                        <h4><?= e($j['name']) ?></h4>
                        <p><?= e(cuplikan($j['deskripsi'], 90)) ?></p>
                        <span class="link-more">Selengkapnya
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M13 5l7 7-7 7v-5H4v-4h9V5Z"/></svg>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== BERITA TERBARU ===== -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Informasi Terkini</span>
                <h2 class="section-title">Berita <span class="text-accent">Terbaru</span></h2>
            </div>
            <a href="<?= url_pages('berita.php') ?>" class="btn btn-primary">Semua Berita</a>
        </div>

        <div class="berita-grid">
            <?php foreach ($beritaTerbaru as $i => $b): ?>
                <article class="berita-card <?= $i === 0 ? 'berita-featured' : '' ?>">
                    <a href="<?= url_pages('berita-detail.php') ?>?slug=<?= e($b['slug']) ?>" class="berita-thumb" style="background-image:url('<?= e(img_url($b['image'])) ?>')">
                        <span class="berita-cat"><?= $b['category'] === 'berita' ? 'Berita' : 'Pengumuman' ?></span>
                    </a>
                    <div class="berita-body">
                        <div class="berita-meta">
                            <span>
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 12h5v6h-2v-4h-3v-2Zm0-10a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                                <?= e(tanggal_pendek($b['published_at'])) ?>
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
    </div>
</section>

<!-- ===== KEGIATAN SEKOLAH ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Aktivitas Siswa</span>
                <h2 class="section-title">Kegiatan <span class="text-accent">Sekolah</span></h2>
            </div>
            <a href="<?= url_pages('galeri.php') ?>?kategori=kegiatan" class="btn btn-primary">Semua Kegiatan</a>
        </div>

        <div class="kegiatan-grid">
            <?php foreach ($kegiatanList as $k): ?>
                <a href="<?= url_pages('galeri.php') ?>?kategori=kegiatan" class="kegiatan-card">
                    <div class="kegiatan-thumb" style="background-image:url('<?= e(img_url($k['gambar'] ?? '')) ?>')">
                        <?php if (!empty($k['tanggal'])): ?>
                            <span class="kegiatan-tanggal">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 16H5V10h14v10Z"/></svg>
                                <?= e(tanggal_pendek($k['tanggal'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="kegiatan-body">
                        <h3><?= e($k['judul']) ?></h3>
                        <p><?= e(cuplikan($k['deskripsi'] ?: 'Kegiatan rutin sekolah yang diikuti siswa dengan antusias.', 90)) ?></p>
                        <span class="kegiatan-lokasi">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                            <?= e($k['lokasi'] ?: 'Lingkungan Sekolah') ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== PENGUMUMAN + AGENDA ===== -->
<section class="section">
    <div class="container dua-kolom">
        <div>
            <div class="section-head">
                <div>
                    <span class="section-eyebrow">Papan Informasi</span>
                    <h2 class="section-title">Pengumuman</h2>
                </div>
                <a href="<?= url_pages('pengumuman.php') ?>" class="link-more">Lihat Semua</a>
            </div>
            <div class="pengumuman-list">
                <?php foreach ($pengumumanTerbaru as $p): ?>
                    <a href="<?= url_pages('pengumuman-detail.php') ?>?slug=<?= e($p['slug']) ?>" class="pengumuman-item">
                        <div class="pengumuman-date">
                            <strong><?= e(date('d', strtotime($p['published_at']))) ?></strong>
                            <span><?= e(date('M', strtotime($p['published_at']))) ?></span>
                        </div>
                        <div>
                            <h3><?= e($p['title']) ?></h3>
                            <p><?= e(cuplikan($p['excerpt'], 100)) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <div class="section-head">
                <div>
                    <span class="section-eyebrow">Kalender Sekolah</span>
                    <h2 class="section-title">Agenda Kegiatan</h2>
                </div>
            </div>
            <div class="agenda-list">
                <?php foreach ($agendaTerdekat as $a): ?>
                    <div class="agenda-item">
                        <div class="agenda-date">
                            <strong><?= e(date('d', strtotime($a['date']))) ?></strong>
                            <span><?= e(tanggal_pendek($a['date']) === tanggal_pendek(date('Y-m-d')) ? 'Hari ini' : date('M', strtotime($a['date']))) ?></span>
                        </div>
                        <div>
                            <h3><?= e($a['title']) ?></h3>
                            <p class="agenda-meta">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 12h5v6h-2v-4h-3v-2Zm0-10a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                                <?= e($a['time'] ?? '') ?> &nbsp;
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                                <?= e($a['location'] ?? '') ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ===== PRESTASI ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Kebanggaan Kami</span>
                <h2 class="section-title">Prestasi <span class="text-accent">Siswa</span></h2>
            </div>
        </div>
        <div class="prestasi-grid">
            <?php foreach (array_slice($prestasiList, 0, 4) as $pr): ?>
                <div class="prestasi-card">
                    <span class="prestasi-medali">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16Zm-1 3h2v4.3l3.7 2.1-1 1.7-4.7-2.7V7Z"/></svg>
                    </span>
                    <h3><?= e($pr['title']) ?></h3>
                    <p class="prestasi-siswa"><?= e($pr['student']) ?></p>
                    <p class="prestasi-event"><?= e($pr['event']) ?></p>
                    <span class="prestasi-level"><?= e($pr['level']) ?> • <?= e($pr['year']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== MITRA INDUSTRI ===== -->
<section class="section">
    <div class="container">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Kerja Sama</span>
                <h2 class="section-title">Mitra <span class="text-accent">Industri</span></h2>
                <p class="section-sub">Kami bekerja sama dengan lebih dari 120 perusahaan untuk PKL, rekrutmen lulusan, dan penyelarasan kurikulum.</p>
            </div>
        </div>
        <div class="mitra-grid">
            <?php foreach ($mitraList as $m): ?>
                <div class="mitra-item">
                    <img src="<?= e(img_url($m['logo'])) ?>" alt="Logo <?= e($m['nama']) ?>" class="mitra-logo">
                    <span class="mitra-nama"><?= e($m['nama']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php';
