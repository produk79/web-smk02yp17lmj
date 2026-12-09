<?php admin_header('Kelola Agenda', 'agenda');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= $item['id'] ? 'Edit Agenda' : 'Tambah Agenda' ?></h2>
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
                    <label for="judul">Nama Agenda <span class="wajib">*</span></label>
                    <input type="text" id="judul" name="judul" required maxlength="150"
                           value="<?= e($item['title']) ?>" placeholder="Contoh: Ujian Akhir Semester Ganjil">
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="tanggal">Tanggal <span class="wajib">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" required value="<?= e($item['date']) ?>">
                    </div>
                    <div class="admin-field">
                        <label for="waktu">Waktu</label>
                        <input type="text" id="waktu" name="waktu" maxlength="40"
                               value="<?= e($item['time']) ?>" placeholder="mis. 08.00 WIB">
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="lokasi">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" maxlength="150"
                               value="<?= e($item['location']) ?>" placeholder="mis. Aula Sekolah">
                    </div>
                    <div class="admin-field">
                        <label for="deskripsi">Keterangan</label>
                        <input type="text" id="deskripsi" name="deskripsi" maxlength="200"
                               value="<?= e($item['description']) ?>" placeholder="Catatan singkat (opsional)">
                    </div>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Agenda</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Daftar Agenda <span class="admin-count"><?= count(konten_agenda()) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Agenda</a>
    </div>

    <?php $daftar = konten_agenda(); ?>
    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada agenda. Klik "Tambah Agenda" untuk membuat, atau gunakan "Isi Data Acak" di Dashboard.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Agenda</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Lokasi</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $a): ?>
                        <tr>
                            <td>
                                <strong class="admin-judul"><?= e(cuplikan($a['title'], 60)) ?></strong>
                                <?php if (!empty($a['description'])): ?>
                                    <small class="admin-sub"><?= e(cuplikan($a['description'], 60)) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="admin-tanggal"><?= e(tanggal_pendek($a['date'])) ?></td>
                            <td><?= e($a['time'] ?: '—') ?></td>
                            <td><?= e($a['location'] ?: '—') ?></td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$a['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$a['id'] ?>"
                                        data-label="agenda &quot;<?= e(cuplikan($a['title'], 40)) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
