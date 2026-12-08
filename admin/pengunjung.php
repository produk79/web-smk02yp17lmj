<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/lacak.php';
admin_require_login(['administrator']);

$ringkas   = lacak_ringkasan();
$topKota   = lacak_top_kota(5);
$topNegara = lacak_top_negara(5);
$perangkat = lacak_perangkat_list(50);
$harian    = lacak_harian(7);

$kotaTeras  = $topKota[0]['kota'] ?? '—';
$kotaJml    = $topKota[0]['jml'] ?? 0;
$negaraTeras = $topNegara[0]['negara'] ?? '—';
$negaraJml  = $topNegara[0]['jml'] ?? 0;

admin_header('Analitik Pengunjung', 'pengunjung');
?>

<div class="admin-stat-grid">
    <div class="admin-stat admin-stat-biru">
        <span class="admin-stat-angka"><?= number_format($ringkas['total'], 0, ',', '.') ?></span>
        <span class="admin-stat-label">Total Kunjungan</span>
    </div>
    <div class="admin-stat admin-stat-hijau">
        <span class="admin-stat-angka"><?= number_format($ringkas['unik'], 0, ',', '.') ?></span>
        <span class="admin-stat-label">Device Unik (pengunjung)</span>
    </div>
    <div class="admin-stat admin-stat-amber">
        <span class="admin-stat-angka"><?= e(lacak_format_durasi($ringkas['rata'])) ?></span>
        <span class="admin-stat-label">Rata-rata Durasi per Kunjungan</span>
    </div>
    <div class="admin-stat admin-stat-ungu">
        <span class="admin-stat-angka"><?= e($kotaTeras) ?></span>
        <span class="admin-stat-label">Kota Terbanyak (<?= number_format($kotaJml, 0, ',', '.') ?> kunjungan)</span>
    </div>
</div>

<div class="admin-card">
    <h2>Asal Kota Terbanyak</h2>
    <?php if (!$topKota): ?>
        <p class="admin-hint">Belum ada data kunjungan.</p>
    <?php else: ?>
    <table class="admin-tabel">
        <thead><tr><th>#</th><th>Kota</th><th>Jumlah Kunjungan</th><th>Total Durasi</th></tr></thead>
        <tbody>
            <?php $no = 1; foreach ($topKota as $k): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><strong><?= e($k['kota']) ?></strong></td>
                <td><?= number_format($k['jml'], 0, ',', '.') ?></td>
                <td><?= e(lacak_format_durasi($k['durasi'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="admin-card">
    <h2>Asal Negara Terbanyak</h2>
    <?php if (!$topNegara): ?>
        <p class="admin-hint">Belum ada data kunjungan.</p>
    <?php else: ?>
    <table class="admin-tabel">
        <thead><tr><th>#</th><th>Negara</th><th>Jumlah Kunjungan</th><th>Total Durasi</th></tr></thead>
        <tbody>
            <?php $no = 1; foreach ($topNegara as $n): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><strong><?= e($n['negara']) ?></strong></td>
                <td><?= number_format($n['jml'], 0, ',', '.') ?></td>
                <td><?= e(lacak_format_durasi($n['durasi'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="admin-card">
    <h2>Durasi per Device</h2>
    <p class="admin-hint">Setiap device diwakili satu baris: berapa kali berkunjung, total lama berada di website, dan kapan terakhir aktif.</p>
    <?php if (!$perangkat): ?>
        <p class="admin-hint">Belum ada data kunjungan.</p>
    <?php else: ?>
    <table class="admin-tabel">
        <thead>
            <tr><th>Device</th><th>Perangkat</th><th>Asal</th><th>Kunjungan</th><th>Total Durasi</th><th>Terakhir Aktif</th></tr>
        </thead>
        <tbody>
            <?php foreach ($perangkat as $d): ?>
            <tr>
                <td><code><?= e(substr((string)$d['vid'], 0, 8)) ?>…</code></td>
                <td><?= e($d['perangkat']) ?></td>
                <td><?= e($d['kota']) ?>, <?= e($d['negara']) ?></td>
                <td><?= (int)$d['jml'] ?>×</td>
                <td><strong><?= e(lacak_format_durasi($d['durasi'])) ?></strong></td>
                <td><?= e($d['terakhir']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="admin-card">
    <h2>7 Hari Terakhir</h2>
    <?php if (!$harian): ?>
        <p class="admin-hint">Belum ada data kunjungan.</p>
    <?php else: ?>
    <table class="admin-tabel">
        <thead><tr><th>Tanggal</th><th>Kunjungan</th><th>Device Unik</th><th>Total Durasi</th></tr></thead>
        <tbody>
            <?php foreach ($harian as $h): ?>
            <tr>
                <td><strong><?= e($h['tanggal']) ?></strong></td>
                <td><?= number_format($h['jml'], 0, ',', '.') ?></td>
                <td><?= number_format($h['unik'], 0, ',', '.') ?></td>
                <td><?= e(lacak_format_durasi($h['durasi'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
