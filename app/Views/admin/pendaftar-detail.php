<?php admin_header('Detail Pendaftar', 'pendaftar');
    ?>
    <div class="admin-card">
        <p><a href="<?= e(base_path('/admin/pendaftar.php')) ?>" class="admin-link">&larr; Kembali ke daftar pendaftar</a></p>
        <div class="admin-detail-head">
            <div>
                <h2><?= e($detail['nama_lengkap']) ?></h2>
                <p>No. Pendaftaran: <strong><?= e($detail['no_pendaftaran']) ?></strong> — Daftar: <?= e($detail['created_at'] ?? '-') ?></p>
            </div>
            <span class="badge-status <?= e($statusKelas[$detail['status'] ?? 'pending'] ?? 'badge-status-pending') ?>">
                <?= e($statusLabel[$detail['status'] ?? 'pending'] ?? 'Menunggu Verifikasi') ?>
            </span>
            <span class="badge-status <?= e($bayarKelas[$detail['status_bayar'] ?? 'belum'] ?? 'badge-bayar-belum') ?>">
                Administrasi: <?= e($bayarLabel[$detail['status_bayar'] ?? 'belum'] ?? 'Belum Lunas') ?>
            </span>
        </div>

        <form method="post" action="" class="admin-status-form">
            <input type="hidden" name="mode" value="status">
            <input type="hidden" name="no" value="<?= e($detail['no_pendaftaran']) ?>">
            <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
            <label for="status">Status Seleksi</label>
            <select name="status" id="status">
                <option value="pending" <?= ($detail['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                <option value="lolos" <?= ($detail['status'] ?? '') === 'lolos' ? 'selected' : '' ?>>Lolos</option>
                <option value="belum_lolos" <?= ($detail['status'] ?? '') === 'belum_lolos' ? 'selected' : '' ?>>Belum Lolos</option>
            </select>
            <label for="status_bayar">Verifikasi Administrasi</label>
            <select name="status_bayar" id="status_bayar">
                <option value="belum" <?= ($detail['status_bayar'] ?? '') === 'belum' ? 'selected' : '' ?>>Belum Lunas</option>
                <option value="lunas" <?= ($detail['status_bayar'] ?? '') === 'lunas' ? 'selected' : '' ?>>Lunas</option>
            </select>
            <label for="payment_nominal">Nominal (Rp)</label><input type="number" min="0" step="1000" name="payment_nominal" id="payment_nominal" value="<?= (int)($detail['payment_nominal'] ?? 0) ?>">
            <label for="payment_date">Tanggal Bayar</label><input type="date" name="payment_date" id="payment_date" value="<?= e($detail['payment_date'] ?? '') ?>">
            <label for="payment_note">Catatan</label><input type="text" name="payment_note" id="payment_note" maxlength="160" value="<?= e($detail['payment_note'] ?? '') ?>">
            <button type="submit" class="admin-btn-primary">Simpan Status</button>
        </form>
    </div>

    <div class="admin-card">
        <h2>Data Calon Siswa</h2>
        <table class="admin-tabel admin-tabel-detail">
            <tbody>
                <tr><th>NISN</th><td><?= e($detail['nisn'] ?? '-') ?></td></tr>
                <tr><th>Username Login</th><td><?= e($detail['username'] ?? '-') ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= e(($detail['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-laki') ?></td></tr>
                <tr><th>Tempat, Tanggal Lahir</th><td><?= e($detail['tempat_lahir'] ?? '-') ?>, <?= e($detail['tanggal_lahir'] ?? '-') ?></td></tr>
                <tr><th>Asal Sekolah</th><td><?= e($detail['asal_sekolah'] ?? '-') ?></td></tr>
                <tr><th>Jalur</th><td><?= e(strtoupper($detail['jalur'] ?? '-')) ?></td></tr>
                <tr><th>Pilihan 1 / 2</th><td><?= e($detail['jurusan_1'] ?? '-') ?> / <?= e($detail['jurusan_2'] ?? '-') ?></td></tr>
                <tr><th>Administrasi</th><td>Rp <?= e(number_format((int)($detail['payment_nominal'] ?? 0), 0, ',', '.')) ?> — <?= e($detail['payment_date'] ?? '-') ?> — <?= e($detail['payment_note'] ?? '-') ?></td></tr>
                <tr><th>Email</th><td><?= e($detail['email'] ?? '-') ?></td></tr>
                <tr><th>No. HP</th><td><?= e($detail['no_hp'] ?? '-') ?></td></tr>
                <tr><th>Alamat</th><td><?= e(($detail['alamat_lengkap'] ?? '') . ', RT/RW ' . ($detail['rt_rw'] ?? '-') . ', ' . ($detail['kelurahan'] ?? '') . ', ' . ($detail['kecamatan'] ?? '') . ', ' . ($detail['kab_kota'] ?? '') . ', ' . ($detail['provinsi'] ?? '') . ' ' . ($detail['kode_pos'] ?? '')) ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h2>Data Orang Tua</h2>
        <table class="admin-tabel admin-tabel-detail">
            <tbody>
                <tr><th>Ayah</th><td><?= e($detail['nama_ayah'] ?? '-') ?> — <?= e($detail['pekerjaan_ayah'] ?? '-') ?> — <?= e($detail['hp_ayah'] ?? '-') ?></td></tr>
                <tr><th>Ibu</th><td><?= e($detail['nama_ibu'] ?? '-') ?> — <?= e($detail['pekerjaan_ibu'] ?? '-') ?> — <?= e($detail['hp_ibu'] ?? '-') ?></td></tr>
                <tr><th>Hobi</th><td><?= e($detail['hobi'] ?? '-') ?></td></tr>
                <tr><th>Minat &amp; Bakat</th><td><?= e($detail['minat_bakat'] ?? '-') ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h2>Berkas</h2>
        <div class="admin-berkas-grid">
            <figure>
                <img src="<?= e(img_url($detail['foto'] ?? '')) ?>" alt="Pas foto" class="admin-berkas-img">
                <figcaption>Pas Foto</figcaption>
            </figure>
            <figure>
                <img src="<?= e(img_url($detail['kk'] ?? '')) ?>" alt="Kartu Keluarga" class="admin-berkas-img">
                <figcaption>Kartu Keluarga</figcaption>
            </figure>
        </div>
    </div>
    <?php
    admin_footer();
    exit;
}

$daftar = pendaftar_daftar();