<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator']);

$baseUrl = base_path('/admin/pengguna.php');
$errors = [];
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $errors[] = 'Sesi berakhir, silakan coba lagi.';
    } else {
        $mode = (string)($_POST['mode'] ?? '');

        if ($mode === 'tambah') {
            $nama = trim((string)($_POST['nama'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $username = strtolower(trim((string)($_POST['username'] ?? '')));
            $password = (string)($_POST['password'] ?? '');
            $role = (string)($_POST['role'] ?? '');

            if (mb_strlen($nama) < 3) $errors[] = 'Nama minimal 3 karakter.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
            if (users_cari_email($email)) $errors[] = 'Email sudah dipakai akun lain.';
            if ($username !== '') {
                if (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
                    $errors[] = 'Username hanya boleh huruf kecil, angka, garis bawah (4—20 karakter).';
                } elseif (users_cari_username($username)) {
                    $errors[] = 'Username sudah dipakai akun lain.';
                }
            }
            if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
            if (!in_array($role, ['tu', 'guru', 'siswa', 'calon'], true)) $errors[] = 'Pilih peran yang valid.';

            if (!$errors) {
                users_tambah($email, $password, $nama, $role, $username);
                $sukses = 'Akun ' . $email . ' (' . user_label_role($role) . ') berhasil dibuat.';
            }
        } elseif ($mode === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            $u = user_sekarang();
            $target = null;
            foreach (users_daftar() as $x) {
                if ((int)$x['id'] === $id) { $target = $x; break; }
            }
            if (!$target) {
                $errors[] = 'Akun tidak ditemukan.';
            } elseif ((int)$target['id'] === (int)$u['id']) {
                $errors[] = 'Tidak bisa menghapus akun sendiri.';
            } elseif ($target['role'] === 'administrator') {
                $errors[] = 'Akun administrator bawaan tidak bisa dihapus.';
            } else {
                users_hapus($id);
                $sukses = 'Akun ' . $target['email'] . ' dihapus.';
            }
        } elseif ($mode === 'reset') {
            $id = (int)($_POST['id'] ?? 0);
            $password = (string)($_POST['password'] ?? '');
            $target = null;
            foreach (users_daftar() as $x) {
                if ((int)$x['id'] === $id) { $target = $x; break; }
            }
            if (!$target) {
                $errors[] = 'Akun tidak ditemukan.';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password baru minimal 6 karakter.';
            } else {
                users_ubah_password($target['email'], $password);
                $sukses = 'Password ' . $target['email'] . ' berhasil direset.';
            }
        }
    }
}

$users = users_daftar();
$tampilForm = qs('aksi') === 'baru' || (!empty($errors) && ($_POST['mode'] ?? '') === 'tambah');
admin_header('Kelola Pengguna', 'pengguna');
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
            <h2 id="formJudul">Tambah Akun</h2>
            <a href="<?= e($baseUrl) ?>" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</a>
        </div>
        <div class="admin-modal-body">
            <?php if ($errors): ?>
                <div class="admin-alert admin-alert-gagal"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div>
            <?php endif; ?>
            <form method="post" action="<?= e($baseUrl) ?>" class="admin-form admin-form-grid">
                <input type="hidden" name="mode" value="tambah">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
                <div class="admin-field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required maxlength="100" value="<?= e(admin_old('nama')) ?>">
                </div>
                <div class="admin-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required maxlength="100" value="<?= e(admin_old('email')) ?>">
                </div>
                <div class="admin-field">
                    <label for="username">Username (opsional)</label>
                    <input type="text" id="username" name="username" maxlength="20" value="<?= e(admin_old('username')) ?>" placeholder="bisa dipakai login">
                </div>
                <div class="admin-field">
                    <label for="password">Password (min. 6)</label>
                    <input type="text" id="password" name="password" required minlength="6" maxlength="100">
                </div>
                <div class="admin-field">
                    <label for="role">Peran</label>
                    <select id="role" name="role" required>
                        <option value="">— Pilih Peran —</option>
                        <option value="tu" <?= admin_old('role') === 'tu' ? 'selected' : '' ?>>Tata Usaha (TU)</option>
                        <option value="guru" <?= admin_old('role') === 'guru' ? 'selected' : '' ?>>Guru</option>
                        <option value="siswa" <?= admin_old('role') === 'siswa' ? 'selected' : '' ?>>Siswa</option>
                        <option value="calon" <?= admin_old('role') === 'calon' ? 'selected' : '' ?>>Calon Siswa</option>
                    </select>
                </div>
                <div class="admin-field admin-field-submit">
                    <button type="submit" class="admin-btn-primary">Tambah Akun</button>
                </div>
            </form>
            <p class="admin-hint">Akun <strong>calon siswa</strong> dibuat otomatis saat mendaftar PPDB. Akun administrator bawaan: <strong>haris.ys01@gmail.com</strong>.</p>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Akun (<?= count($users) ?>)</h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Akun</a>
    </div>
    <div class="admin-tabel-wrap">
        <table class="admin-tabel">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><strong><?= e($u['nama'] ?? '-') ?></strong></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['username'] ?? '—') ?></td>
                        <td><span class="admin-role-badge admin-role-<?= e($u['role']) ?>"><?= e(user_label_role($u['role'])) ?></span></td>
                        <td><?= e($u['created_at'] ?? '-') ?></td>
                        <td class="admin-aksi-sel">
                            <?php if ($u['role'] !== 'administrator'): ?>
                                <form method="post" action="" class="admin-form-inline">
                                    <input type="hidden" name="mode" value="reset">
                                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
                                    <input type="text" name="password" placeholder="Password baru" minlength="6" required>
                                    <button type="submit" class="admin-btn-kecil" onclick="return confirm('Reset password akun ini?');">Reset</button>
                                </form>
                                <button type="button" class="admin-btn-kecil admin-btn-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$u['id'] ?>"
                                        data-label="akun &quot;<?= e($u['email']) ?>&quot;">Hapus</button>
                            <?php else: ?>
                                <em>Akun bawaan</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
