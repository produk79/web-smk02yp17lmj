<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

$visiMisi = konten_visi_misi();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . base_path('/admin/visi-misi.php'));
        exit;
    }
    $visi = trim((string)($_POST['visi'] ?? ''));
    $misi = preg_split('/\r\n|\r|\n/', (string)($_POST['misi'] ?? ''));
    $misi = array_values(array_filter(array_map('trim', $misi), fn($m) => $m !== ''));

    $errors = [];
    if (mb_strlen($visi) < 20) $errors[] = 'Visi minimal 20 karakter.';
    if (!$misi) $errors[] = 'Isi minimal satu misi (satu misi per baris).';

    if (!$errors) {
        konten_visi_misi_simpan(['visi' => $visi, 'misi' => $misi]);
        admin_flash_set('sukses', 'Visi & misi berhasil disimpan. Perubahan langsung tampil di halaman Profil.');
        header('Location: ' . base_path('/admin/visi-misi.php'));
        exit;
    }
    $visiMisi = ['visi' => $visi, 'misi' => $misi];
    $formError = $errors;
}

admin_header('Visi & Misi', 'visi-misi');
?>

<div class="admin-card">
    <h2>Visi &amp; Misi Sekolah</h2>
    <p class="admin-sub">Konten ini tampil di halaman <a href="<?= e(url_pages('profil.php')) ?>" target="_blank" rel="noopener">Profil Sekolah</a>.</p>

    <?php if ($formError): ?>
        <ul class="admin-alert admin-alert-gagal admin-alert-list">
            <?php foreach ($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" class="admin-form" action="<?= e(base_path('/admin/visi-misi.php')) ?>">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">

        <div class="admin-field">
            <label for="visi">Visi <span class="wajib">*</span></label>
            <textarea id="visi" name="visi" rows="3" required
                      placeholder="Satu kalimat visi sekolah..."><?= e($visiMisi['visi']) ?></textarea>
        </div>

        <div class="admin-field">
            <label for="misi">Misi <span class="wajib">*</span> <small>(satu misi per baris)</small></label>
            <textarea id="misi" name="misi" rows="8" required
                      placeholder="Misi pertama...&#10;Misi kedua..."><?= e(implode("\n", $visiMisi['misi'])) ?></textarea>
        </div>

        <div class="admin-form-aksi">
            <button type="submit" class="admin-btn-primary">Simpan Visi &amp; Misi</button>
        </div>
    </form>
</div>

<?php admin_footer(); ?>
