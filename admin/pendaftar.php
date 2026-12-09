<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
admin_require_login(['administrator', 'tu']);

$no = trim((string)($_GET['no'] ?? ''));

// Ubah status seleksi & verifikasi administrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'status') {
    $noStatus = trim((string)($_POST['no'] ?? ''));
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan coba lagi.');
    } else {
        $status = (string)($_POST['status'] ?? '');
        $bayar  = (string)($_POST['status_bayar'] ?? '');
        $nominal = (int)($_POST['payment_nominal'] ?? 0);
        $paymentDate = trim((string)($_POST['payment_date'] ?? ''));
        $paymentNote = trim((string)($_POST['payment_note'] ?? ''));
        if ($noStatus !== '') {
            if (in_array($status, ['pending', 'lolos', 'belum_lolos'], true)) {
                pendaftar_set_status($noStatus, $status);
            }
            if (in_array($bayar, ['lunas', 'belum'], true)) {
                pendaftar_set_pembayaran($noStatus, $bayar, $nominal, $paymentDate, $paymentNote);
            }
            admin_flash_set('sukses', 'Status pendaftar ' . $noStatus . ' berhasil diperbarui.');
        }
    }
    header('Location: ' . base_path('/admin/pendaftar.php') . ($noStatus !== '' ? '?no=' . rawurlencode($noStatus) : ''));
    exit;
}

$statusLabel = ['pending' => 'Menunggu Verifikasi', 'lolos' => 'Lolos Seleksi', 'belum_lolos' => 'Belum Lolos'];
$statusKelas = ['pending' => 'badge-status-pending', 'lolos' => 'badge-status-lolos', 'belum_lolos' => 'badge-status-belum'];
$bayarLabel  = ['lunas' => 'Lunas', 'belum' => 'Belum Lunas'];
$bayarKelas  = ['lunas' => 'badge-bayar-lunas', 'belum' => 'badge-bayar-belum'];

if ($no !== '') {
    $detail = pendaftar_by_no($no);
    if (!$detail) {
        admin_flash_set('gagal', 'Pendaftar dengan nomor "' . $no . '" tidak ditemukan.');
        header('Location: ' . base_path('/admin/pendaftar.php'));
        exit;
    }
    admin_header('Detail Pendaftar', 'pendaftar');
    ?>
    <div class="admin-card">
        <p><a href="<?= e(base_path('/admin/pendaftar.php')) ?>" class="admin-link">&larr; Kembali ke daftar pendaftar</a></p>
        <div class="admin-detail-head">
            <div>
                <h2><?= e($detail['nama_lengkap']) ?></h2>
                <p>No. Pendaftaran: <strong><?= e($detail['no_pendaftaran']) ?></strong> — Daftar: <?= e($detail['created_at'] ?? '-') ?></p>
            </div>
            <span class="badge-status <?= e($statusKelas[$detail['status'] ?? 'pending'] ?? 'badge-status-pending') ?>">
                <?= e($statusLabel[$detail['status'] ?? 'pending'] ?? 'Menunggu Verifikasi') ?>
            </span>
            <span class="badge-status <?= e($bayarKelas[$detail['status_bayar'] ?? 'belum'] ?? 'badge-bayar-belum') ?>">
                Administrasi: <?= e($bayarLabel[$detail['status_bayar'] ?? 'belum'] ?? 'Belum Lunas') ?>
            </span>
        </div>

        <form method="post" action="" class="admin-status-form">
            <input type="hidden" name="mode" value="status">
            <input type="hidden" name="no" value="<?= e($detail['no_pendaftaran']) ?>">
            <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
            <label for="status">Status Seleksi</label>
            <select name="status" id="status">
                <option value="pending" <?= ($detail['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                <option value="lolos" <?= ($detail['status'] ?? '') === 'lolos' ? 'selected' : '' ?>>Lolos</option>
                <option value="belum_lolos" <?= ($detail['status'] ?? '') === 'belum_lolos' ? 'selected' : '' ?>>Belum Lolos</option>
            </select>
            <label for="status_bayar">Verifikasi Administrasi</label>
            <select name="status_bayar" id="status_bayar">
                <option value="belum" <?= ($detail['status_bayar'] ?? '') === 'belum' ? 'selected' : '' ?>>Belum Lunas</option>
                <option value="lunas" <?= ($detail['status_bayar'] ?? '') === 'lunas' ? 'selected' : '' ?>>Lunas</option>
            </select>
            <label for="payment_nominal">Nominal (Rp)</label><input type="number" min="0" step="1000" name="payment_nominal" id="payment_nominal" value="<?= (int)($detail['payment_nominal'] ?? 0) ?>">
            <label for="payment_date">Tanggal Bayar</label><input type="date" name="payment_date" id="payment_date" value="<?= e($detail['payment_date'] ?? '') ?>">
            <label for="payment_note">Catatan</label><input type="text" name="payment_note" id="payment_note" maxlength="160" value="<?= e($detail['payment_note'] ?? '') ?>">
            <button type="submit" class="admin-btn-primary">Simpan Status</button>
        </form>
    </div>

    <div class="admin-card">
        <h2>Data Calon Siswa</h2>
        <table class="admin-tabel admin-tabel-detail">
            <tbody>
                <tr><th>NISN</th><td><?= e($detail['nisn'] ?? '-') ?></td></tr>
                <tr><th>Username Login</th><td><?= e($detail['username'] ?? '-') ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= e(($detail['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-laki') ?></td></tr>
                <tr><th>Tempat, Tanggal Lahir</th><td><?= e($detail['tempat_lahir'] ?? '-') ?>, <?= e($detail['tanggal_lahir'] ?? '-') ?></td></tr>
                <tr><th>Asal Sekolah</th><td><?= e($detail['asal_sekolah'] ?? '-') ?></td></tr>
                <tr><th>Jalur</th><td><?= e(strtoupper($detail['jalur'] ?? '-')) ?></td></tr>
                <tr><th>Pilihan 1 / 2</th><td><?= e($detail['jurusan_1'] ?? '-') ?> / <?= e($detail['jurusan_2'] ?? '-') ?></td></tr>
                <tr><th>Administrasi</th><td>Rp <?= e(number_format((int)($detail['payment_nominal'] ?? 0), 0, ',', '.')) ?> — <?= e($detail['payment_date'] ?? '-') ?> — <?= e($detail['payment_note'] ?? '-') ?></td></tr>
                <tr><th>Email</th><td><?= e($detail['email'] ?? '-') ?></td></tr>
                <tr><th>No. HP</th><td><?= e($detail['no_hp'] ?? '-') ?></td></tr>
                <tr><th>Alamat</th><td><?= e(($detail['alamat_lengkap'] ?? '') . ', RT/RW ' . ($detail['rt_rw'] ?? '-') . ', ' . ($detail['kelurahan'] ?? '') . ', ' . ($detail['kecamatan'] ?? '') . ', ' . ($detail['kab_kota'] ?? '') . ', ' . ($detail['provinsi'] ?? '') . ' ' . ($detail['kode_pos'] ?? '')) ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h2>Data Orang Tua</h2>
        <table class="admin-tabel admin-tabel-detail">
            <tbody>
                <tr><th>Ayah</th><td><?= e($detail['nama_ayah'] ?? '-') ?> — <?= e($detail['pekerjaan_ayah'] ?? '-') ?> — <?= e($detail['hp_ayah'] ?? '-') ?></td></tr>
                <tr><th>Ibu</th><td><?= e($detail['nama_ibu'] ?? '-') ?> — <?= e($detail['pekerjaan_ibu'] ?? '-') ?> — <?= e($detail['hp_ibu'] ?? '-') ?></td></tr>
                <tr><th>Hobi</th><td><?= e($detail['hobi'] ?? '-') ?></td></tr>
                <tr><th>Minat &amp; Bakat</th><td><?= e($detail['minat_bakat'] ?? '-') ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h2>Berkas</h2>
        <div class="admin-berkas-grid">
            <figure>
                <img src="<?= e(img_url($detail['foto'] ?? '')) ?>" alt="Pas foto" class="admin-berkas-img">
                <figcaption>Pas Foto</figcaption>
            </figure>
            <figure>
                <img src="<?= e(img_url($detail['kk'] ?? '')) ?>" alt="Kartu Keluarga" class="admin-berkas-img">
                <figcaption>Kartu Keluarga</figcaption>
            </figure>
        </div>
    </div>
    <?php
    admin_footer();
    exit;
}

$daftar = pendaftar_daftar();
admin_header('Pendaftar PPDB', 'pendaftar');
?>

<div class="admin-card">
    <h2>Daftar Pendaftar (<?= count($daftar) ?>)</h2>
    <div class="admin-tabel-wrap">
        <table class="admin-tabel">
            <thead>
                <tr>
                    <th>No. Pendaftaran</th>
                    <th>Nama</th>
                    <th>Asal Sekolah</th>
                    <th>Pilihan 1</th>
                    <th>Jalur</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$daftar): ?>
                    <tr><td colspan="7" class="admin-tabel-kosong">Belum ada pendaftar.</td></tr>
                <?php endif; ?>
                <?php foreach ($daftar as $d): ?>
                    <tr>
                        <td><strong><?= e($d['no_pendaftaran'] ?? '-') ?></strong></td>
                        <td><?= e($d['nama_lengkap'] ?? '-') ?></td>
                        <td><?= e($d['asal_sekolah'] ?? '-') ?></td>
                        <td><?= e($d['jurusan_1'] ?? '-') ?></td>
                        <td><?= e($d['jalur'] ?? '-') ?></td>
                        <td>
                            <span class="badge-status <?= e($statusKelas[$d['status'] ?? 'pending'] ?? 'badge-status-pending') ?>">
                                <?= e($statusLabel[$d['status'] ?? 'pending'] ?? 'Menunggu Verifikasi') ?>
                            </span>
                            <span class="badge-status <?= e($bayarKelas[$d['status_bayar'] ?? 'belum'] ?? 'badge-bayar-belum') ?>">
                                <?= e($bayarLabel[$d['status_bayar'] ?? 'belum'] ?? 'Belum Lunas') ?>
                            </span>
                        </td>
                        <td><a href="?no=<?= e(rawurlencode($d['no_pendaftaran'] ?? '')) ?>" class="admin-btn-kecil">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
