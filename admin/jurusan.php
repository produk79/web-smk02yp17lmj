<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/jurusan.php');
$tampilForm = false;
$item = null;
$formError = [];
$iconList = ['code' => 'Kode (RPL)', 'network' => 'Jaringan (TKJ)', 'design' => 'Desain (DKV)', 'car' => 'Mobil (TKRO)', 'motor' => 'Motor (TBSM)', 'calc' => 'Kalkulator (AKL)'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_jurusan_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Jurusan berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $name = trim((string)($_POST['name'] ?? ''));
        $shortName = strtoupper(trim((string)($_POST['short_name'] ?? '')));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $icon = trim((string)($_POST['icon'] ?? ''));
        $akreditasi = strtoupper(trim((string)($_POST['akreditasi'] ?? '')));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $detail = trim((string)($_POST['detail'] ?? ''));
        $prospek = trim((string)($_POST['prospek'] ?? ''));

        if ($slug === '') $slug = konten_slug($name);

        $errors = [];
        if (mb_strlen($name) < 5) $errors[] = 'Nama jurusan minimal 5 karakter.';
        if ($shortName === '') $errors[] = 'Singkatan jurusan wajib diisi (mis. RPL).';
        if (!isset($iconList[$icon])) $errors[] = 'Pilih ikon yang valid.';
        if ($akreditasi === '') $errors[] = 'Akreditasi wajib diisi.';
        if (mb_strlen($deskripsi) < 10) $errors[] = 'Deskripsi singkat minimal 10 karakter.';

        foreach (konten_jurusan() as $j) {
            if ((int)$j['id'] !== (int)$id && ($j['slug'] ?? '') === $slug) {
                $errors[] = 'Slug sudah dipakai jurusan lain — ubah sedikit, mis. tambahkan angka.';
                break;
            }
        }

        $image = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'jurusan');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $image = $up['path'];

        if (!$errors) {
            konten_jurusan_simpan([
                'name' => $name, 'short_name' => $shortName, 'slug' => $slug, 'icon' => $icon,
                'akreditasi' => $akreditasi, 'deskripsi' => $deskripsi, 'detail' => $detail,
                'prospek' => $prospek, 'image' => $image,
            ], $id);
            admin_flash_set('sukses', 'Jurusan berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'name' => $name, 'short_name' => $shortName, 'slug' => $slug, 'icon' => $icon,
                 'akreditasi' => $akreditasi, 'deskripsi' => $deskripsi, 'detail' => $detail, 'prospek' => $prospek, 'image' => $image];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'name' => '', 'short_name' => '', 'slug' => '', 'icon' => 'code',
                 'akreditasi' => 'A', 'deskripsi' => '', 'detail' => '', 'prospek' => '', 'image' => ''];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_jurusan() as $j) {
            if ((int)$j['id'] === $id) { $item = $j; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Jurusan tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola Jurusan', 'jurusan');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Jurusan' : 'Tambah Jurusan' ?></h2>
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
                        <label for="name">Nama Jurusan <span class="wajib">*</span></label>
                        <input type="text" id="name" name="name" required maxlength="150"
                               value="<?= e($item['name']) ?>" placeholder="Contoh: Rekayasa Perangkat Lunak">
                    </div>
                    <div class="admin-field">
                        <label for="short_name">Singkatan <span class="wajib">*</span></label>
                        <input type="text" id="short_name" name="short_name" required maxlength="10"
                               value="<?= e($item['short_name']) ?>" placeholder="RPL">
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="slug">Slug (alamat URL)</label>
                        <input type="text" id="slug" name="slug" maxlength="100"
                               value="<?= e($item['slug']) ?>" placeholder="rekayasa-perangkat-lunak">
                        <small>Kosongkan untuk dibuat otomatis dari nama.</small>
                    </div>
                    <div class="admin-field">
                        <label for="akreditasi">Akreditasi <span class="wajib">*</span></label>
                        <input type="text" id="akreditasi" name="akreditasi" required maxlength="3"
                               value="<?= e($item['akreditasi']) ?>" placeholder="A">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="icon">Ikon</label>
                    <select id="icon" name="icon">
                        <?php foreach ($iconList as $ik => $il): ?>
                            <option value="<?= e($ik) ?>" <?= ($item['icon'] ?? '') === $ik ? 'selected' : '' ?>><?= e($il) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="admin-field">
                    <label for="deskripsi">Deskripsi Singkat <span class="wajib">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="2" required
                              placeholder="Ringkasan jurusan (tampil di beranda)..."><?= e($item['deskripsi']) ?></textarea>
                </div>

                <div class="admin-field">
                    <label for="detail">Penjelasan Lengkap</label>
                    <textarea id="detail" name="detail" rows="5"
                              placeholder="Penjelasan jurusan (HTML diperbolehkan)..."><?= e($item['detail']) ?></textarea>
                </div>

                <div class="admin-field">
                    <label for="prospek">Prospek Kerja</label>
                    <input type="text" id="prospek" name="prospek" maxlength="250"
                           value="<?= e($item['prospek']) ?>" placeholder="Software Developer, Web Developer, ...">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label>Foto Jurusan</label>
                        <input type="file" name="gambar_baru" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small>JPG/PNG/WebP/GIF, maks 3 MB.</small>
                    </div>
                    <div class="admin-field">
                        <label for="gambar_lama">Foto Saat Ini / Nama File</label>
                        <input type="text" id="gambar_lama" name="gambar_lama" maxlength="200"
                               value="<?= e($item['image']) ?>" placeholder="mis. lab-komputer.jpg">
                        <?php if (!empty($item['image'])): ?>
                            <small>Pratinjau:</small><br>
                            <img src="<?= e(img_url($item['image'])) ?>" alt="" class="admin-thumb">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Jurusan</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Jurusan <span class="admin-count"><?= count(konten_jurusan()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Jurusan</a>
    </div>

    <?php $daftar = konten_jurusan(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada jurusan. Klik "Tambah Jurusan" untuk membuat.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Jurusan</th>
                        <th>Singkatan</th>
                        <th>Akreditasi</th>
                        <th>Foto</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $j): ?>
                        <tr>
                            <td><strong class="admin-judul"><?= e($j['name']) ?></strong></td>
                            <td><span class="admin-role-badge"><?= e($j['short_name']) ?></span></td>
                            <td class="admin-tanggal"><?= e($j['akreditasi']) ?></td>
                            <td>
                                <?php if (!empty($j['image'])): ?>
                                    <img src="<?= e(img_url($j['image'])) ?>" alt="" class="admin-thumb-mini">
                                <?php else: ?>
                                    <span class="admin-tanpa-gambar">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$j['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$j['id'] ?>"
                                        data-label="jurusan &quot;<?= e($j['name']) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="admin-hint">Perubahan jurusan langsung tampil di <a href="<?= e(url_pages('jurusan.php')) ?>" target="_blank" rel="noopener">halaman jurusan</a> dan pilihan jurusan pada formulir PPDB.</p>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
