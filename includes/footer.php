<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';
$jurusanFooter = get_jurusan();
$sekolahFooter = sekolah_info();
$sosmedFooter = $sekolahFooter['sosmed'] ?? [];
$mapsEmbed = sekolah_maps_embed($sekolahFooter);
$mapsUrl = sekolah_maps_url($sekolahFooter);
?>
</main>

<!-- ===== CTA PPDB ===== -->
<section class="cta-band">
    <div class="container cta-band-inner">
        <div>
            <h2>Mau Jadi Bagian dari Keluarga Besar <?= e(SITE_SHORT) ?>?</h2>
            <p>Pendaftaran Peserta Didik Baru Tahun Ajaran <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?>/<?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 2) ?> telah dibuka. Kuota terbatas!</p>
        </div>
        <a href="<?= url_pages('ppdb.php') ?>" class="btn btn-light btn-lg">Info &amp; Daftar PPDB</a>
    </div>
</section>

<!-- ===== Footer ===== -->
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-about">
            <a href="<?= base_path('/') ?>" class="brand brand-footer">
                <img src="<?= e(!empty($sekolahFooter['logo']) ? img_url($sekolahFooter['logo']) : asset('img/logo.svg')) ?>" alt="Logo" width="44" height="44">
                <span class="brand-text">
                    <strong><?= e($sekolahFooter['nama'] ?? SITE_NAME) ?></strong>
                    <small><?= e(SITE_TAGLINE) ?></small>
                </span>
            </a>
            <p><?= e($sekolahFooter['nama'] ?? SITE_NAME) ?> adalah sekolah menengah kejuruan yang berkomitmen mencetak lulusan terampil, berkarakter, dan siap kerja melalui pembelajaran berbasis industri serta penguatan pendidikan karakter.</p>
            <div class="footer-socmed">
                <?php foreach ($sosmedFooter as $sm): ?>
                    <?php if (empty($sm['url'])) continue; ?>
                    <a href="<?= e($sm['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($sm['nama']) ?>">
                        <?= sosmed_icon_svg($sm['ikon'] ?? 'website', 16) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="footer-col">
            <h4>Tautan Cepat</h4>
            <ul>
                <li><a href="<?= base_path('/') ?>">Beranda</a></li>
                <li><a href="<?= url_pages('profil.php') ?>">Profil Sekolah</a></li>
                <li><a href="<?= url_pages('berita.php') ?>">Berita Terbaru</a></li>
                <li><a href="<?= url_pages('pengumuman.php') ?>">Pengumuman</a></li>
                <li><a href="<?= url_pages('galeri.php') ?>">Galeri Kegiatan</a></li>
                <li><a href="<?= url_pages('ppdb.php') ?>">PPDB <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?></a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Kompetensi Keahlian</h4>
            <ul>
                <?php foreach ($jurusanFooter as $j): ?>
                    <li><a href="<?= url_pages('jurusan.php') ?>#<?= e($j['slug']) ?>"><?= e($j['short_name']) ?> — <?= e($j['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <ul class="footer-contact">
                <?php if (!empty($sekolahFooter['alamat'])): ?>
                <li>
                    <?= sosmed_icon_svg('location', 16) ?>
                    <span><?= e(implode(', ', array_filter([$sekolahFooter['alamat'] ?? '', $sekolahFooter['kelurahan'] ?? '', $sekolahFooter['kecamatan'] ?? '', $sekolahFooter['kota_kab'] ?? '', $sekolahFooter['provinsi'] ?? '']))) ?></span>
                </li>
                <?php endif; ?>
                <?php if (!empty($sekolahFooter['telepon'])): ?>
                <li>
                    <?= sosmed_icon_svg('phone', 16) ?>
                    <span><a href="<?= tel_link($sekolahFooter['telepon']) ?>"><?= e($sekolahFooter['telepon']) ?></a><?php if (!empty($sekolahFooter['email'])): ?><br><a href="mailto:<?= e($sekolahFooter['email']) ?>"><?= e($sekolahFooter['email']) ?></a><?php endif; ?></span>
                </li>
                <?php elseif (!empty($sekolahFooter['email'])): ?>
                <li>
                    <?= sosmed_icon_svg('email', 16) ?>
                    <a href="mailto:<?= e($sekolahFooter['email']) ?>"><?= e($sekolahFooter['email']) ?></a>
                </li>
                <?php endif; ?>
            </ul>
            <?php if ($mapsEmbed !== ''): ?>
            <details class="footer-map footer-map-inline">
                <summary>Lokasi Sekolah <span>Lihat peta</span></summary>
                <div class="footer-map-frame">
                    <iframe src="<?= e($mapsEmbed) ?>" width="100%" height="150" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi <?= e($sekolahFooter['nama'] ?? SITE_NAME) ?>"></iframe>
                </div>
                <?php if ($mapsUrl !== ''): ?><p class="footer-map-link"><a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener">Buka di Google Maps &rarr;</a></p><?php endif; ?>
            </details>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>© <?= date('Y') ?> <?= e($sekolahFooter['nama'] ?? SITE_NAME) ?>. Seluruh hak cipta dilindungi.</p>
            <p><a href="<?= url_pages('login.php') ?>" class="footer-admin-link">Login</a></p>
        </div>
    </div>
</footer>

<button class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 4l8 8h-5v8h-6v-8H4l8-8Z"/></svg>
</button>

<!-- Lightbox galeri -->
<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox-close" id="lightboxClose" aria-label="Tutup">&times;</button>
    <figure>
        <img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="" id="lightboxImg">
        <figcaption id="lightboxCaption"></figcaption>
    </figure>
</div>

<?php $lacakId = $GLOBALS['lacak_id'] ?? null; ?>
<?php if ($lacakId): ?>
<script>window.LACAK = { id: <?= (int)$lacakId ?>, url: <?= json_encode(base_path('/lacak-pengunjung.php')) ?> };</script>
<?php endif; ?>
<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
