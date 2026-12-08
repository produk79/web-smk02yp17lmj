<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

$pageTitle = 'PPDB ' . ((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) . '/' . ((int)explode('/', SITE_TAHUN_AJARAN)[0] + 2);
$activeNav = 'ppdb.php';
$ppdb = konten_ppdb();
$jalurPpdb = konten_jenis_ppdb();
$jadwalPpdb = konten_jadwal_ppdb();
$sekolahPpdb = sekolah_info();

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero page-hero-ppdb" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <span class="hero-badge">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8-6.1-3.4-6.1 3.4 1.4-6.8L2.2 9.1l6.9-.8Z"/></svg>
            Tahun Ajaran <?= e($pageTitle) ?>
        </span>
        <h1>Pendaftaran Peserta Didik Baru</h1>
        <p class="page-hero-desc"><?= e($ppdb['info']) ?></p>
        <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent btn-lg">Isi Formulir PPDB</a>
        <a href="<?= url_pages('cek-status.php') ?>" class="btn btn-outline-light btn-lg">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M15.5 14h-.8l-.3-.3a6.5 6.5 0 1 0-.7.7l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14Z"/></svg>
            Cek Status Pendaftaran
        </a>
        <a href="#jalur" class="btn btn-outline-light btn-lg">Lihat Jalur Pendaftaran</a>
    </div>
</section>

<!-- Alur -->
<section class="section">
    <div class="container">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Langkah Mudah</span>
                <h2 class="section-title">Alur <span class="text-accent">Pendaftaran</span></h2>
            </div>
        </div>
        <div class="alur-grid">
            <?php
            $alur = [
                ['no' => '1', 't' => 'Daftar Online', 'd' => 'Isi formulir pendaftaran online melalui panitia PPDB atau website sekolah.'],
                ['no' => '2', 't' => 'Unggah Berkas', 'd' => 'Unggah ijazah/SKL, kartu keluarga, dan pas foto sesuai ketentuan.'],
                ['no' => '3', 't' => 'Verifikasi', 'd' => 'Panitia memverifikasi kelengkapan berkas dalam 2×24 jam kerja.'],
                ['no' => '4', 't' => 'Tes & Wawancara', 'd' => 'Mengikuti tes potensi akademik dan wawancara sesuai jadwal yang ditentukan.'],
                ['no' => '5', 't' => 'Pengumuman', 'd' => 'Hasil seleksi diumumkan melalui website dan WhatsApp resmi sekolah.'],
                ['no' => '6', 't' => 'Daftar Ulang', 'd' => 'Calon siswa yang lolos melakukan daftar ulang dan pengukuran seragam.'],
            ];
            foreach ($alur as $a):
            ?>
                <div class="alur-card">
                    <span class="alur-no"><?= $a['no'] ?></span>
                    <h3><?= $a['t'] ?></h3>
                    <p><?= $a['d'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Jalur -->
<section class="section section-alt" id="jalur">
    <div class="container">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Pilihan Pendaftaran</span>
                <h2 class="section-title">Jalur <span class="text-accent">PPDB</span></h2>
            </div>
        </div>
        <?php if (!$jalurPpdb): ?>
            <p class="admin-kosong" style="text-align:center">Belum ada jalur PPDB yang ditambahkan.</p>
        <?php else: ?>
        <div class="jalur-grid">
            <?php foreach ($jalurPpdb as $i => $j): ?>
                <?php
                $syaratList = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)($j['syarat'] ?? '')))));
                $biaya = ($j['biaya_mode'] ?? 'gratis') === 'nominal'
                    ? 'Rp' . number_format((int)($j['biaya_nominal'] ?? 0), 0, ',', '.')
                    : 'Gratis';
                ?>
                <div class="jalur-card<?= $i === 1 ? ' jalur-unggulan' : '' ?>">
                    <span class="jalur-ikon"><?= e($j['ikon'] ?: '📋') ?></span>
                    <h3><?= e($j['nama']) ?></h3>
                    <p><?= e($j['deskripsi']) ?></p>
                    <ul>
                        <?php foreach (array_slice($syaratList, 0, 3) as $s): ?>
                            <li><?= e($s) ?></li>
                        <?php endforeach; ?>
                        <li>Biaya pendaftaran: <strong><?= e($biaya) ?></strong></li>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Jadwal & Syarat -->
<section class="section">
    <div class="container dua-kolom">
        <div>
            <div class="section-head">
                <div>
                    <span class="section-eyebrow">Penting</span>
                    <h2 class="section-title">Jadwal <span class="text-accent">Seleksi</span></h2>
                </div>
            </div>
            <div class="tabel-wrap">
                <table class="tabel-jadwal">
                    <thead>
                        <tr><th>Tahapan</th><th>Waktu</th></tr>
                    </thead>
                    <tbody>
                        <?php if (!$jadwalPpdb): ?>
                            <tr><td colspan="2">Belum ada jadwal PPDB.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($jadwalPpdb as $jd): ?>
                            <?php
                            $mulai = !empty($jd['mulai']) ? tanggal_id($jd['mulai']) : '';
                            $selesai = !empty($jd['selesai']) ? tanggal_id($jd['selesai']) : '';
                            $waktu = $mulai;
                            if ($selesai !== '' && $selesai !== $mulai) $waktu .= ' — ' . $selesai;
                            ?>
                            <tr>
                                <td><?= e($jd['tahapan']) ?></td>
                                <td><?= e($waktu ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="section-head">
                <div>
                    <span class="section-eyebrow">Persyaratan</span>
                    <h2 class="section-title">Dokumen <span class="text-accent">Wajib</span></h2>
                </div>
            </div>
            <ul class="checklist checklist-lg">
                <li>Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL) asli</li>
                <li>Fotokopi Kartu Keluarga (KK)</li>
                <li>Fotokopi akta kelahiran</li>
                <li>Pas foto berwarna 3×4 sebanyak 4 lembar</li>
                <li>Fotokopi KIP/PKH (khusus jalur afirmasi)</li>
                <li>Piagam/sertifikat prestasi (khusus jalur prestasi)</li>
                <li>Mengisi formulir pendaftaran online</li>
            </ul>
            <div class="info-box">
                <strong>Biaya Pendaftaran: GRATIS</strong>
                <p>Tidak ada pungutan apa pun selama proses seleksi. Waspadai penipuan yang mengatasnamakan panitia PPDB.</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section-alt">
    <div class="container faq-wrap">
        <div class="section-head center">
            <div>
                <span class="section-eyebrow">Tanya Jawab</span>
                <h2 class="section-title">Pertanyaan yang Sering <span class="text-accent">Ditanyakan</span></h2>
            </div>
        </div>
        <div class="faq-list">
            <details class="faq-item">
                <summary>Apakah ada asrama untuk siswa dari luar kota?</summary>
                <p>Tersedia asrama putra dan putri dengan kapasitas terbatas (120 kamar) yang diprioritaskan bagi siswa dari luar Kota Malang dan penerima beasiswa.</p>
            </details>
            <details class="faq-item">
                <summary>Berapa biaya SPP per bulan?</summary>
                <p>SPP sebesar Rp250.000/bulan dengan kebijakan keringanan bagi siswa kurang mampu. Tersedia beasiswa prestasi, beasiswa KIP, dan beasiswa mitra industri.</p>
            </details>
            <details class="faq-item">
                <summary>Apakah ada program magang ke luar negeri?</summary>
                <p>Ya, sekolah memiliki program magang industri ke Jepang dan Malaysia bagi siswa kelas XII terpilih melalui seleksi bahasa dan kompetensi.</p>
            </details>
            <details class="faq-item">
                <summary>Bagaimana prospek kerja lulusan?</summary>
                <p>85% lulusan terserap di dunia kerja dalam 6 bulan pertama melalui Bursa Kerja Khusus (BKK) yang bekerja sama dengan 120+ perusahaan mitra.</p>
            </details>
            <details class="faq-item">
                <summary>Apakah bisa melanjutkan kuliah setelah lulus SMK?</summary>
                <p>Tentu. Lulusan SMK dapat melanjutkan ke perguruan tinggi melalui jalur SNBP, SNBT, maupun jalur mandiri. Sekolah menyediakan bimbingan khusus bagi siswa yang ingin kuliah.</p>
            </details>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container">
        <div class="ppdb-cta">
            <div>
                <h2>Siap Bergabung Bersama <?= e(SITE_SHORT) ?>?</h2>
                <p>Isi formulir pendaftaran online sekarang, atau hubungi panitia PPDB untuk bantuan.</p>
            </div>
            <div class="hero-actions">
                <a href="<?= url_pages('daftar-ppdb.php') ?>" class="btn btn-accent btn-lg">Isi Formulir Pendaftaran</a>
                <?php $waPpdb = preg_replace('/[^0-9]/', '', (string)($sekolahPpdb['telepon'] ?? SITE_HP)); ?>
                <?php if ($waPpdb !== ''): ?>
                <a href="https://wa.me/<?= e($waPpdb) ?>?text=Halo%20Panitia%20PPDB%2C%20saya%20ingin%20bertanya%20tentang%20pendaftaran" target="_blank" rel="noopener" class="btn btn-light btn-lg">Chat Panitia PPDB</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
