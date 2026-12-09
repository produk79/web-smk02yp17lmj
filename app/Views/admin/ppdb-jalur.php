<?php admin_header('Jalur PPDB', 'ppdb-jalur');
?>

<?php if ($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open>
    <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="formJudul">
        <div class="admin-modal-head">
            <h2 id="formJudul"><?= ($item['id'] ?? null) ? 'Edit Jalur PPDB' : 'Tambah Jalur PPDB' ?></h2>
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
                        <label for="nama">Nama Jalur <span class="wajib">*</span></label>
                        <input type="text" id="nama" name="nama" required maxlength="80"
                               value="<?= e($item['nama'] ?? '') ?>" placeholder="Contoh: Prestasi">
                    </div>
                    <div class="admin-field">
                        <label for="ikon">Ikon (Emoji)</label>
                        <input type="text" id="ikon" name="ikon" maxlength="10"
                               value="<?= e($item['ikon'] ?? '') ?>" placeholder="🏆">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="deskripsi">Deskripsi <span class="wajib">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" required
                              placeholder="Penjelasan singkat jalur pendaftaran..."><?= e($item['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="admin-field">
                    <label for="syarat">Syarat Pendaftaran</label>
                    <textarea id="syarat" name="syarat" rows="6"
                              placeholder="Satu syarat per baris..."><?= e($item['syarat'] ?? '') ?></textarea>
                    <small>Satu syarat per baris. Tiga syarat pertama tampil di halaman PPDB.</small>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="biaya_mode">Biaya Pendaftaran</label>
                        <select id="biaya_mode" name="biaya_mode">
                            <option value="gratis" <?= ($item['biaya_mode'] ?? 'gratis') === 'gratis' ? 'selected' : '' ?>>Gratis</option>
                            <option value="nominal" <?= ($item['biaya_mode'] ?? 'gratis') === 'nominal' ? 'selected' : '' ?>>Nominal (Rp)</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="biaya_nominal">Nominal Biaya (Rp)</label>
                        <input type="number" id="biaya_nominal" name="biaya_nominal" min="0" step="1000"
                               value="<?= (int)($item['biaya_nominal'] ?? 0) ?>">
                        <small>Dipakai hanya bila memilih "Nominal".</small>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="urutan">Urutan Tampil</label>
                    <input type="number" id="urutan" name="urutan" min="0" max="99" value="<?= (int)($item['urutan'] ?? 0) ?>">
                    <small>Angka kecil tampil lebih dulu.</small>
                </div>

                <div class="admin-form-aksi">
                    <button type="submit" class="admin-btn-primary">Simpan Jalur</button>
                    <a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2>Jalur / Jenis PPDB <span class="admin-count"><?= count($daftar) ?></span></h2>
        <a href="<?= e(admin_url($baseUrl, ['aksi' => 'baru'])) ?>" class="admin-btn-primary">+ Tambah Jalur</a>
    </div>
    <p class="admin-hint">Jalur di sini otomatis tampil di halaman PPDB publik dan pilihan jalur pada formulir pendaftaran.</p>

    <?php if (!$daftar): ?>
        <p class="admin-kosong">Belum ada jalur PPDB. Klik "Tambah Jalur" untuk membuatnya.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Jalur</th>
                        <th>Biaya</th>
                        <th class="admin-table-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $j): ?>
                        <tr>
                            <td class="admin-tanggal"><?= (int)$j['urutan'] ?></td>
                            <td>
                                <strong class="admin-judul"><?= e($j['ikon'] ?? '') ?> <?= e($j['nama']) ?></strong>
                                <div class="admin-tanggal"><?= e(cuplikan($j['deskripsi'] ?? '', 90)) ?></div>
                            </td>
                            <td>
                                <?= ($j['biaya_mode'] ?? 'gratis') === 'nominal'
                                    ? 'Rp' . number_format((int)($j['biaya_nominal'] ?? 0), 0, ',', '.')
                                    : 'Gratis' ?>
                            </td>
                            <td class="admin-table-aksi">
                                <a href="<?= e(admin_url($baseUrl, ['aksi' => 'edit', 'id' => (int)$j['id']])) ?>" class="admin-btn-kecil">Edit</a>
                                <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus"
                                        data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$j['id'] ?>"
                                        data-label="jalur PPDB &quot;<?= e($j['nama']) ?>&quot;">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>
