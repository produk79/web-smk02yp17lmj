<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login();

$baseUrl = base_path('/admin/sarana.php');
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
        konten_sarana_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Sarana berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $nama = trim((string)($_POST['nama'] ?? ''));
        $ikon = trim((string)($_POST['ikon'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($nama) < 3) $errors[] = 'Nama sarana minimal 3 karakter.';
        if ($deskripsi === '') $errors[] = 'Deskripsi sarana wajib diisi.';

        if (!$errors) {
            konten_sarana_simpan([
                'nama' => $nama, 'ikon' => $ikon, 'deskripsi' => $deskripsi, 'urutan' => $urutan,
            ], $id);
            admin_flash_set('sukses', 'Sarana berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'nama' => $nama, 'ikon' => $ikon, 'deskripsi' => $deskripsi, 'urutan' => $urutan];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'nama' => '', 'ikon' => '', 'deskripsi' => '', 'urutan' => count(konten_sarana()) + 1];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_sarana() as $s) {
            if ((int)$s['id'] === $id) { $item = $s; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Sarana tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

admin_header('Kelola Sarana & Prasarana', 'sarana');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Sarana' : 'Tambah Sarana' ?></h2>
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

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="nama">Nama Sarana <span class="wajib">*</span></label>
                        <input type="text" id="nama" name="nama" required maxlength="150"
                               value="<?= e($item['nama']) ?>" placeholder="Contoh: Laboratorium Komputer">
                    </div>
                    <div class="admin-field">
                        <label for="ikon">Ikon (Emoji)</label>
                        <input type="text" id="ikon" name="ikon" maxlength="10"
                               value="<?= e($item['ikon']) ?>" placeholder="Contoh: 💻">
                        <small>Emoji yang tampil di halaman profil. Bisa dikosongkan.</small>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="deskripsi">Deskripsi Singkat <span class="wajib">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="2" required
                              placeholder="Satu-dua kalimat tentang sarana ini..."><?= e($item['deskripsi']) ?></textarea>
                </div>

                <div class="admin-field">
                    <label for="urutan">Urutan Tampil</label>
                    <input type="number" id="urutan" name="urutan" min="1" max="99" value="<?= (int)$item['urutan'] ?>">
                    <small>Angka kecil tampil lebih dulu.</small>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Sarana</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Sarana &amp; Prasarana <span class="admin-count"><?= count(konten_sarana()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Sarana</a>
    </div>

    <?php $daftar = konten_sarana(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada sarana. Klik "Tambah Sarana" untuk membuat, atau gunakan "Isi Data Acak" di Dashboard.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Sarana</th>
                        <th>Deskripsi</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $s): ?>
                        <tr>
                            <td class="admin-tanggal"><?= (int)$s['urutan'] ?></td>
                            <td><strong class="admin-judul"><?= e($s['ikon']) ?> <?= e(cuplikan($s['nama'], 60)) ?></strong></td>
                            <td><?= e(cuplikan($s['deskripsi'], 70)) ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$s['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$s['id'] ?>"
                                        data-label="sarana &quot;<?= e(cuplikan($s['nama'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
