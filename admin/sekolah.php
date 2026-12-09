<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/sekolah.php');
$info = sekolah_info();
$errors = [];

$ikonList = [
    'instagram' => 'Instagram',
    'youtube'   => 'YouTube',
    'facebook'  => 'Facebook',
    'tiktok'    => 'TikTok',
    'whatsapp'  => 'WhatsApp',
    'twitter'   => 'Twitter / X',
    'linkedin'  => 'LinkedIn',
    'telegram'  => 'Telegram',
    'website'   => 'Website / Lainnya',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }

    $nama      = trim((string)($_POST['nama'] ?? ''));
    $alamat    = trim((string)($_POST['alamat'] ?? ''));
    $provinsi  = trim((string)($_POST['provinsi'] ?? ''));
    $kotaKab   = trim((string)($_POST['kota_kab'] ?? ''));
    $kecamatan = trim((string)($_POST['kecamatan'] ?? ''));
    $kelurahan = trim((string)($_POST['kelurahan'] ?? ''));
    $telepon   = trim((string)($_POST['telepon'] ?? ''));
    $email     = trim((string)($_POST['email'] ?? ''));
    $latitude  = trim((string)($_POST['latitude'] ?? ''));
    $longitude = trim((string)($_POST['longitude'] ?? ''));
    $mapsUrl   = trim((string)($_POST['maps_url'] ?? ''));
    $mapsEmbed = trim((string)($_POST['maps_embed'] ?? ''));
    $logo = trim((string)($_POST['logo_lama'] ?? ($info['logo'] ?? '')));
    $favicon = trim((string)($_POST['favicon_lama'] ?? ($info['favicon'] ?? '')));

    if (mb_strlen($nama) < 3) $errors[] = 'Nama sekolah minimal 3 karakter.';
    if ($alamat === '') $errors[] = 'Alamat sekolah wajib diisi.';
    if ($provinsi === '') $errors[] = 'Provinsi sekolah wajib diisi.';
    if ($kotaKab === '') $errors[] = 'Kota/Kabupaten sekolah wajib diisi.';
    if ($kecamatan === '') $errors[] = 'Kecamatan sekolah wajib diisi.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email sekolah tidak valid.';
    if ($latitude !== '' && !is_numeric($latitude)) $errors[] = 'Koordinat lintang (latitude) harus berupa angka, mis. -7.9666.';
    if ($longitude !== '' && !is_numeric($longitude)) $errors[] = 'Koordinat bujur (longitude) harus berupa angka, mis. 112.6326.';
    if ($mapsUrl !== '' && !preg_match('#^https?://#i', $mapsUrl)) $errors[] = 'URL Google Maps harus diawali http:// atau https://.';
    if ($mapsEmbed !== '' && !preg_match('#^https?://#i', $mapsEmbed)) $errors[] = 'URL embed peta harus diawali http:// atau https://.';
    $logoUpload = admin_upload_brand_asset($_FILES['logo_baru'] ?? null, 'logo-sekolah');
    $faviconUpload = admin_upload_brand_asset($_FILES['favicon_baru'] ?? null, 'favicon-sekolah');
    if (isset($logoUpload['error'])) $errors[] = $logoUpload['error']; elseif (isset($logoUpload['path'])) $logo = $logoUpload['path'];
    if (isset($faviconUpload['error'])) $errors[] = $faviconUpload['error']; elseif (isset($faviconUpload['path'])) $favicon = $faviconUpload['path'];

    $sosmed = [];
    $namaSosmed = (array)($_POST['sosmed_nama'] ?? []);
    $urlSosmed  = (array)($_POST['sosmed_url'] ?? []);
    $ikonSosmed = (array)($_POST['sosmed_ikon'] ?? []);
    foreach ($namaSosmed as $i => $sn) {
        $sn = trim((string)$sn);
        $su = trim((string)($urlSosmed[$i] ?? ''));
        $si = trim((string)($ikonSosmed[$i] ?? 'website'));
        if ($sn === '' && $su === '') continue;
        if ($sn === '') $errors[] = 'Nama media sosial baris ' . ($i + 1) . ' wajib diisi.';
        if ($su === '') {
            $errors[] = 'URL media sosial ' . ($sn !== '' ? $sn : ('baris ' . ($i + 1))) . ' wajib diisi.';
        } elseif (!preg_match('#^(https?://|mailto:)#i', $su)) {
            $errors[] = 'URL media sosial ' . ($sn !== '' ? $sn : ('baris ' . ($i + 1))) . ' harus diawali http://, https://, atau mailto:.';
        }
        if (!isset($ikonList[$si])) $si = 'website';
        $sosmed[] = ['nama' => $sn ?: $su, 'url' => $su, 'ikon' => $si];
    }

    $info = [
        'nama' => $nama, 'alamat' => $alamat, 'provinsi' => $provinsi, 'kota_kab' => $kotaKab, 'kecamatan' => $kecamatan, 'kelurahan' => $kelurahan, 'telepon' => $telepon, 'email' => $email,
        'latitude' => $latitude, 'longitude' => $longitude,
        'maps_url' => $mapsUrl, 'maps_embed' => $mapsEmbed, 'logo' => $logo, 'favicon' => $favicon, 'sosmed' => $sosmed,
    ];

    if (!$errors) {
        try {
            sekolah_simpan($info);
            admin_flash_set('sukses', 'Data sekolah berhasil disimpan.');
            header('Location: ' . $baseUrl);
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Gagal menyimpan data sekolah: ' . $e->getMessage();
        }
    }
}

$sosmedTampil = $info['sosmed'] ?? [];
if (!is_array($sosmedTampil)) $sosmedTampil = [];
$previewEmbed = sekolah_maps_embed($info);

admin_header('Data Sekolah', 'sekolah');
?>

<?php if ($errors): ?>
    <ul class="admin-alert admin-alert-gagal admin-alert-list">
        <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<div class="admin-card">
    <h2>Identitas Sekolah</h2>
    <p class="admin-hint">Data ini dipakai otomatis di header, footer, halaman kontak, PPDB, dan peta lokasi website.</p>

    <form method="post" enctype="multipart/form-data" action="<?= e($baseUrl) ?>" class="admin-form">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">

        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nama">Nama Sekolah <span class="wajib">*</span></label>
                <input type="text" id="nama" name="nama" required maxlength="150" value="<?= e($info['nama'] ?? '') ?>">
            </div>
            <div class="admin-field">
                <label for="telepon">Nomor Telepon</label>
                <input type="text" id="telepon" name="telepon" maxlength="50" value="<?= e($info['telepon'] ?? '') ?>" placeholder="(0341) 551-234">
            </div>
        </div>

        <div class="admin-field">
            <label for="alamat">Alamat Lengkap <span class="wajib">*</span></label>
            <textarea id="alamat" name="alamat" rows="3" required><?= e($info['alamat'] ?? '') ?></textarea>
        </div>

        <div class="admin-form-grid admin-form-grid-4">
            <div class="admin-field"><label for="provinsi">Provinsi <span class="wajib">*</span></label><input type="text" id="provinsi" name="provinsi" list="provinsiOptions" required value="<?= e($info['provinsi'] ?? '') ?>" placeholder="Cari dan pilih provinsi"><datalist id="provinsiOptions"><?php foreach (daftar_provinsi() as $p): ?><option value="<?= e($p) ?>"></option><?php endforeach; ?></datalist></div>
            <div class="admin-field"><label for="kota_kab">Kota/Kabupaten <span class="wajib">*</span></label><input type="text" id="kota_kab" name="kota_kab" list="kota_kabOptions" required value="<?= e($info['kota_kab'] ?? '') ?>" placeholder="Cari kota/kabupaten"></div>
            <div class="admin-field"><label for="kecamatan">Kecamatan <span class="wajib">*</span></label><input type="text" id="kecamatan" name="kecamatan" list="kecamatanOptions" required value="<?= e($info['kecamatan'] ?? '') ?>" placeholder="Cari kecamatan"></div>
            <div class="admin-field"><label for="kelurahan">Kelurahan/Desa</label><input type="text" id="kelurahan" name="kelurahan" list="kelurahanOptions" value="<?= e($info['kelurahan'] ?? '') ?>" placeholder="Cari kelurahan/desa"></div>
        </div>
        <p class="admin-hint">Ketik beberapa huruf untuk mencari pilihan wilayah. Kota/kabupaten, kecamatan, dan kelurahan akan mengikuti provinsi serta wilayah sebelumnya.</p>

        <div class="admin-field">
            <label for="email">Email Sekolah</label>
            <input type="email" id="email" name="email" maxlength="120" value="<?= e($info['email'] ?? '') ?>" placeholder="info@sekolah.sch.id">
        </div>

        <h3 class="admin-form-subjudul">Logo &amp; Favicon</h3>
        <p class="admin-hint">Format JPG, PNG, WebP, GIF, atau ICO. Ukuran maksimal 1,5 MB per file.</p>
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="logo_baru">Logo Sekolah</label>
                <input type="file" id="logo_baru" name="logo_baru" accept="image/jpeg,image/png,image/webp,image/gif,image/x-icon">
                <input type="hidden" name="logo_lama" value="<?= e($info['logo'] ?? '') ?>">
                <?php if (!empty($info['logo'])): ?><img src="<?= e(img_url($info['logo'])) ?>" alt="Logo saat ini" class="admin-thumb"><small>Logo saat ini</small><?php endif; ?>
            </div>
            <div class="admin-field">
                <label for="favicon_baru">Favicon</label>
                <input type="file" id="favicon_baru" name="favicon_baru" accept="image/jpeg,image/png,image/webp,image/gif,image/x-icon">
                <input type="hidden" name="favicon_lama" value="<?= e($info['favicon'] ?? '') ?>">
                <?php if (!empty($info['favicon'])): ?><img src="<?= e(img_url($info['favicon'])) ?>" alt="Favicon saat ini" class="admin-thumb-mini"><small>Favicon saat ini</small><?php endif; ?>
            </div>
        </div>

        <h3 class="admin-form-subjudul">Koordinat &amp; Peta</h3>
        <p class="admin-hint">Isi koordinat agar peta otomatis menunjuk lokasi sekolah. Bisa juga mengisi URL Google Maps / URL embed langsung.</p>
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" maxlength="30" value="<?= e($info['latitude'] ?? '') ?>" placeholder="-7.9666">
            </div>
            <div class="admin-field">
                <label for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" maxlength="30" value="<?= e($info['longitude'] ?? '') ?>" placeholder="112.6326">
            </div>
        </div>

        <div class="admin-field">
            <label for="maps_url">URL Google Maps (opsional)</label>
            <input type="text" id="maps_url" name="maps_url" maxlength="500" value="<?= e($info['maps_url'] ?? '') ?>" placeholder="https://maps.google.com/?q=...">
            <small>Kosongkan untuk dibuat otomatis dari koordinat/alamat.</small>
        </div>
        <div class="admin-field">
            <label for="maps_embed">URL Embed Peta (opsional)</label>
            <input type="text" id="maps_embed" name="maps_embed" maxlength="500" value="<?= e($info['maps_embed'] ?? '') ?>" placeholder="https://www.google.com/maps?q=...&output=embed">
        </div>

        <h3 class="admin-form-subjudul">Media Sosial</h3>
        <p class="admin-hint">Tambahkan media sosial apa saja. Klik tombol tambah untuk menambah baris baru.</p>
        <div id="sosmedList">
            <?php if (!$sosmedTampil): ?>
                <?php $sosmedTampil = [['nama' => '', 'url' => '', 'ikon' => 'website']]; ?>
            <?php endif; ?>
            <?php foreach ($sosmedTampil as $sm): ?>
                <div class="admin-form-grid sosmed-row" style="align-items:end;margin-bottom:10px">
                    <div class="admin-field">
                        <label>Nama</label>
                        <input type="text" name="sosmed_nama[]" maxlength="60" value="<?= e($sm['nama'] ?? '') ?>" placeholder="Instagram">
                    </div>
                    <div class="admin-field">
                        <label>URL</label>
                        <input type="text" name="sosmed_url[]" maxlength="500" value="<?= e($sm['url'] ?? '') ?>" placeholder="https://instagram.com/namasekolah">
                    </div>
                    <div class="admin-field">
                        <label>Ikon</label>
                        <select name="sosmed_ikon[]">
                            <?php foreach ($ikonList as $ik => $il): ?>
                                <option value="<?= e($ik) ?>" <?= ($sm['ikon'] ?? 'website') === $ik ? 'selected' : '' ?>><?= e($il) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="admin-field">
                        <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus" onclick="this.closest('.sosmed-row').remove()">Hapus</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p><button type="button" class="admin-btn-secondary" id="tambahSosmed">+ Tambah Media Sosial</button></p>

        <div class="admin-form-aksi">
            <button type="submit" class="admin-btn-primary">Simpan Data Sekolah</button>
        </div>
    </form>
</div>

<?php if ($previewEmbed !== ''): ?>
<div class="admin-card">
    <h2>Pratinjau Lokasi</h2>
    <div class="footer-map-frame">
        <iframe src="<?= e($previewEmbed) ?>" width="100%" height="320" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Pratinjau lokasi sekolah"></iframe>
    </div>
    <?php $previewUrl = sekolah_maps_url($info); ?>
    <?php if ($previewUrl !== ''): ?><p><a href="<?= e($previewUrl) ?>" target="_blank" rel="noopener" class="admin-link">Buka di Google Maps &rarr;</a></p><?php endif; ?>
</div>
<?php endif; ?>

<script>
(function () {
    var tombol = document.getElementById('tambahSosmed');
    var list = document.getElementById('sosmedList');
    if (!tombol || !list) return;
    tombol.addEventListener('click', function () {
        var baris = list.querySelector('.sosmed-row');
        if (!baris) return;
        var baru = baris.cloneNode(true);
        baru.querySelectorAll('input').forEach(function (i) { i.value = ''; });
        baru.querySelectorAll('select').forEach(function (s) { s.value = 'website'; });
        list.appendChild(baru);
    });
})();
</script>
<script src="<?= asset('js/wilayah.js') ?>"></script>
<script>initWilayah(<?= json_encode(daftar_wilayah(), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>);</script>

<?php admin_footer(); ?>
