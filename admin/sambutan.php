<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

$sambutan = konten_sambutan();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . base_path('/admin/sambutan.php'));
        exit;
    }
    $nama = trim((string)($_POST['nama'] ?? ''));
    $jabatan = trim((string)($_POST['jabatan'] ?? ''));
    $salamPembuka = trim((string)($_POST['salam_pembuka'] ?? ''));
    $isi = trim((string)($_POST['isi'] ?? ''));
    $salamPenutup = trim((string)($_POST['salam_penutup'] ?? ''));

    $errors = [];
    if ($nama === '') $errors[] = 'Nama kepala sekolah wajib diisi.';
    if (mb_strlen(strip_tags($isi)) < 20) $errors[] = 'Isi sambutan minimal 20 karakter.';

    $foto = trim((string)($_POST['foto_lama'] ?? ''));
    $up = admin_upload_gambar($_FILES['foto_baru'] ?? null, 'kepsek');
    if (isset($up['error'])) $errors[] = $up['error'];
    elseif (isset($up['path'])) $foto = $up['path'];

    if (!$errors) {
        konten_sambutan_simpan([
            'nama' => $nama, 'jabatan' => $jabatan, 'foto' => $foto,
            'salam_pembuka' => $salamPembuka, 'isi' => $isi, 'salam_penutup' => $salamPenutup,
        ]);
        admin_flash_set('sukses', 'Sambutan kepala sekolah berhasil disimpan.');
        header('Location: ' . base_path('/admin/sambutan.php'));
        exit;
    }
    $sambutan = [
        'nama' => $nama, 'jabatan' => $jabatan, 'foto' => $foto,
        'salam_pembuka' => $salamPembuka, 'isi' => $isi, 'salam_penutup' => $salamPenutup,
    ];
    $formError = $errors;
}

admin_header('Sambutan Kepala Sekolah', 'sambutan');
?>

<div class="admin-card">
    <h2>Sambutan Kepala Sekolah</h2>
    <p class="admin-sub">Tampil di bagian atas halaman <a href="<?= e(url_pages('profil.php')) ?>" target="_blank" rel="noopener">Profil Sekolah</a>.</p>

    <?php if ($formError): ?>
        <ul class="admin-alert admin-alert-gagal admin-alert-list">
            <?php foreach ($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="admin-form" action="<?= e(base_path('/admin/sambutan.php')) ?>">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">

        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nama">Nama Kepala Sekolah <span class="wajib">*</span></label>
                <input type="text" id="nama" name="nama" required maxlength="100" value="<?= e($sambutan['nama']) ?>">
            </div>
            <div class="admin-field">
                <label for="jabatan">Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" maxlength="100" value="<?= e($sambutan['jabatan']) ?>">
            </div>
        </div>

        <div class="admin-form-grid">
            <div class="admin-field">
                <label>Foto Kepala Sekolah</label>
                <input type="file" name="foto_baru" accept="image/jpeg,image/png,image/webp,image/gif">
                <small>JPG/PNG/WebP/GIF, maks 3 MB. Sebaiknya foto potret.</small>
            </div>
            <div class="admin-field">
                <label for="foto_lama">Foto Saat Ini / Nama File</label>
                <input type="text" id="foto_lama" name="foto_lama" maxlength="200" value="<?= e($sambutan['foto']) ?>">
                <?php if (!empty($sambutan['foto'])): ?>
                    <small>Pratinjau:</small><br>
                    <img src="<?= e(img_url($sambutan['foto'])) ?>" alt="" class="admin-thumb">
                <?php endif; ?>
            </div>
        </div>

        <div class="admin-field">
            <label for="salam_pembuka">Salam Pembuka</label>
            <input type="text" id="salam_pembuka" name="salam_pembuka" maxlength="150"
                   value="<?= e($sambutan['salam_pembuka']) ?>"
                   placeholder="mis. Assalamu'alaikum Warahmatullahi Wabarakatuh">
        </div>

        <div class="admin-field">
            <label for="isi">Isi Sambutan <span class="wajib">*</span></label>
            <div class="rich-editor" data-rich-editor>
                <div class="rich-toolbar" role="toolbar" aria-label="Pemformatan sambutan">
                    <button type="button" data-cmd="bold"><strong>B</strong></button>
                    <button type="button" data-cmd="italic"><em>I</em></button>
                    <button type="button" data-cmd="underline"><u>U</u></button>
                    <button type="button" data-cmd="justifyLeft">Kiri</button>
                    <button type="button" data-cmd="justifyCenter">Tengah</button>
                    <button type="button" data-cmd="justifyRight">Kanan</button>
                    <button type="button" data-cmd="justifyFull">Rata penuh</button>
                    <button type="button" data-cmd="insertUnorderedList">• List</button>
                    <button type="button" data-cmd="insertOrderedList">1. List</button>
                    <select data-format="fontSize" aria-label="Ukuran font">
                        <option value="3">Ukuran</option><option value="2">Kecil</option>
                        <option value="3">Normal</option><option value="5">Besar</option><option value="7">Sangat besar</option>
                    </select>
                    <button type="button" data-cmd="formatBlock" data-value="h2">Judul</button>
                    <button type="button" data-cmd="formatBlock" data-value="p">Paragraf</button>
                    <button type="button" data-cmd="uppercase">UPPERCASE</button>
                    <button type="button" data-cmd="removeFormat">Bersihkan</button>
                </div>
                <div class="rich-content" contenteditable="true" data-editor-content><?= $sambutan['isi'] ?></div>
                <textarea id="isi" name="isi" required hidden><?= e($sambutan['isi']) ?></textarea>
            </div>
            <small>Gunakan toolbar untuk paragraf, perataan, B/I/U, daftar, dan ukuran teks.</small>
        </div>

        <div class="admin-field">
            <label for="salam_penutup">Salam Penutup</label>
            <input type="text" id="salam_penutup" name="salam_penutup" maxlength="150"
                   value="<?= e($sambutan['salam_penutup']) ?>">
        </div>

        <div class="admin-form-aksi">
            <button type="submit" class="admin-btn-primary">Simpan Sambutan</button>
        </div>
    </form>
</div>

<?php admin_footer(); ?>
