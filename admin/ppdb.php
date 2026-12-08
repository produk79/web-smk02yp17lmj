<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/ppdb.php');
$ppdb = konten_ppdb();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }

    $tanggal = trim((string)($_POST['tanggal_tutup'] ?? ''));
    $jam = trim((string)($_POST['jam_tutup'] ?? ''));
    $kuota = (int)($_POST['kuota'] ?? 0);
    $info = trim((string)($_POST['info'] ?? ''));

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $formError[] = 'Tanggal tutup wajib diisi dengan format benar (YYYY-MM-DD).';
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $jam)) $formError[] = 'Jam tutup wajib diisi dengan format JJ:MM:DD.';
    if ($kuota < 1) $formError[] = 'Kuota pendaftar minimal 1.';

    if (!$formError) {
        konten_ppdb_simpan([
            'tanggal_tutup' => $tanggal, 'jam_tutup' => $jam, 'kuota' => $kuota, 'info' => $info,
        ]);
        admin_flash_set('sukses', 'Pengaturan PPDB berhasil disimpan.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $ppdb = ['tanggal_tutup' => $tanggal, 'jam_tutup' => $jam, 'kuota' => $kuota, 'info' => $info];
}

$pendaftar = jumlah_pendaftar();
$sisaKuota = max(0, (int)$ppdb['kuota'] - $pendaftar);
admin_header('Pengaturan PPDB', 'ppdb');
?>

<div class="admin-card">
    <h2>Pengaturan Pendaftaran (PPDB)</h2>
    <p class="admin-hint">
        Batas waktu di bawah dipakai untuk penghitung mundur di beranda dan informasi di halaman PPDB.
        Kuota menentukan sisa kursi yang ditampilkan kepada calon siswa.
    </p>

    <?php if ($formError): ?>
        <ul class="admin-alert admin-alert-gagal admin-alert-list">
            <?php foreach ($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" class="admin-form" action="<?= e($baseUrl) ?>">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">

        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="tanggal_tutup">Tanggal Penutupan <span class="wajib">*</span></label>
                <input type="date" id="tanggal_tutup" name="tanggal_tutup" required value="<?= e($ppdb['tanggal_tutup']) ?>">
            </div>
            <div class="admin-field">
                <label for="jam_tutup">Jam Penutupan <span class="wajib">*</span></label>
                <input type="time" id="jam_tutup" name="jam_tutup" required step="1" value="<?= e(preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $ppdb['jam_tutup']) ? substr($ppdb['jam_tutup'], 0, 5) : '23:59') ?>">
            </div>
        </div>

        <div class="admin-field">
            <label for="kuota">Kuota Pendaftar <span class="wajib">*</span></label>
            <input type="number" id="kuota" name="kuota" required min="1" max="100000" value="<?= (int)$ppdb['kuota'] ?>">
            <small>Sudah terdaftar: <strong><?= number_format($pendaftar, 0, ',', '.') ?></strong> calon siswa — sisa kuota: <strong><?= number_format($sisaKuota, 0, ',', '.') ?></strong>.</small>
        </div>

        <div class="admin-field">
            <label for="info">Informasi Singkat (tampil di halaman PPDB)</label>
            <textarea id="info" name="info" rows="3"
                      placeholder="Contoh: Gelombang 1 dibuka 12 Januari — 28 Februari 2027. Gratis biaya pendaftaran!"><?= e($ppdb['info']) ?></textarea>
        </div>

        <div class="admin-form-aksi">
            <button type="submit" class="admin-btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>

<div class="admin-card">
    <h2>Pintasan Terkait</h2>
    <p class="admin-hint">
        <a href="<?= e(base_path('/admin/pendaftar.php')) ?>">Kelola data pendaftar &rarr;</a> —
        <a href="<?= e(url_pages('ppdb.php')) ?>" target="_blank" rel="noopener">Lihat halaman PPDB &rarr;</a>
    </p>
</div>

<?php admin_footer(); ?>
