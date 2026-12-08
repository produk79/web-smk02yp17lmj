<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

$profil = konten_profil();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . base_path('/admin/profil.php'));
        exit;
    }
    $tentang = trim((string)($_POST['tentang'] ?? ''));
    $tahunArr = (array)($_POST['sejarah']['tahun'] ?? []);
    $judulArr = (array)($_POST['sejarah']['judul'] ?? []);
    $deskripsiArr = (array)($_POST['sejarah']['deskripsi'] ?? []);
    $sejarah = [];
    foreach ($tahunArr as $i => $tahun) {
        $judul = trim((string)($judulArr[$i] ?? ''));
        if ($judul === '') continue;
        $sejarah[] = [
            'tahun' => trim((string)$tahun),
            'judul' => $judul,
            'deskripsi' => trim((string)($deskripsiArr[$i] ?? '')),
        ];
    }

    $errors = [];
    if (mb_strlen($tentang) < 20) $errors[] = 'Deskripsi tentang sekolah minimal 20 karakter.';
    if (!$sejarah) $errors[] = 'Minimal satu baris sejarah wajib diisi.';

    if (!$errors) {
        konten_profil_simpan(['tentang' => $tentang, 'sejarah' => $sejarah]);
        admin_flash_set('sukses', 'Profil sekolah berhasil disimpan.');
        header('Location: ' . base_path('/admin/profil.php'));
        exit;
    }
    $profil = ['tentang' => $tentang, 'sejarah' => $sejarah];
    $formError = $errors;
}

admin_header('Profil Sekolah', 'profil');
?>

<div class="admin-card">
    <h2>Profil Sekolah</h2>
    <p class="admin-sub">Deskripsi singkat tampil di beranda (seksi "Sekilas") dan halaman <a href="<?= e(url_pages('profil.php')) ?>" target="_blank" rel="noopener">Profil Sekolah</a>. Riwayat sejarah tampil sebagai linimasa.</p>

    <?php if ($formError): ?>
        <ul class="admin-alert admin-alert-gagal admin-alert-list">
            <?php foreach ($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" class="admin-form" action="<?= e(base_path('/admin/profil.php')) ?>">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">

        <div class="admin-field">
            <label for="tentang">Tentang Sekolah <span class="wajib">*</span></label>
            <textarea id="tentang" name="tentang" rows="4" required
                      placeholder="Deskripsi singkat tentang sekolah..."><?= e($profil['tentang']) ?></textarea>
        </div>

        <div class="admin-field">
            <label>Riwayat Sejarah <span class="wajib">*</span></label>
            <div id="sejarah-list">
                <?php foreach ($profil['sejarah'] as $s): ?>
                    <div class="admin-sejarah-row">
                        <input type="text" name="sejarah[tahun][]" placeholder="Tahun (mis. 1998)" value="<?= e($s['tahun']) ?>">
                        <input type="text" name="sejarah[judul][]" placeholder="Judul (mis. Berdirinya Sekolah)" value="<?= e($s['judul']) ?>">
                        <textarea name="sejarah[deskripsi][]" rows="2" placeholder="Deskripsi singkat"><?= e($s['deskripsi']) ?></textarea>
                        <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus admin-hapus-baris">Hapus</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" id="tambah-sejarah" class="admin-btn-kecil">+ Tambah Baris Sejarah</button>
        </div>

        <div class="admin-form-aksi">
            <button type="submit" class="admin-btn-primary">Simpan Profil</button>
        </div>
    </form>
</div>

<template id="tpl-sejarah">
    <div class="admin-sejarah-row">
        <input type="text" name="sejarah[tahun][]" placeholder="Tahun (mis. 1998)">
        <input type="text" name="sejarah[judul][]" placeholder="Judul (mis. Berdirinya Sekolah)">
        <textarea name="sejarah[deskripsi][]" rows="2" placeholder="Deskripsi singkat"></textarea>
        <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus admin-hapus-baris">Hapus</button>
    </div>
</template>

<script>
document.getElementById('tambah-sejarah').addEventListener('click', function () {
    var tpl = document.getElementById('tpl-sejarah');
    document.getElementById('sejarah-list').appendChild(tpl.content.cloneNode(true));
});
document.getElementById('sejarah-list').addEventListener('click', function (ev) {
    if (ev.target.classList.contains('admin-hapus-baris')) {
        var baris = ev.target.closest('.admin-sejarah-row');
        if (baris) baris.remove();
    }
});
</script>

<?php admin_footer(); ?>
