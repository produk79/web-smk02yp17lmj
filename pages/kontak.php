<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'Kontak';
$activeNav = 'kontak.php';
$sekolah = sekolah_info();
$sosmedSekolah = $sekolah['sosmed'] ?? [];

$notif = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $isi    = trim($_POST['isi'] ?? '');
    $jebakan = $_POST['website'] ?? ''; // honeypot anti-spam

    if ($jebakan !== '') {
        $error = 'Pesan gagal terkirim. Silakan coba lagi.';
    } elseif ($nama === '' || $email === '' || $isi === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Mohon lengkapi semua kolom dengan benar (termasuk alamat email yang valid).';
    } elseif (mb_strlen($isi) < 10) {
        $error = 'Pesan terlalu pendek (minimal 10 karakter).';
    } else {
        try {
            simpan_pesan($nama, $email, $subjek, $isi);
            $notif = 'Terima kasih, ' . e($nama) . '! Pesan Anda telah kami terima dan akan dibalas maksimal 2×24 jam kerja.';
        } catch (Exception $ex) {
            $error = 'Pesan gagal disimpan: ' . $ex->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('img/gedung.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Hubungi Kami</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Kontak</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container kontak-grid">
        <div>
            <span class="section-eyebrow">Kontak</span>
            <h2 class="section-title">Mari <span class="text-accent">Terhubung</span> dengan Kami</h2>
            <p>Punya pertanyaan tentang PPDB, jurusan, atau kerja sama industri? Jangan ragu menghubungi kami melalui kanal berikut atau isi formulir di samping.</p>

            <div class="kontak-card-list">
                <div class="kontak-card">
                    <span class="kontak-ikon">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                    </span>
                    <div>
                        <h3>Alamat</h3>
                        <p><?= e(sekolah_alamat_lengkap($sekolah) ?: SITE_ALAMAT) ?></p>
                        <?php $mapsUrl = sekolah_maps_url($sekolah); ?>
                        <?php if ($mapsUrl !== ''): ?><a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener" class="link-more">Buka di Google Maps</a><?php endif; ?>
                    </div>
                </div>
                <div class="kontak-card">
                    <span class="kontak-ikon">
                        <?= sosmed_icon_svg('phone', 22) ?>
                    </span>
                    <div>
                        <h3>Telepon / WhatsApp</h3>
                        <p>
                            <?php if (!empty($sekolah['telepon'])): ?><a href="<?= tel_link($sekolah['telepon']) ?>"><?= e($sekolah['telepon']) ?></a><?php endif; ?>
                            <?php $wa = preg_replace('/[^0-9]/', '', (string)($sekolah['telepon'] ?? SITE_HP)); ?>
                            <?php if ($wa !== ''): ?> · <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
                        </p>
                    </div>
                </div>
                <div class="kontak-card">
                    <span class="kontak-ikon">
                        <?= sosmed_icon_svg('email', 22) ?>
                    </span>
                    <div>
                        <h3>Email</h3>
                        <p><a href="mailto:<?= e($sekolah['email'] ?? SITE_EMAIL) ?>"><?= e($sekolah['email'] ?? SITE_EMAIL) ?></a></p>
                    </div>
                </div>
                <?php if ($sosmedSekolah): ?>
                <div class="kontak-card">
                    <span class="kontak-ikon"><?= sosmed_icon_svg('website', 22) ?></span>
                    <div>
                        <h3>Media Sosial</h3>
                        <p>
                            <?php $sosmedTampil = array_values(array_filter($sosmedSekolah, fn($sm) => !empty($sm['url']))); ?>
                            <?php foreach ($sosmedTampil as $i => $sm): ?>
                                <?php if ($i): ?> · <?php endif; ?>
                                <a href="<?= e($sm['url']) ?>" target="_blank" rel="noopener"><?= e($sm['nama']) ?></a>
                            <?php endforeach; ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>
                <div class="kontak-card">
                    <span class="kontak-ikon">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12 12h5v6h-2v-4h-3v-2Zm0-10a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
                    </span>
                    <div>
                        <h3>Jam Layanan</h3>
                        <p>Senin—Jumat: 07.00—15.30 WIB<br>Sabtu: 07.00—12.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-wrap">
            <?php if ($notif): ?>
                <div class="alert alert-ok"><?= $notif ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-err"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url_pages('kontak.php') ?>" class="kontak-form" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="subjek">Subjek</label>
                    <input type="text" id="subjek" name="subjek" value="<?= e($_POST['subjek'] ?? '') ?>" placeholder="Contoh: Pertanyaan PPDB">
                </div>
                <div class="form-group">
                    <label for="isi">Pesan *</label>
                    <textarea id="isi" name="isi" rows="6" required placeholder="Tulis pesan Anda di sini..."><?= e($_POST['isi'] ?? '') ?></textarea>
                </div>
                <!-- Honeypot anti-spam: jangan diisi manusia -->
                <input type="text" name="website" value="" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
                <button type="submit" class="btn btn-accent btn-lg btn-block">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
