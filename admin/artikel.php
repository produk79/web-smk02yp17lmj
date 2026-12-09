<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login();

$kategori = qs('kategori', 'berita');
if (!in_array($kategori, ['berita', 'pengumuman'], true)) $kategori = 'berita';
$label = $kategori === 'berita' ? 'Berita' : 'Pengumuman';
$baseUrl = base_path('/admin/artikel.php?kategori=' . $kategori);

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
        konten_post_hapus($kategori, (int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', $label . ' berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $judul = trim((string)($_POST['judul'] ?? ''));
        $ringkasan = trim((string)($_POST['ringkasan'] ?? ''));
        $kontenIsi = trim((string)($_POST['konten'] ?? ''));
        $penulis = trim((string)($_POST['penulis'] ?? '')) ?: 'Humas ' . SITE_SHORT;
        $tanggal = str_replace('T', ' ', trim((string)($_POST['tanggal'] ?? '')));
        if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $tanggal)) $tanggal .= ':00';
        if (!strtotime($tanggal)) $tanggal = date('Y-m-d H:i:s');

        $errors = [];
        if (mb_strlen($judul) < 5) $errors[] = 'Judul minimal 5 karakter.';
        if ($ringkasan === '') $errors[] = 'Ringkasan wajib diisi.';
        if (mb_strlen(strip_tags($kontenIsi)) < 20) $errors[] = 'Isi konten minimal 20 karakter.';

        $gambar = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'artikel');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $gambar = $up['path'];

        if (!$errors) {
            konten_post_simpan($kategori, [
                'title' => $judul,
                'excerpt' => $ringkasan,
                'content' => $kontenIsi,
                'image' => $gambar,
                'author' => $penulis,
                'published_at' => $tanggal,
            ], $id);
            admin_flash_set('sukses', $label . ' berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = [
            'id' => $id, 'title' => $judul, 'excerpt' => $ringkasan, 'content' => $kontenIsi,
            'image' => $gambar, 'author' => $penulis, 'published_at' => $tanggal,
        ];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = [
            'id' => null, 'title' => '', 'excerpt' => '', 'content' => '',
            'image' => '', 'author' => 'Humas ' . SITE_SHORT, 'published_at' => date('Y-m-d H:i:s'),
        ];
    } elseif ($aksi === 'edit') {
        $item = konten_post_by_id($kategori, (int)qs('id'));
        if (!$item) {
            admin_flash_set('gagal', $label . ' tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola ' . $label, $kategori);
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit ' . $label : 'Tambah ' . $label ?></h2>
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
                    <label for="judul">Judul <span class="wajib">*</span></label>
                    <input type="text" id="judul" name="judul" required maxlength="200"
                           value="<?= e($item['title']) ?>" placeholder="Contoh: Siswa RPL Raih Juara 1 LKS Web Technologies">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="tanggal">Tanggal Terbit <span class="wajib">*</span></label>
                        <input type="datetime-local" id="tanggal" name="tanggal" required
                               value="<?= e(str_replace(' ', 'T', substr($item['published_at'], 0, 16))) ?>">
                    </div>
                    <div class="admin-field">
                        <label for="penulis">Penulis</label>
                        <input type="text" id="penulis" name="penulis" maxlength="100" value="<?= e($item['author']) ?>">
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label>Gambar Unggulan</label>
                        <input type="file" name="gambar_baru" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small>JPG/PNG/WebP/GIF, maks 3 MB. Kosongkan bila tidak ingin mengganti.</small>
                    </div>
                    <div class="admin-field">
                        <label for="gambar_lama">Gambar Saat Ini / Nama File</label>
                        <input type="text" id="gambar_lama" name="gambar_lama" maxlength="200"
                               value="<?= e($item['image']) ?>" placeholder="mis. lab-komputer.jpg atau uploads/xxx.jpg">
                        <?php if (!empty($item['image'])): ?>
                            <small>Pratinjau:</small><br>
                            <img src="<?= e(img_url($item['image'])) ?>" alt="" class="admin-thumb">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="ringkasan">Ringkasan (tampil di kartu beranda) <span class="wajib">*</span></label>
                    <textarea id="ringkasan" name="ringkasan" rows="3" required
                              placeholder="Satu-dua kalimat ringkas tentang isi <?= strtolower($label) ?> ini..."><?= e($item['excerpt']) ?></textarea>
                </div>

                <div class="admin-field">
                    <label for="konten">Isi Lengkap (HTML diperbolehkan) <span class="wajib">*</span></label>
                    <div class="rich-editor" data-rich-editor>
                        <div class="rich-toolbar" role="toolbar" aria-label="Pemformatan konten">
                            <button type="button" data-cmd="bold"><strong>B</strong></button><button type="button" data-cmd="italic"><em>I</em></button><button type="button" data-cmd="underline"><u>U</u></button>
                            <button type="button" data-cmd="justifyLeft">Kiri</button><button type="button" data-cmd="justifyCenter">Tengah</button><button type="button" data-cmd="justifyRight">Kanan</button>
                            <button type="button" data-cmd="insertUnorderedList">• List</button><button type="button" data-cmd="insertOrderedList">1. List</button>
                            <select data-format="fontSize" aria-label="Ukuran font"><option value="3">Ukuran</option><option value="2">Kecil</option><option value="3">Normal</option><option value="5">Besar</option><option value="7">Sangat besar</option></select>
                            <button type="button" data-cmd="formatBlock" data-value="h2">Judul</button><button type="button" data-cmd="formatBlock" data-value="p">Paragraf</button><button type="button" data-cmd="uppercase">UPPERCASE</button><button type="button" data-cmd="removeFormat">Bersihkan</button>
                        </div>
                        <div class="rich-content" contenteditable="true" data-editor-content><?= $item['content'] ?></div>
                        <textarea id="konten" name="konten" required hidden><?= e($item['content']) ?></textarea>
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan <?= e($label) ?></button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar <?= e($label) ?> <span class="admin-count"><?= count(konten_posts($kategori)) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah <?= e($label) ?></a>
    </div>

    <?php $daftar = konten_posts($kategori); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada <?= strtolower($label) ?>. Klik "Tambah <?= e($label) ?>" untuk membuat, atau gunakan "Isi Data Acak" di Dashboard.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Gambar</th>
                        <th>Tanggal</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $p): ?>
                        <tr>
                            <td>
                                <strong class="admin-judul"><?= e(cuplikan($p['title'], 70)) ?></strong>
                                <small class="admin-sub"><?= e($p['author'] ?? '') ?></small>
                            </td>
                            <td>
                                <?php if (!empty($p['image'])): ?>
                                    <img src="<?= e(img_url($p['image'])) ?>" alt="" class="admin-thumb-mini">
                                <?php else: ?>
                                    <span class="admin-tanpa-gambar">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="admin-tanggal"><?= e(tanggal_pendek($p['published_at'])) ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$p['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$p['id'] ?>"
                                        data-label="<?= e(strtolower($label)) ?> &quot;<?= e(cuplikan($p['title'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
