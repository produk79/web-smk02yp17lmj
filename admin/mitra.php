<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/mitra.php');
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
        konten_mitra_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Mitra berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $nama = trim((string)($_POST['nama'] ?? ''));
        $website = trim((string)($_POST['website'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($nama) < 3) $errors[] = 'Nama mitra minimal 3 karakter.';
        if ($website !== '' && !preg_match('#^https?://#i', $website)) $errors[] = 'Alamat website harus diawali http:// atau https://.';

        $logo = trim((string)($_POST['logo_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['logo_baru'] ?? null, 'mitra');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $logo = $up['path'];

        if ($logo === '') $errors[] = 'Logo wajib diunggah atau diisi nama file (mis. img/mitra/telkom.svg).';

        if (!$errors) {
            konten_mitra_simpan([
                'nama' => $nama, 'logo' => $logo, 'website' => $website, 'urutan' => $urutan,
            ], $id);
            admin_flash_set('sukses', 'Mitra berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'nama' => $nama, 'logo' => $logo, 'website' => $website, 'urutan' => $urutan];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'nama' => '', 'logo' => '', 'website' => '', 'urutan' => 1];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_mitra() as $m) {
            if ((int)$m['id'] === $id) { $item = $m; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Mitra tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola Mitra Industri', 'mitra');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Mitra' : 'Tambah Mitra' ?></h2>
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
                        <label for="nama">Nama Perusahaan <span class="wajib">*</span></label>
                        <input type="text" id="nama" name="nama" required maxlength="150"
                               value="<?= e($item['nama']) ?>" placeholder="Contoh: PT Telkom Indonesia">
                    </div>
                    <div class="admin-field">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" min="0" max="999"
                               value="<?= (int)$item['urutan'] ?>">
                        <small>Nomor kecil tampil lebih dulu.</small>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="website">Website Perusahaan</label>
                    <input type="text" id="website" name="website" maxlength="200"
                           value="<?= e($item['website']) ?>" placeholder="https://www.telkom.co.id">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label>Logo (baru)</label>
                        <input type="file" name="logo_baru" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small>JPG/PNG/WebP/GIF, maks 3 MB. Ukuran ideal 220×80. Untuk SVG, isi nama file di kolom kanan (mis. img/mitra/telkom.svg).</small>
                    </div>
                    <div class="admin-field">
                        <label for="logo_lama">Logo Saat Ini / Nama File</label>
                        <input type="text" id="logo_lama" name="logo_lama" maxlength="200"
                               value="<?= e($item['logo']) ?>" placeholder="mis. img/mitra/telkom.svg">
                        <?php if (!empty($item['logo'])): ?>
                            <small>Pratinjau:</small><br>
                            <img src="<?= e(img_url($item['logo'])) ?>" alt="" class="admin-thumb admin-thumb-logo">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Mitra</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Mitra Industri <span class="admin-count"><?= count(konten_mitra()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Mitra</a>
    </div>

    <?php $daftar = konten_mitra(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada mitra. Klik "Tambah Mitra" untuk mengunggah logo perusahaan.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nama Perusahaan</th>
                        <th>Website</th>
                        <th>Urutan</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $m): ?>
                        <tr>
                            <td>
                                <?php if (!empty($m['logo'])): ?>
                                    <img src="<?= e(img_url($m['logo'])) ?>" alt="" class="admin-thumb-mini admin-thumb-logo-mini">
                                <?php else: ?>
                                    <span class="admin-tanpa-gambar">—</span>
                                <?php endif; ?>
                            </td>
                            <td><strong class="admin-judul"><?= e($m['nama']) ?></strong></td>
                            <td>
                                <?php if (!empty($m['website'])): ?>
                                    <a href="<?= e($m['website']) ?>" target="_blank" rel="noopener" class="admin-link"><?= e($m['website']) ?></a>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td><?= (int)($m['urutan'] ?? 0) ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$m['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$m['id'] ?>"
                                        data-label="mitra &quot;<?= e(cuplikan($m['nama'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
