<?= $this->include('layouts/header') ?>
<section class="page-hero page-hero-mini" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Lengkapi Data</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span>
            <a href="<?= url_pages('portal.php') ?>">Portal</a> <span>/</span>
            <span>Lengkapi Data</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container form-ppdb-wrap">
        <div class="form-ppdb-intro">
            <span class="section-eyebrow">No. Pendaftaran <?= e($calon['no_pendaftaran'] ?? '-') ?></span>
            <h2 class="section-title">Lengkapi <span class="text-accent">Data Calon Siswa</span></h2>
            <p>Lengkapi data di bawah ini agar berkas pendaftaran kamu semakin lengkap untuk diverifikasi panitia.</p>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-err">
                <strong>Mohon perbaiki hal berikut:</strong>
                <ul class="alert-list">
                    <?php foreach (array_unique($errors) as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($sukses): ?>
            <div class="alert alert-ok"><strong>Berhasil!</strong> Data kamu sudah diperbarui. Terima kasih.</div>
        <?php endif; ?>

        <form method="post" action="" enctype="multipart/form-data" class="form-ppdb" novalidate>

            <!-- ===== DATA SISWA ===== -->
            <fieldset class="form-section">
                <legend><span class="form-sec-no">1</span> Data Siswa</legend>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nisn">NISN (10 digit)</label>
                        <input type="text" id="nisn" name="nisn" inputmode="numeric" pattern="\d{10}" maxlength="10" value="<?= e($v('nisn')) ?>" placeholder="Contoh: 0061234567">
                    </div>
                    <div class="form-group">
                        <label for="asal_sekolah">Asal Sekolah (SMP/MTs)</label>
                        <input type="text" id="asal_sekolah" name="asal_sekolah" maxlength="100" value="<?= e($v('asal_sekolah')) ?>" placeholder="Contoh: SMP Negeri 1 Malang">
                    </div>
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" maxlength="60" value="<?= e($v('tempat_lahir')) ?>" placeholder="Contoh: Malang">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="<?= e(date('Y-m-d')) ?>" value="<?= e($v('tanggal_lahir')) ?>">
                    </div>
                </div>
            </fieldset>

            <!-- ===== ALAMAT ===== -->
            <fieldset class="form-section">
                <legend><span class="form-sec-no">2</span> Alamat Lengkap</legend>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="provinsi">Provinsi</label>
                        <select id="provinsi" name="provinsi">
                            <option value="">— Pilih Provinsi —</option>
                            <?php foreach ($provinsiList as $prov): ?>
                                <option value="<?= e($prov) ?>" <?= $v('provinsi') === $prov ? 'selected' : '' ?>><?= e($prov) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="kab_kota">Kabupaten/Kota</label>
                        <input type="text" id="kab_kota" name="kab_kota" maxlength="60" value="<?= e($v('kab_kota')) ?>" placeholder="Contoh: Kota Malang">
                    </div>
                    <div class="form-group">
                        <label for="kecamatan">Kecamatan</label>
                        <input type="text" id="kecamatan" name="kecamatan" maxlength="60" value="<?= e($v('kecamatan')) ?>" placeholder="Contoh: Lowokwaru">
                    </div>
                    <div class="form-group">
                        <label for="kelurahan">Kelurahan/Desa</label>
                        <input type="text" id="kelurahan" name="kelurahan" maxlength="60" value="<?= e($v('kelurahan')) ?>" placeholder="Contoh: Ketawanggede">
                    </div>
                    <div class="form-group">
                        <label for="rt_rw">RT / RW</label>
                        <input type="text" id="rt_rw" name="rt_rw" maxlength="10" value="<?= e($v('rt_rw')) ?>" placeholder="Contoh: 003/005">
                    </div>
                    <div class="form-group">
                        <label for="kode_pos">Kode Pos</label>
                        <input type="text" id="kode_pos" name="kode_pos" inputmode="numeric" pattern="\d{5}" maxlength="5" value="<?= e($v('kode_pos')) ?>" placeholder="Contoh: 65145">
                    </div>
                    <div class="form-group form-span-2">
                        <label for="alamat_lengkap">Alamat Lengkap (nama jalan, nomor rumah, patokan)</label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" placeholder="Contoh: Jl. Candi Panggung No. 12, dekat Masjid Al-Ikhlas"><?= e($v('alamat_lengkap')) ?></textarea>
                    </div>
                </div>
            </fieldset>

            <!-- ===== ORANG TUA ===== -->
            <fieldset class="form-section">
                <legend><span class="form-sec-no">3</span> Data Orang Tua / Wali</legend>
                <div class="ortu-grid">
                    <div class="ortu-card ortu-ayah">
                        <h3>Data Ayah / Wali</h3>
                        <div class="form-group">
                            <label for="nama_ayah">Nama Ayah</label>
                            <input type="text" id="nama_ayah" name="nama_ayah" maxlength="100" value="<?= e($v('nama_ayah')) ?>">
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                            <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" maxlength="60" value="<?= e($v('pekerjaan_ayah')) ?>" placeholder="Contoh: Wiraswasta">
                        </div>
                        <div class="form-group">
                            <label for="hp_ayah">No. HP Ayah</label>
                            <input type="tel" id="hp_ayah" name="hp_ayah" maxlength="15" value="<?= e($v('hp_ayah')) ?>">
                        </div>
                    </div>
                    <div class="ortu-card ortu-ibu">
                        <h3>Data Ibu / Wali</h3>
                        <div class="form-group">
                            <label for="nama_ibu">Nama Ibu</label>
                            <input type="text" id="nama_ibu" name="nama_ibu" maxlength="100" value="<?= e($v('nama_ibu')) ?>">
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                            <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" maxlength="60" value="<?= e($v('pekerjaan_ibu')) ?>" placeholder="Contoh: Ibu Rumah Tangga">
                        </div>
                        <div class="form-group">
                            <label for="hp_ibu">No. HP Ibu</label>
                            <input type="tel" id="hp_ibu" name="hp_ibu" maxlength="15" value="<?= e($v('hp_ibu')) ?>">
                        </div>
                    </div>
                </div>
            </fieldset>

            <!-- ===== MINAT & BERKAS ===== -->
            <fieldset class="form-section">
                <legend><span class="form-sec-no">4</span> Minat &amp; Berkas</legend>
                <div class="form-grid">
                    <div class="form-group form-span-2">
                        <label for="hobi">Hobi</label>
                        <input type="text" id="hobi" name="hobi" maxlength="150" value="<?= e($v('hobi')) ?>" placeholder="Contoh: Bermain futsal, desain grafis, bermain musik">
                    </div>
                    <div class="form-group form-span-2">
                        <label for="minat_bakat">Minat &amp; Bakat / Prestasi</label>
                        <textarea id="minat_bakat" name="minat_bakat" rows="3" placeholder="Contoh: Juara 2 lomba desain poster tingkat kota"><?= e($v('minat_bakat')) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="foto">Ganti Pas Foto <span class="opsional">(opsional)</span></label>
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
                        <small class="form-hint"><?= !empty($calon['foto']) ? 'Foto saat ini sudah terunggah.' : 'Belum ada foto terunggah.' ?> JPG/PNG/WebP maks 2 MB.</small>
                    </div>
                    <div class="form-group">
                        <label for="kk">Unggah Kartu Keluarga <span class="opsional">(opsional)</span></label>
                        <input type="file" id="kk" name="kk" accept=".jpg,.jpeg,.png,.webp">
                        <small class="form-hint"><?= !empty($calon['kk']) ? 'KK saat ini sudah terunggah.' : 'Belum ada KK terunggah.' ?> JPG/PNG/WebP maks 2 MB.</small>
                    </div>
                </div>
            </fieldset>

            <div class="form-aksi-bar">
                <a href="<?= url_pages('portal.php') ?>" class="btn btn-primary">Kembali ke Portal</a>
                <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</section>

<?= $this->include('layouts/footer') ?>
