<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator']);

$baseUrl = base_path('/admin/api-eksternal.php');
$errors = [];
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $errors[] = 'Sesi berakhir, silakan coba lagi.';
    } else {
        $mode = (string)($_POST['mode'] ?? '');
        $list = konten_api_eksternal();

        if ($mode === 'tambah') {
            $nama = trim((string)($_POST['nama'] ?? ''));
            $apiKey = trim((string)($_POST['api_key'] ?? ''));
            $password = trim((string)($_POST['password'] ?? ''));
            $website = trim((string)($_POST['website'] ?? ''));

            if ($nama === '') $errors[] = 'Nama layanan wajib diisi.';
            if ($apiKey === '') $errors[] = 'API key wajib diisi.';
            if ($website === '' || !filter_var($website, FILTER_VALIDATE_URL)) $errors[] = 'Website sumber harus URL yang valid (contoh: https://api.contoh.com).';

            if (!$errors) {
                $id = 1;
                foreach ($list as $l) $id = max($id, (int)($l['id'] ?? 0) + 1);
                $list[] = [
                    'id' => $id,
                    'nama' => $nama,
                    'api_key' => $apiKey,
                    'password' => $password,
                    'website' => $website,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                konten_api_eksternal_simpan($list);
                $sukses = 'Konfigurasi API "' . $nama . '" berhasil ditambahkan.';
            }
        } elseif ($mode === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            $list = array_values(array_filter($list, fn($l) => (int)($l['id'] ?? 0) !== $id));
            konten_api_eksternal_simpan($list);
            $sukses = 'Konfigurasi API dihapus.';
        }
    }
}

$list = konten_api_eksternal();
$tampilForm = qs('aksi') === 'baru' || (!empty($errors) && ($_POST['mode'] ?? '') === 'tambah');
admin_header('API Eksternal', 'api');
?>

<?php if ($errors): ?>
    <div class="admin-alert admin-alert-gagal"><?php foreach ($errors as $e): ?><p><?= e($e) ?></p><?php endforeach; ?></div>
<?php endif; ?>
<?php if ($sukses): ?>
    <div class="admin-alert admin-alert-sukses"><?= e($sukses) ?></div>
<?php endif; ?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul">Tambah API Eksternal</h2>
            <a href="<?= e($baseUrl) ?>" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</a>
        </div>
        <div class="admin-modal-body">
            <?php if ($errors): ?>
                <div class="admin-alert admin-alert-gagal"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div>
            <?php endif; ?>
            <p class="admin-hint" style="margin-top:0">Simpan kredensial layanan API eksternal (mis. integrasi Dapodik, portal berita, atau aplikasi pihak ketiga). Password bersifat opsional bila layanan tidak memerlukannya.</p>
            <form method="post" action="<?= e($baseUrl) ?>" class="admin-form admin-form-grid">
                <input type="hidden" name="mode" value="tambah">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
                <div class="admin-field">
                    <label for="nama">Nama Layanan</label>
                    <input type="text" id="nama" name="nama" required maxlength="60" value="<?= e(admin_old('nama')) ?>" placeholder="Contoh: Dapodik">
                </div>
                <div class="admin-field">
                    <label for="api_key">API Key</label>
                    <input type="text" id="api_key" name="api_key" required maxlength="200" value="<?= e(admin_old('api_key')) ?>">
                </div>
                <div class="admin-field">
                    <label for="password">Password <span class="admin-hint-inline">(opsional)</span></label>
                    <input type="text" id="password" name="password" maxlength="200" value="<?= e(admin_old('password')) ?>">
                </div>
                <div class="admin-field">
                    <label for="website">Website Sumber</label>
                    <input type="url" id="website" name="website" required maxlength="200" value="<?= e(admin_old('website')) ?>" placeholder="https://api.contoh.com">
                </div>
                <div class="admin-field admin-field-submit">
                    <button type="submit" class="admin-btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar API Eksternal (<?= count($list) ?>)</h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah API</a>
    </div>
    <div class="admin-tabel-wrap">
        <table class="admin-tabel">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>API Key</th>
                    <th>Password</th>
                    <th>Website Sumber</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$list): ?>
                    <tr><td colspan="5" class="admin-tabel-kosong">Belum ada konfigurasi API eksternal.</td></tr>
                <?php endif; ?>
                <?php foreach ($list as $l): ?>
                    <tr>
                        <td><strong><?= e($l['nama'] ?? '-') ?></strong></td>
                        <td><code><?= e(admin_mask_teks($l['api_key'] ?? '')) ?></code></td>
                        <td><code><?= ($l['password'] ?? '') !== '' ? e(admin_mask_teks($l['password'])) : '—' ?></code></td>
                        <td><a href="<?= e($l['website'] ?? '#') ?>" target="_blank" rel="noopener" class="admin-link"><?= e($l['website'] ?? '-') ?></a></td>
                        <td>
                            <button type="button" class="admin-btn-kecil admin-btn-hapus"
                                    data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)($l['id'] ?? 0) ?>"
                                    data-label="konfigurasi API &quot;<?= e($l['nama'] ?? '') ?>&quot;">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
