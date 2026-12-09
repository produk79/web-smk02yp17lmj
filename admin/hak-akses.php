<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator'], 'hak-akses');

$baseUrl = base_path('/admin/hak-akses.php');
$features = admin_permission_features();
$permissions = admin_permission_all();
$portalFeatures = portal_permission_features();
$portalPermissions = portal_permission_all();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $errors[] = 'Sesi berakhir, silakan muat ulang halaman.';
    } else {
        try {
            $mode = (string)($_POST['mode'] ?? '');
            if ($mode === 'portal') {
                $portalPermissions = portal_permission_save($_POST['izin_portal'] ?? []);
                admin_flash_set('sukses', 'Hak akses portal siswa dan calon siswa berhasil diperbarui.');
            } else {
                $permissions = admin_permission_save($_POST['izin'] ?? []);
                admin_flash_set('sukses', 'Hak akses TU dan Guru berhasil diperbarui.');
            }
            header('Location: ' . $baseUrl); exit;
        } catch (Throwable $e) {
            $errors[] = 'Gagal menyimpan hak akses: ' . $e->getMessage();
        }
    }
}
admin_header('Hak Akses Role', 'hak-akses');
?>
<?php if ($errors): ?><ul class="admin-alert admin-alert-gagal admin-alert-list"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul><?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head"><div><h2>Hak Akses Fitur Panel Admin</h2><p class="admin-hint">Administrator selalu memiliki akses penuh. Centang fitur yang boleh dibuka oleh setiap role TU dan Guru.</p></div></div>
    <form method="post" action="<?= e($baseUrl) ?>">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
        <input type="hidden" name="mode" value="panel">
        <div class="admin-table-wrap">
            <table class="admin-table admin-permission-table">
                <thead><tr><th>Fitur</th><th class="text-center">TU</th><th class="text-center">Guru</th></tr></thead>
                <tbody>
                <?php foreach ($features as $key => $label): ?>
                    <tr><td><strong><?= e($label) ?></strong><small class="permission-key"><?= e($key) ?></small></td>
                        <?php foreach (['tu','guru'] as $role): ?><td class="text-center"><label class="permission-check"><input type="checkbox" name="izin[<?= e($role) ?>][<?= e($key) ?>]" value="1" <?= !empty($permissions[$role][$key]) ? 'checked' : '' ?>><span></span><em class="sr-only">Izinkan <?= e($label) ?> untuk <?= e($role) ?></em></label></td><?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="admin-form-aksi"><button type="submit" class="admin-btn-primary">Simpan Hak Akses Panel</button></div>
    </form>
</div>

<div class="admin-card">
    <div class="admin-card-head"><div><h2>Hak Akses Portal Siswa &amp; Calon Siswa</h2><p class="admin-hint">Mengatur fitur portal yang boleh dibuka oleh role <strong>Siswa</strong> dan <strong>Calon Siswa</strong>. Akun calon siswa dibuat otomatis saat mendaftar PPDB.</p></div></div>
    <form method="post" action="<?= e($baseUrl) ?>">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
        <input type="hidden" name="mode" value="portal">
        <div class="admin-table-wrap">
            <table class="admin-table admin-permission-table">
                <thead><tr><th>Fitur Portal</th><th class="text-center">Siswa</th><th class="text-center">Calon Siswa</th></tr></thead>
                <tbody>
                <?php foreach ($portalFeatures as $key => $label): ?>
                    <tr><td><strong><?= e($label) ?></strong><small class="permission-key"><?= e($key) ?></small></td>
                        <?php foreach (portal_permission_roles() as $role): ?><td class="text-center"><label class="permission-check"><input type="checkbox" name="izin_portal[<?= e($role) ?>][<?= e($key) ?>]" value="1" <?= !empty($portalPermissions[$role][$key]) ? 'checked' : '' ?>><span></span><em class="sr-only">Izinkan <?= e($label) ?> untuk <?= e(user_label_role($role)) ?></em></label></td><?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="admin-form-aksi"><button type="submit" class="admin-btn-primary">Simpan Hak Akses Portal</button></div>
    </form>
</div>
<?php admin_footer(); ?>
