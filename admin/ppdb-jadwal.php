<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/ppdb-jadwal.php');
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
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            admin_flash_set('gagal', 'Jadwal PPDB tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        try {
            konten_jadwal_ppdb_hapus($id);
            admin_flash_set('sukses', 'Jadwal PPDB berhasil dihapus.');
        } catch (Throwable $e) {
            admin_flash_set('gagal', 'Gagal menghapus jadwal PPDB: ' . $e->getMessage());
        }
        header('Location: ' . $baseUrl);
        exit;
    }

    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $tahapan = trim((string)($_POST['tahapan'] ?? ''));
        $mulai = trim((string)($_POST['mulai'] ?? ''));
        $selesai = trim((string)($_POST['selesai'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($tahapan) < 3) $errors[] = 'Nama tahapan minimal 3 karakter.';
        if ($mulai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $mulai)) $errors[] = 'Tanggal mulai tidak valid.';
        if ($selesai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $selesai)) $errors[] = 'Tanggal selesai tidak valid.';
        if ($mulai !== '' && $selesai !== '' && $selesai < $mulai) $errors[] = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';

        if (!$errors) {
            try {
                konten_jadwal_ppdb_simpan([
                    'tahapan' => $tahapan,
                    'mulai' => $mulai,
                    'selesai' => $selesai,
                    'urutan' => $urutan,
                ], $id);
                admin_flash_set('sukses', 'Jadwal PPDB berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
                header('Location: ' . $baseUrl);
                exit;
            } catch (Throwable $e) {
                $errors[] = 'Gagal menyimpan jadwal PPDB: ' . $e->getMessage();
            }
        }

        $tampilForm = true;
        $item = [
            'id' => $id, 'tahapan' => $tahapan, 'mulai' => $mulai,
            'selesai' => $selesai, 'urutan' => $urutan,
        ];
        $formError = $errors;
    }
}

if (!$tampilForm) {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'tahapan' => '', 'mulai' => '', 'selesai' => '', 'urutan' => count(konten_jadwal_ppdb()) + 1];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_jadwal_ppdb() as $j) {
            if ((int)$j['id'] === $id) { $item = $j; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Jadwal PPDB tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

$daftar = konten_jadwal_ppdb();

admin_header('Jadwal PPDB', 'ppdb-jadwal');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= ($item['id'] ?? null) ? 'Edit Jadwal PPDB' : 'Tambah Jadwal PPDB' ?></h2>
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
                    <label for="tahapan">Nama Tahapan <span class="wajib">*</span></label>
                    <input type="text" id="tahapan" name="tahapan" required maxlength="120"
                           value="<?= e($item['tahapan'] ?? '') ?>" placeholder="Contoh: Pendaftaran Gelombang 1">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="mulai">Tanggal Mulai</label>
                        <input type="date" id="mulai" name="mulai" value="<?= e($item['mulai'] ?? '') ?>">
                    </div>
                    <div class="admin-field">
                        <label for="selesai">Tanggal Selesai</label>
                        <input type="date" id="selesai" name="selesai" value="<?= e($item['selesai'] ?? '') ?>">
                        <small>Kosongkan bila hanya satu hari.</small>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="urutan">Urutan Tahapan</label>
                    <input type="number" id="urutan" name="urutan" min="0" max="99" value="<?= (int)($item['urutan'] ?? 0) ?>">
                    <small>Angka kecil tampil lebih dulu.</small>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Jadwal</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Jadwal &amp; Tahapan PPDB <span class="admin-count"><?= count($daftar) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Tahapan</a>
    </div>
    <p class="admin-hint">Jadwal ini otomatis tampil pada tabel jadwal di halaman PPDB publik.</p>

    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada jadwal PPDB. Klik "Tambah Tahapan" untuk membuatnya.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Tahapan</th>
                        <th>Waktu</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $j): ?>
                        <?php
                        $mulai = !empty($j['mulai']) ? tanggal_id($j['mulai']) : '';
                        $selesai = !empty($j['selesai']) ? tanggal_id($j['selesai']) : '';
                        $waktu = $mulai;
                        if ($selesai !== '' && $selesai !== $mulai) $waktu .= ' — ' . $selesai;
                        ?>
                        <tr>
                            <td class="admin-tanggal"><?= (int)$j['urutan'] ?></td>
                            <td><strong class="admin-judul"><?= e($j['tahapan']) ?></strong></td>
                            <td><?= e($waktu ?: '-') ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$j['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$j['id'] ?>"
                                        data-label="tahapan &quot;<?= e($j['tahapan']) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
