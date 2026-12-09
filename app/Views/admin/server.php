<?php admin_header('Pengaturan Server', 'server');
?>

<?php if ($pesan): ?>
    <div class="admin-alert <?= $pesanTipe === 'gagal' ? 'admin-alert-gagal' : 'admin-alert-sukses' ?>"><?= e($pesan) ?></div>
<?php endif; ?>
<?php if ($hasilTes): ?>
    <div class="admin-card"><pre class="admin-pre"><?= e($hasilTes) ?></pre></div>
<?php endif; ?>

<div class="admin-card">
    <h2>Status Saat Ini</h2>
    <table class="admin-tabel admin-tabel-detail">
        <tbody>
            <tr><th>Mode</th><td><?= DEMO_MODE ? 'Demo (data disimpan lokal di folder writable/data/)' : '✅ Terhubung ke database Turso' ?></td></tr>
            <tr><th>Database Key (URL)</th><td><code><?= e(TURSO_URL !== '' ? turso_url_normal(TURSO_URL) : '—') ?></code></td></tr>
            <tr><th>Token Key (password)</th><td><code><?= e(server_mask(TURSO_TOKEN)) ?></code></td></tr>
            <tr><th>File konfigurasi</th><td><?= $configLocalAda ? 'config.local.php tersedia' : ($configRuntimeAda ? 'writable/turso-config.php' : 'Belum ada (mode demo aktif)') ?></td></tr>
            <tr><th>Izin tulis</th><td>Website: <?= $rootWritable ? '✅' : '❌' ?> &nbsp; Folder data: <?= $dataWritable ? '✅' : '❌' ?></td></tr>
        </tbody>
    </table>
</div>

<div class="admin-card">
    <h2>Koneksi Database Eksternal (Turso)</h2>
    <p class="admin-hint">
        Hubungkan website ini ke database Turso dengan mengisi <strong>Database Key</strong> (URL database)
        dan <strong>Token Key</strong> (password). Saat disimpan, seluruh tabel dibuat otomatis, data website
        saat ini diimpor ke database, dan website langsung membaca/menulis data ke database tersebut.
    </p>
    <div class="admin-card-turso-cara">
        <h3>Cara mendapatkan Database Key &amp; Token Key (Turso CLI)</h3>
        <ol>
            <li>Buat database: <code>turso db create nama-database</code></li>
            <li>Lihat URL (Database Key): <code>turso db show nama-database --url</code> → hasilnya seperti <code>libsql://nama-database-organisasi.turso.io</code></li>
            <li>Buat token (Token Key): <code>turso db tokens create nama-database</code></li>
            <li>Salin keduanya ke kolom di bawah, klik <strong>Tes Koneksi</strong>, lalu <strong>Simpan &amp; Inisialisasi</strong>.</li>
        </ol>
    </div>
    <form method="post" action="" class="admin-form">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
        <div class="admin-field">
            <label for="db_url">Database Key (URL database)</label>
            <input type="text" id="db_url" name="db_url" placeholder="libsql://nama-database-organisasi.turso.io" value="<?= e(admin_old('db_url', TURSO_URL)) ?>">
            <small>Contoh: libsql://db-sekolah-organisasi.turso.io atau https://...</small>
        </div>
        <div class="admin-field">
            <label for="db_token">Token Key (password database)</label>
            <input type="password" id="db_token" name="db_token" placeholder="Token rahasia Turso">
            <small>Token tidak pernah ditampilkan kembali secara utuh demi keamanan.</small>
        </div>
        <div class="admin-form-aksi">
            <button type="submit" name="mode" value="tes" class="admin-btn-secondary">Tes Koneksi</button>
            <button type="submit" name="mode" value="simpan" class="admin-btn-primary"
                    onclick="return confirm('Simpan kredensial ke config.local.php, buat tabel database, dan impor data website?');">Simpan &amp; Inisialisasi</button>
        </div>
    </form>
    <p class="admin-hint admin-hint-peringatan">Kredensial disimpan di <code>config.local.php</code> di server — jangan pernah mengunggah file itu ke repositori publik.</p>
</div>

<div class="admin-card">
    <h2>Backup Database Website</h2>
    <p>Unduh seluruh isi website (konten, akun, pendaftar, pengaturan) dalam satu file JSON untuk disimpan sebagai cadangan.</p>
    <a href="<?= e(base_path('/admin/backup.php')) ?>" class="admin-btn-primary">&#11015; Unduh Backup JSON</a>
</div>

<div class="admin-card">
    <h2>API Eksternal</h2>
    <p>Kelola konfigurasi API eksternal (API key, password, dan website sumber) di halaman berikut.</p>
    <a href="<?= e(base_path('/admin/api-eksternal.php')) ?>" class="admin-btn-secondary">Buka Pengaturan API Eksternal &rarr;</a>
</div>

<?php admin_footer(); ?>
