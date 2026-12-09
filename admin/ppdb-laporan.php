<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
admin_require_login(['administrator', 'tu']);

$rows = pendaftar_daftar();
$filter = (string)($_GET['status_bayar'] ?? 'semua');
if (in_array($filter, ['lunas', 'belum'], true)) $rows = array_values(array_filter($rows, fn($r) => ($r['status_bayar'] ?? 'belum') === $filter));

if (($_GET['format'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-administrasi-ppdb-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['No Pendaftaran', 'Nama', 'Asal Sekolah', 'Jalur', 'Pilihan 1', 'Status Seleksi', 'Status Pembayaran', 'Nominal', 'Tanggal Bayar', 'Catatan', 'Tanggal Daftar']);
    foreach ($rows as $r) fputcsv($out, [$r['no_pendaftaran'] ?? '', $r['nama_lengkap'] ?? '', $r['asal_sekolah'] ?? '', $r['jalur'] ?? '', $r['jurusan_1'] ?? '', $r['status'] ?? 'pending', $r['status_bayar'] ?? 'belum', $r['payment_nominal'] ?? 0, $r['payment_date'] ?? '', $r['payment_note'] ?? '', $r['created_at'] ?? '']);
    exit;
}

admin_header('Laporan Administrasi PPDB', 'ppdb-laporan');
?>
<div class="admin-card report-toolbar">
    <div><h2>Laporan Administrasi Pembayaran</h2><p class="admin-sub">Pilih ukuran kertas sebelum mencetak. Unduhan tersedia dalam format CSV.</p></div>
    <div class="report-actions">
        <label>Filter <select id="filterBayar"><option value="semua" <?= $filter === 'semua' ? 'selected' : '' ?>>Semua</option><option value="lunas" <?= $filter === 'lunas' ? 'selected' : '' ?>>Lunas</option><option value="belum" <?= $filter === 'belum' ? 'selected' : '' ?>>Belum Lunas</option></select></label>
        <label>Kertas <select id="ukuranKertas"><option value="A4">A4</option><option value="F4">F4</option><option value="A5">A5</option></select></label>
        <button type="button" class="admin-btn-primary" id="cetakLaporan">Cetak</button>
        <a class="admin-btn-secondary" href="<?= e(admin_url(base_path('/admin/ppdb-laporan.php'), ['status_bayar' => $filter, 'format' => 'csv'])) ?>">Unduh CSV</a>
    </div>
</div>
<div class="admin-card laporan-cetak" id="laporanCetak">
    <div class="laporan-kop"><h1><?= e(SITE_NAME) ?></h1><h2>Laporan Administrasi Pembayaran PPDB</h2><p>Dicetak: <?= e(date('d/m/Y H:i')) ?> &middot; Filter: <?= e($filter === 'semua' ? 'Semua' : ($filter === 'lunas' ? 'Lunas' : 'Belum Lunas')) ?></p></div>
    <table class="admin-table laporan-table"><thead><tr><th>No</th><th>Pendaftar</th><th>Asal Sekolah</th><th>Jalur</th><th>Pilihan 1</th><th>Status</th><th>Pembayaran</th><th>Nominal</th><th>Tgl Bayar</th><th>Catatan</th></tr></thead><tbody>
    <?php if (!$rows): ?><tr><td colspan="10" class="admin-kosong">Belum ada data.</td></tr><?php endif; ?>
    <?php foreach ($rows as $r): ?><tr><td><?= e($r['no_pendaftaran'] ?? '-') ?></td><td><?= e($r['nama_lengkap'] ?? '-') ?></td><td><?= e($r['asal_sekolah'] ?? '-') ?></td><td><?= e($r['jalur'] ?? '-') ?></td><td><?= e($r['jurusan_1'] ?? '-') ?></td><td><?= e($r['status'] ?? 'pending') ?></td><td><?= e(($r['status_bayar'] ?? 'belum') === 'lunas' ? 'Lunas' : 'Belum Lunas') ?></td><td>Rp <?= e(number_format((int)($r['payment_nominal'] ?? 0), 0, ',', '.')) ?></td><td><?= e($r['payment_date'] ?? '-') ?></td><td><?= e($r['payment_note'] ?? '-') ?></td></tr><?php endforeach; ?>
    </tbody></table>
</div>
<script>
(function(){var f=document.getElementById('filterBayar'); if(f)f.addEventListener('change',function(){location.href='?status_bayar='+encodeURIComponent(f.value)}); var k=document.getElementById('ukuranKertas'); var c=document.getElementById('cetakLaporan'); if(c)c.addEventListener('click',function(){document.body.dataset.paper=k.value; var size=k.value==='F4'?'215.9mm 330mm portrait':(k.value==='A5'?'A5 portrait':'A4 portrait');document.documentElement.style.setProperty('--print-size',size);window.print();});})();
</script>
<?php admin_footer(); ?>
