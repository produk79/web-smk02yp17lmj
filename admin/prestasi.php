<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login();

$baseUrl = base_path('/admin/prestasi.php');
$tampilForm = false;
$item = null;
$formError = [];
$levelList = ['Kota', 'Provinsi', 'Nasional', 'Internasional'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_prestasi_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Prestasi berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $title = trim((string)($_POST['title'] ?? ''));
        $student = trim((string)($_POST['student'] ?? ''));
        $event = trim((string)($_POST['event'] ?? ''));
        $level = trim((string)($_POST['level'] ?? ''));
        $year = (int)($_POST['year'] ?? 0);

        $errors = [];
        if (mb_strlen($title) < 5) $errors[] = 'Judul prestasi minimal 5 karakter.';
        if ($student === '') $errors[] = 'Nama siswa/tim wajib diisi.';
        if ($event === '') $errors[] = 'Nama ajang/event wajib diisi.';
        if (!in_array($level, $levelList, true)) $errors[] = 'Pilih tingkat prestasi yang valid.';
        if ($year < 1998 || $year > (int)date('Y') + 1) $errors[] = 'Tahun prestasi tidak valid.';

        if (!$errors) {
            konten_prestasi_simpan([
                'title' => $title, 'student' => $student, 'event' => $event,
                'level' => $level, 'year' => $year,
            ], $id);
            admin_flash_set('sukses', 'Prestasi berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'title' => $title, 'student' => $student, 'event' => $event, 'level' => $level, 'year' => $year];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'title' => '', 'student' => '', 'event' => '', 'level' => 'Kota', 'year' => (int)date('Y')];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_prestasi() as $p) {
            if ((int)$p['id'] === $id) { $item = $p; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Prestasi tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola Prestasi', 'prestasi');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Prestasi' : 'Tambah Prestasi' ?></h2>
            <a href="<?= e($baseUrl) ?>" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</a>
        </div>
        <div class="admin-modal-body">
            <?php if ($formError): ?>
                <ul class="admin-alert admin-alert-gagal admin-alert-list">
                    <?php foreach ($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" class="admin-form" action="<?= e($baseUrl) ?>">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
                <input type="hidden" name="mode" value="simpan">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="admin-field">
                    <label for="title">Judul Prestasi <span class="wajib">*</span></label>
                    <input type="text" id="title" name="title" required maxlength="150"
                           value="<?= e($item['title']) ?>" placeholder="Contoh: Juara 1 LKS Web Technologies">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="student">Siswa / Tim <span class="wajib">*</span></label>
                        <input type="text" id="student" name="student" required maxlength="100"
                               value="<?= e($item['student']) ?>" placeholder="Contoh: M. Rizky Alfarizi">
                    </div>
                    <div class="admin-field">
                        <label for="event">Nama Ajang / Event <span class="wajib">*</span></label>
                        <input type="text" id="event" name="event" required maxlength="150"
                               value="<?= e($item['event']) ?>" placeholder="Contoh: LKS Provinsi Jawa Timur">
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="level">Tingkat <span class="wajib">*</span></label>
                        <select id="level" name="level" required>
                            <?php foreach ($levelList as $lv): ?>
                                <option value="<?= e($lv) ?>" <?= ($item['level'] ?? '') === $lv ? 'selected' : '' ?>><?= e($lv) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="year">Tahun <span class="wajib">*</span></label>
                        <input type="number" id="year" name="year" required min="1998" max="<?= (int)date('Y') + 1 ?>"
                               value="<?= (int)($item['year'] ?? date('Y')) ?>">
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Prestasi</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Prestasi <span class="admin-count"><?= count(konten_prestasi()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Prestasi</a>
    </div>

    <?php $daftar = konten_prestasi(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada prestasi. Klik "Tambah Prestasi" untuk membuat, atau gunakan "Isi Data Acak" di Dashboard.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Prestasi</th>
                        <th>Siswa / Tim</th>
                        <th>Ajang</th>
                        <th>Tingkat</th>
                        <th>Tahun</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $p): ?>
                        <tr>
                            <td><strong class="admin-judul"><?= e(cuplikan($p['title'], 60)) ?></strong></td>
                            <td><?= e($p['student']) ?></td>
                            <td><?= e(cuplikan($p['event'], 40)) ?></td>
                            <td><span class="admin-role-badge"><?= e($p['level']) ?></span></td>
                            <td class="admin-tanggal"><?= (int)$p['year'] ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$p['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$p['id'] ?>"
                                        data-label="prestasi &quot;<?= e(cuplikan($p['title'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
