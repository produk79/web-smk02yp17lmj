<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/pesan.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ((string)($_POST['mode'] ?? '') === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        pesan_hapus($id);
        admin_flash_set('sukses', 'Pesan berhasil dihapus.');
    }
    header('Location: ' . $baseUrl);
    exit;
}

$daftar = pesan_daftar();
$bukaId = (int)qs('lihat');
$buka = null;
if ($bukaId) {
    foreach ($daftar as $p) {
        if ((int)$p['id'] === $bukaId) { $buka = $p; break; }
    }
}

admin_header('Pesan Kontak', 'pesan');
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Pesan dari Form Kontak <span class="admin-count"><?= count($daftar) ?></span></h2>
    </div>

    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada pesan masuk dari pengunjung website.</p>
    <?php elseif ($buka): ?>
        <div class="admin-card-head">
            <h2>Detail Pesan</h2>
            <a href="<?= e($baseUrl) ?>" class="admin-btn-batal">&larr; Kembali</a>
        </div>
        <table class="admin-tabel admin-tabel-detail">
            <tbody>
                <tr><th>Nama</th><td><?= e($buka['nama']) ?></td></tr>
                <tr><th>Email</th><td><?= e($buka['email']) ?></td></tr>
                <tr><th>Subjek</th><td><?= e($buka['subjek']) ?></td></tr>
                <tr><th>Waktu</th><td><?= e($buka['created_at']) ?></td></tr>
                <tr><th>Isi Pesan</th><td style="white-space:pre-wrap"><?= e($buka['isi']) ?></td></tr>
            </tbody>
        </table>
        <div class="admin-form-aksi" style="margin-top:14px">
            <a href="mailto:<?= e($buka['email']) ?>" class="admin-btn-primary">Balas via Email</a>
            <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                    data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$buka['id'] ?>"
                    data-label="pesan dari &quot;<?= e($buka['nama']) ?>&quot;">Hapus Pesan</button>
        </div>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Waktu</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $p): ?>
                        <tr>
                            <td>
                                <strong class="admin-judul"><?= e($p['nama']) ?></strong><br>
                                <small><?= e($p['email']) ?></small>
                            </td>
                            <td><?= e(cuplikan($p['subjek'], 50)) ?></td>
                            <td class="admin-tanggal"><?= e($p['created_at']) ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['lihat' => (int)$p['id']])) ?>" class="admin-btn-kecil">Baca</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$p['id'] ?>"
                                        data-label="pesan dari &quot;<?= e($p['nama']) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
