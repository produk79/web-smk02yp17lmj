<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/karyawan.php';
admin_require_login([], 'karyawan');

$baseUrl = base_path('/admin/karyawan.php');
$tampilForm = false;
$item = null;
$formError = [];

function karyawan_tanggal_valid($tanggal) {
    if (!is_string($tanggal) || $tanggal === '') return false;
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d instanceof DateTime && $d->format('Y-m-d') === $tanggal;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');

    if ($mode === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $target = karyawan_cari($id);
        if (!$target) {
            admin_flash_set('gagal', 'Data karyawan tidak ditemukan.');
        } else {
            karyawan_hapus($id);
            admin_flash_set('sukses', 'Data karyawan "' . $target['nama'] . '" berhasil dihapus.');
        }
        header('Location: ' . $baseUrl);
        exit;
    }

    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $data = [
            'no_induk' => trim((string)($_POST['no_induk'] ?? '')),
            'nama' => trim((string)($_POST['nama'] ?? '')),
            'jabatan' => trim((string)($_POST['jabatan'] ?? '')),
            'tgl_masuk' => trim((string)($_POST['tgl_masuk'] ?? '')),
            'tgl_berhenti' => trim((string)($_POST['tgl_berhenti'] ?? '')),
            'no_hp' => trim((string)($_POST['no_hp'] ?? '')),
            'email' => trim((string)($_POST['email'] ?? '')),
            'alamat' => trim((string)($_POST['alamat'] ?? '')),
            'status' => trim((string)($_POST['status'] ?? 'aktif')),
            'catatan' => trim((string)($_POST['catatan'] ?? '')),
        ];

        if ($data['no_induk'] === '') {
            $formError[] = 'Nomor induk wajib diisi.';
        } elseif (!preg_match('/^[A-Za-z0-9._\/-]{2,30}$/', $data['no_induk'])) {
            $formError[] = 'Nomor induk hanya boleh huruf, angka, titik, garis bawah, garis miring, dan strip (2—30 karakter).';
        } elseif (karyawan_cari_no_induk($data['no_induk'], (int)$id)) {
            $formError[] = 'Nomor induk sudah dipakai karyawan lain.';
        }
        if (mb_strlen($data['nama']) < 3) $formError[] = 'Nama karyawan minimal 3 karakter.';
        if (mb_strlen($data['jabatan']) < 2) $formError[] = 'Jabatan/posisi wajib diisi.';
        if (!karyawan_tanggal_valid($data['tgl_masuk'])) $formError[] = 'Tanggal masuk tidak valid (format YYYY-MM-DD).';
        if ($data['tgl_berhenti'] !== '') {
            if (!karyawan_tanggal_valid($data['tgl_berhenti'])) {
                $formError[] = 'Tanggal berhenti tidak valid (format YYYY-MM-DD).';
            } elseif (karyawan_tanggal_valid($data['tgl_masuk']) && $data['tgl_berhenti'] < $data['tgl_masuk']) {
                $formError[] = 'Tanggal berhenti tidak boleh lebih awal dari tanggal masuk.';
            }
        }
        if ($data['no_hp'] === '') {
            $formError[] = 'Nomor HP wajib diisi.';
        } elseif (!preg_match('/^[0-9+()\s-]{8,25}$/', $data['no_hp'])) {
            $formError[] = 'Nomor HP tidak valid (8—25 karakter, boleh angka, spasi, +, -, dan tanda kurung).';
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $formError[] = 'Alamat email tidak valid.';
        }
        if (!in_array($data['status'], ['aktif', 'nonaktif'], true)) {
            $formError[] = 'Status karyawan tidak valid.';
        }
        if ($data['tgl_berhenti'] !== '') $data['status'] = 'nonaktif';

        if (!$formError) {
            karyawan_simpan($data, $id);
            admin_flash_set('sukses', 'Data karyawan "' . $data['nama'] . '" berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = array_merge($data, ['id' => $id]);
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = [
            'id' => null, 'no_induk' => '', 'nama' => '', 'jabatan' => '',
            'tgl_masuk' => date('Y-m-d'), 'tgl_berhenti' => '', 'no_hp' => '',
            'email' => '', 'alamat' => '', 'status' => 'aktif', 'catatan' => '',
        ];
    } elseif ($aksi === 'edit') {
        $item = karyawan_cari((int)qs('id'));
        if (!$item) {
            admin_flash_set('gagal', 'Data karyawan tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

$filter = [
    'q' => trim((string)($_GET['q'] ?? '')),
    'status' => trim((string)($_GET['status'] ?? '')),
];
$daftar = karyawan_daftar($filter);
$total = karyawan_jumlah();
$totalAktif = karyawan_jumlah('aktif');
$totalNonaktif = karyawan_jumlah('nonaktif');

admin_header('Data Karyawan', 'karyawan');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= !empty($item['id']) ? 'Edit Data Karyawan' : 'Tambah Data Karyawan' ?></h2>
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
                        <label for="no_induk">No. Induk <span class="wajib">*</span></label>
                        <input type="text" id="no_induk" name="no_induk" required maxlength="30"
                               value="<?= e($item['no_induk']) ?>" placeholder="Contoh: KRY-016">
                    </div>
                    <div class="admin-field">
                        <label for="nama">Nama Karyawan <span class="wajib">*</span></label>
                        <input type="text" id="nama" name="nama" required maxlength="100"
                               value="<?= e($item['nama']) ?>" placeholder="Nama lengkap beserta gelar">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="jabatan">Jabatan / Posisi <span class="wajib">*</span></label>
                    <input type="text" id="jabatan" name="jabatan" required maxlength="100"
                           value="<?= e($item['jabatan']) ?>" placeholder="Contoh: Guru Matematika / Staf Tata Usaha">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="tgl_masuk">Tanggal Masuk <span class="wajib">*</span></label>
                        <input type="date" id="tgl_masuk" name="tgl_masuk" required value="<?= e($item['tgl_masuk']) ?>">
                    </div>
                    <div class="admin-field">
                        <label for="tgl_berhenti">Tanggal Berhenti</label>
                        <input type="date" id="tgl_berhenti" name="tgl_berhenti" value="<?= e($item['tgl_berhenti']) ?>">
                        <small>Kosongkan jika karyawan masih aktif.</small>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="no_hp">Nomor HP <span class="wajib">*</span></label>
                        <input type="tel" id="no_hp" name="no_hp" required maxlength="25"
                               value="<?= e($item['no_hp']) ?>" placeholder="Contoh: 0812-3456-7890">
                    </div>
                    <div class="admin-field">
                        <label for="email">Email (opsional)</label>
                        <input type="email" id="email" name="email" maxlength="100"
                               value="<?= e($item['email']) ?>" placeholder="nama@smkcendekia.sch.id">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="alamat">Alamat (opsional)</label>
                    <input type="text" id="alamat" name="alamat" maxlength="200"
                           value="<?= e($item['alamat']) ?>" placeholder="Alamat tempat tinggal">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="aktif" <?= ($item['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= ($item['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif / Berhenti</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="catatan">Catatan (opsional)</label>
                        <input type="text" id="catatan" name="catatan" maxlength="200"
                               value="<?= e($item['catatan']) ?>" placeholder="Keterangan tambahan">
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Data Karyawan</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <div>
            <h2>Data Karyawan <span class="admin-count"><?= count($daftar) ?></span></h2>
            <p class="admin-hint">Total <?= number_format($total, 0, ',', '.') ?> karyawan — <?= number_format($totalAktif, 0, ',', '.') ?> aktif, <?= number_format($totalNonaktif, 0, ',', '.') ?> nonaktif.</p>
        </div>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Karyawan</a>
    </div>

    <form method="get" action="<?= e($baseUrl) ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px">
        <div class="admin-field" style="margin:0;min-width:220px;flex:1">
            <label for="q">Cari karyawan</label>
            <input type="text" id="q" name="q" value="<?= e($filter['q']) ?>" placeholder="Nama, no. induk, jabatan, atau HP">
        </div>
        <div class="admin-field" style="margin:0;min-width:160px">
            <label for="statusFilter">Status</label>
            <select id="statusFilter" name="status">
                <option value="">Semua status</option>
                <option value="aktif" <?= $filter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $filter['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <button type="submit" class="admin-btn-primary">Cari</button>
        <?php if ($filter['q'] !== '' || $filter['status'] !== ''): ?>
            <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" style="align-self:center">Reset</a>
        <?php endif; ?>
    </form>

    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada data karyawan yang cocok. Klik "Tambah Karyawan" untuk menambahkan data baru.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No. Induk</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan / Posisi</th>
                        <th>Tgl. Masuk</th>
                        <th>Tgl. Berhenti</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $k): ?>
                        <tr>
                            <td><strong><?= e($k['no_induk'] ?? '-') ?></strong></td>
                            <td>
                                <strong class="admin-judul"><?= e($k['nama'] ?? '-') ?></strong>
                                <?php if (!empty($k['email'])): ?><br><small><?= e($k['email']) ?></small><?php endif; ?>
                            </td>
                            <td><?= e($k['jabatan'] ?? '-') ?></td>
                            <td class="admin-tanggal"><?= e($k['tgl_masuk'] ?: '-') ?></td>
                            <td class="admin-tanggal"><?= e($k['tgl_berhenti'] ?: '—') ?></td>
                            <td><?= e($k['no_hp'] ?: '-') ?></td>
                            <td>
                                <span class="admin-role-badge <?= ($k['status'] ?? 'aktif') === 'aktif' ? 'admin-role-guru' : 'admin-role-calon' ?>">
                                    <?= ($k['status'] ?? 'aktif') === 'aktif' ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$k['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$k['id'] ?>"
                                        data-label="karyawan &quot;<?= e(cuplikan($k['nama'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
