<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login();

$baseUrl = base_path('/admin/kegiatan.php');
$tampilForm = false;
$item = null;
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_kegiatan_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Kegiatan berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $judul = trim((string)($_POST['judul'] ?? ''));
        $tanggal = trim((string)($_POST['tanggal'] ?? ''));
        $lokasi = trim((string)($_POST['lokasi'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));

        $errors = [];
        if (mb_strlen($judul) < 5) $errors[] = 'Judul kegiatan minimal 5 karakter.';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $errors[] = 'Tanggal kegiatan wajib diisi dengan format benar.';
        if ($deskripsi === '') $errors[] = 'Deskripsi singkat wajib diisi.';

        $gambar = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'kegiatan');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $gambar = $up['path'];

        if (!$errors) {
            konten_kegiatan_simpan([
                'judul' => $judul, 'tanggal' => $tanggal, 'lokasi' => $lokasi,
                'deskripsi' => $deskripsi, 'gambar' => $gambar,
            ], $id);
            admin_flash_set('sukses', 'Kegiatan berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'judul' => $judul, 'tanggal' => $tanggal, 'lokasi' => $lokasi, 'deskripsi' => $deskripsi, 'gambar' => $gambar];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'judul' => '', 'tanggal' => date('Y-m-d'), 'lokasi' => '', 'deskripsi' => '', 'gambar' => ''];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_kegiatan() as $k) {
            if ((int)$k['id'] === $id) { $item = $k; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Kegiatan tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola Kegiatan', 'kegiatan');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Kegiatan' : 'Tambah Kegiatan' ?></h2>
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

                <div class="admin-field">
                    <label for="judul">Judul Kegiatan <span class="wajib">*</span></label>
                    <input type="text" id="judul" name="judul" required maxlength="150"
                           value="<?= e($item['judul']) ?>" placeholder="Contoh: Kunjungan Industri Jurusan TKRO">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="tanggal">Tanggal Kegiatan <span class="wajib">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" required value="<?= e($item['tanggal']) ?>">
                    </div>
                    <div class="admin-field">
                        <label for="lokasi">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" maxlength="150"
                               value="<?= e($item['lokasi']) ?>" placeholder="Contoh: Aula Sekolah">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="deskripsi">Deskripsi Singkat <span class="wajib">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" required
                              placeholder="Satu-dua kalimat tentang kegiatan ini..."><?= e($item['deskripsi']) ?></textarea>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label>Foto Kegiatan</label>
                        <input type="file" name="gambar_baru" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small>JPG/PNG/WebP/GIF, maks 3 MB.</small>
                    </div>
                    <div class="admin-field">
                        <label for="gambar_lama">Foto Saat Ini / Nama File</label>
                        <input type="text" id="gambar_lama" name="gambar_lama" maxlength="200"
                               value="<?= e($item['gambar']) ?>" placeholder="mis. pramuka.jpg atau uploads/xxx.jpg">
                        <?php if (!empty($item['gambar'])): ?>
                            <small>Pratinjau:</small><br>
                            <img src="<?= e(img_url($item['gambar'])) ?>" alt="" class="admin-thumb">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Kegiatan</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Kegiatan <span class="admin-count"><?= count(konten_kegiatan()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Kegiatan</a>
    </div>

    <?php $daftar = konten_kegiatan(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada kegiatan. Klik "Tambah Kegiatan" untuk membuat, atau gunakan "Isi Data Acak" di Dashboard.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Foto</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $k): ?>
                        <tr>
                            <td><strong class="admin-judul"><?= e(cuplikan($k['judul'], 60)) ?></strong></td>
                            <td>
                                <?php if (!empty($k['gambar'])): ?>
                                    <img src="<?= e(img_url($k['gambar'])) ?>" alt="" class="admin-thumb-mini">
                                <?php else: ?>
                                    <span class="admin-tanpa-gambar">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="admin-tanggal"><?= e($k['tanggal'] ? tanggal_pendek($k['tanggal']) : '—') ?></td>
                            <td><?= e($k['lokasi'] ?: '—') ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$k['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$k['id'] ?>"
                                        data-label="kegiatan &quot;<?= e(cuplikan($k['judul'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
