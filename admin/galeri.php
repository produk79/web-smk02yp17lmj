<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login();

$baseUrl = base_path('/admin/galeri.php');
$tampilForm = false;
$item = null;
$formError = [];
$kategoriList = ['fasilitas' => 'Fasilitas', 'lomba' => 'Lomba'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_galeri_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Foto galeri berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));

        $errors = [];
        if (mb_strlen($title) < 3) $errors[] = 'Judul foto minimal 3 karakter.';
        if (!isset($kategoriList[$category])) $errors[] = 'Kategori foto tidak valid.';

        $image = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'galeri');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $image = $up['path'];

        if (!$errors) {
            konten_galeri_simpan([
                'title' => $title, 'image' => $image, 'category' => $category,
            ], $id);
            admin_flash_set('sukses', 'Foto galeri berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'title' => $title, 'image' => $image, 'category' => $category];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'title' => '', 'image' => '', 'category' => 'fasilitas'];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_galeri() as $g) {
            if ((int)$g['id'] === $id) { $item = $g; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Foto galeri tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola Galeri', 'galeri');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' ?></h2>
            <a href="<?= e($baseUrl) ?>" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</a>
        </div>
        <div class="admin-modal-body">
            <?php if ($formError): ?>
                <ul class="admin-alert admin-alert-gagal admin-alert-list">
                    <?php foreach ($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="admin-form" action="<?= e($baseUrl) ?>">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
                <input type="hidden" name="mode" value="simpan">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="title">Judul Foto <span class="wajib">*</span></label>
                        <input type="text" id="title" name="title" required maxlength="150"
                               value="<?= e($item['title']) ?>" placeholder="Contoh: Gedung Utama Sekolah">
                    </div>
                    <div class="admin-field">
                        <label for="category">Kategori</label>
                        <select id="category" name="category">
                            <?php foreach ($kategoriList as $kk => $kl): ?>
                                <option value="<?= e($kk) ?>" <?= ($item['category'] ?? '') === $kk ? 'selected' : '' ?>><?= e($kl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label>Unggah Foto</label>
                        <input type="file" name="gambar_baru" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small>JPG/PNG/WebP/GIF, maks 3 MB.</small>
                    </div>
                    <div class="admin-field">
                        <label for="gambar_lama">Foto Saat Ini / Nama File</label>
                        <input type="text" id="gambar_lama" name="gambar_lama" maxlength="200"
                               value="<?= e($item['image']) ?>" placeholder="mis. gedung.jpg atau uploads/xxx.jpg">
                        <?php if (!empty($item['image'])): ?>
                            <small>Pratinjau:</small><br>
                            <img src="<?= e(img_url($item['image'])) ?>" alt="" class="admin-thumb">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Foto</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Foto Galeri <span class="admin-count"><?= count(konten_galeri()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Foto</a>
    </div>

    <?php $daftar = konten_galeri(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada foto galeri. Klik "Tambah Foto" untuk membuat, atau gunakan "Isi Data Acak" di Dashboard.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $g): ?>
                        <tr>
                            <td>
                                <?php if (!empty($g['image'])): ?>
                                    <img src="<?= e(img_url($g['image'])) ?>" alt="" class="admin-thumb-mini">
                                <?php else: ?>
                                    <span class="admin-tanpa-gambar">—</span>
                                <?php endif; ?>
                            </td>
                            <td><strong class="admin-judul"><?= e(cuplikan($g['title'], 60)) ?></strong></td>
                            <td><span class="admin-role-badge"><?= e($kategoriList[$g['category'] ?? ''] ?? $g['category']) ?></span></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$g['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$g['id'] ?>"
                                        data-label="foto galeri &quot;<?= e(cuplikan($g['title'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="admin-hint">Foto kategori "Kegiatan" dikelola melalui menu <a href="<?= e(base_path('/admin/kegiatan.php')) ?>">Kegiatan</a>.</p>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
