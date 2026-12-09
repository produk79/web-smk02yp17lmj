<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/users.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$pageTitle = 'Formulir PPDB';
$activeNav = 'ppdb.php';

$jurusanList = get_jurusan();
$provinsiList = daftar_provinsi();
$jalurPpdb = konten_jenis_ppdb();
if (!$jalurPpdb) {
    $jalurPpdb = [
        ['nama' => 'Reguler', 'ikon' => '📋'],
        ['nama' => 'Prestasi', 'ikon' => '🏆'],
        ['nama' => 'Afirmasi', 'ikon' => '🤝'],
    ];
}
$namaJalur = array_values(array_filter(array_map(fn($j) => (string)($j['nama'] ?? ''), $jalurPpdb)));

$errors = [];
$notif = null;
$sukses = null;
$old = [];

// Token CSRF
if (empty($_SESSION['csrf_ppdb'])) {
    $_SESSION['csrf_ppdb'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_ppdb'];

function ambil($key, $default = '') {
    return trim((string)($_POST[$key] ?? $default));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    // --- Keamanan dasar ---
    if (($_POST['website'] ?? '') !== '') {
        $errors[] = 'Pendaftaran ditolak (spam terdeteksi).';
    }
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        $errors[] = 'Sesi form kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
    }

    // --- Data Calon Siswa ---
    $nama = ambil('nama_lengkap');
    $nisn = ambil('nisn');
    $jk   = ambil('jenis_kelamin');
    $tempatLahir = ambil('tempat_lahir');
    $tanggalLahir = ambil('tanggal_lahir');
    $asalSekolah = ambil('asal_sekolah');
    $noHp = ambil('no_hp');
    $email = ambil('email');
    $username = strtolower(ambil('username'));
    $password = ambil('password');

    if (mb_strlen($nama) < 3) $errors[] = 'Nama lengkap wajib diisi (minimal 3 huruf).';
    if (!preg_match('/^\d{10}$/', $nisn)) $errors[] = 'NISN harus 10 digit angka.';
    if (!in_array($jk, ['L', 'P'], true)) $errors[] = 'Pilih jenis kelamin.';
    if ($tempatLahir === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($tanggalLahir === '' || strtotime($tanggalLahir) === false) {
        $errors[] = 'Tanggal lahir wajib diisi dengan format yang benar.';
    } elseif (strtotime($tanggalLahir) > time()) {
        $errors[] = 'Tanggal lahir tidak boleh di masa depan.';
    }
    if ($asalSekolah === '') $errors[] = 'Asal sekolah wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $noHp))) $errors[] = 'No. HP siswa harus 10—14 digit angka.';
    if ($email === '') {
        $errors[] = 'Email wajib diisi — dipakai untuk login ke portal calon siswa.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    } elseif (users_cari_email($email)) {
        $errors[] = 'Email sudah terdaftar. Silakan login dengan email tersebut.';
    }
    if ($username === '') {
        $errors[] = 'Buat username untuk login ke portal (4—20 karakter).';
    } elseif (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
        $errors[] = 'Username hanya boleh huruf kecil, angka, dan garis bawah (4—20 karakter).';
    } elseif (users_cari_username($username)) {
        $errors[] = 'Username sudah dipakai. Silakan pilih username lain.';
    }
    if ($password === '' || strlen($password) < 6) {
        $errors[] = 'Buat password untuk akun Anda (minimal 6 karakter).';
    }

    // --- Alamat Lengkap ---
    $provinsi = ambil('provinsi');
    $kabKota = ambil('kab_kota');
    $kecamatan = ambil('kecamatan');
    $kelurahan = ambil('kelurahan');
    $rtRw = ambil('rt_rw');
    $kodePos = ambil('kode_pos');
    $alamatLengkap = ambil('alamat_lengkap');

    if (!in_array($provinsi, $provinsiList, true)) $errors[] = 'Pilih provinsi tempat tinggal.';
    if ($kabKota === '') $errors[] = 'Kabupaten/Kota wajib diisi.';
    if ($kecamatan === '') $errors[] = 'Kecamatan wajib diisi.';
    if ($kelurahan === '') $errors[] = 'Kelurahan/Desa wajib diisi.';
    if ($rtRw === '') $errors[] = 'RT/RW wajib diisi (contoh: 003/005).';
    if (!preg_match('/^\d{5}$/', $kodePos)) $errors[] = 'Kode pos harus 5 digit angka.';
    if (mb_strlen($alamatLengkap) < 10) $errors[] = 'Alamat lengkap wajib diisi (minimal 10 karakter).';

    // --- Orang Tua ---
    $namaAyah = ambil('nama_ayah');
    $pekerjaanAyah = ambil('pekerjaan_ayah');
    $hpAyah = ambil('hp_ayah');
    $namaIbu = ambil('nama_ibu');
    $pekerjaanIbu = ambil('pekerjaan_ibu');
    $hpIbu = ambil('hp_ibu');

    if (mb_strlen($namaAyah) < 3) $errors[] = 'Nama ayah/wali wajib diisi.';
    if ($pekerjaanAyah === '') $errors[] = 'Pekerjaan ayah wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $hpAyah))) $errors[] = 'No. HP ayah harus 10—14 digit angka.';
    if (mb_strlen($namaIbu) < 3) $errors[] = 'Nama ibu/wali wajib diisi.';
    if ($pekerjaanIbu === '') $errors[] = 'Pekerjaan ibu wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $hpIbu))) $errors[] = 'No. HP ibu harus 10—14 digit angka.';

    // --- Minat & Bakat, Jurusan ---
    $hobi = ambil('hobi');
    $minatBakat = ambil('minat_bakat');
    $jalur = ambil('jalur');
    $jurusan1 = ambil('jurusan_1');
    $jurusan2 = ambil('jurusan_2');

    $slugJurusan = array_column($jurusanList, 'slug');
    if ($hobi === '') $errors[] = 'Hobi wajib diisi.';
    if (mb_strlen($minatBakat) < 3) $errors[] = 'Minat & bakat wajib diisi.';
    if (!in_array($jalur, $namaJalur, true)) $errors[] = 'Pilih jalur pendaftaran.';
    if (!in_array($jurusan1, $slugJurusan, true)) $errors[] = 'Pilih kompetensi keahlian pilihan pertama.';
    if ($jurusan2 !== '' && !in_array($jurusan2, $slugJurusan, true)) $errors[] = 'Pilihan jurusan kedua tidak valid.';
    if ($jurusan2 === $jurusan1) $errors[] = 'Pilihan jurusan pertama dan kedua tidak boleh sama.';
    if (empty($_POST['pernyataan'])) $errors[] = 'Anda harus menyetujui pernyataan kebenaran data.';

    // --- Berkas ---
    $fotoHasil = ['kosong' => true];
    $kkHasil = ['kosong' => true];
    if (!$errors) {
        $noBaru = nomor_pendaftaran_baru();
        $fotoHasil = proses_upload_file($_FILES['foto'] ?? null, true, 'Pas foto', $noBaru);
        $kkHasil = proses_upload_file($_FILES['kk'] ?? null, false, 'Kartu Keluarga', $noBaru);
        if (isset($fotoHasil['error'])) $errors[] = $fotoHasil['error'];
        if (isset($kkHasil['error'])) $errors[] = $kkHasil['error'];
    }

    // --- Simpan ---
    if (!$errors) {
        try {
            $data = [
                'no_pendaftaran' => $noBaru,
                'nama_lengkap' => $nama, 'nisn' => $nisn, 'jenis_kelamin' => $jk,
                'tempat_lahir' => $tempatLahir, 'tanggal_lahir' => $tanggalLahir,
                'asal_sekolah' => $asalSekolah, 'provinsi' => $provinsi, 'kab_kota' => $kabKota,
                'kecamatan' => $kecamatan, 'kelurahan' => $kelurahan, 'rt_rw' => $rtRw,
                'kode_pos' => $kodePos, 'alamat_lengkap' => $alamatLengkap,
                'no_hp' => $noHp, 'email' => $email, 'username' => $username, 'jalur' => $jalur,
                'jurusan_1' => $jurusan1, 'jurusan_2' => $jurusan2,
                'nama_ayah' => $namaAyah, 'pekerjaan_ayah' => $pekerjaanAyah, 'hp_ayah' => $hpAyah,
                'nama_ibu' => $namaIbu, 'pekerjaan_ibu' => $pekerjaanIbu, 'hp_ibu' => $hpIbu,
                'hobi' => $hobi, 'minat_bakat' => $minatBakat,
                'foto' => $fotoHasil['path'] ?? '', 'kk' => $kkHasil['path'] ?? '',
            ];
            $hasil = simpan_pendaftar($data);
            users_tambah($email, $password, $nama, 'calon', $username);
            $sukses = [
                'no' => $noBaru,
                'nama' => $nama,
                'jurusan' => $jurusan1,
            ];
        } catch (Exception $ex) {
            $errors[] = 'Data gagal disimpan: ' . $ex->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero page-hero-mini" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Formulir Pendaftaran PPDB</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span>
            <a href="<?= url_pages('ppdb.php') ?>">PPDB</a> <span>/</span>
            <span>Formulir</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container form-ppdb-wrap">

        <?php if ($sukses): ?>
            <div class="daftar-sukses">
                <span class="daftar-sukses-ikon">
                    <svg viewBox="0 0 24 24" width="52" height="52" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.2 14.5-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4-7 7Z"/></svg>
                </span>
                <h2>Pendaftaran Berhasil!</h2>
                <p>Terima kasih, <strong><?= e($sukses['nama']) ?></strong>. Data pendaftaran Anda telah kami terima dan sedang diverifikasi oleh panitia.</p>
                <div class="daftar-nomor">
                    <span>Nomor Pendaftaran Anda</span>
                    <strong><?= e($sukses['no']) ?></strong>
                </div>
                <div class="daftar-barcode">
                    <svg id="barcodePpdb"></svg>
                </div>
                <div class="daftar-qrcode" id="qrcodePpdb" aria-label="QR code nomor pendaftaran"></div>
                <p class="daftar-catatan">
                    <strong>Simpan nomor pendaftaran di atas.</strong><br>
                    Akun calon siswa telah dibuat — login dengan username <strong><?= e($old['username'] ?? '') ?></strong> atau email <strong><?= e($old['email'] ?? '') ?></strong>.
                    Gunakan akun tersebut untuk login ke portal calon siswa dan melengkapi data lainnya.
                    Pengumuman hasil seleksi dapat dilihat di halaman <a href="<?= url_pages('pengumuman.php') ?>">Pengumuman</a>.
                </p>
                <div class="daftar-sukses-aksi">
                    <a href="<?= url_pages('cek-status.php') ?>" class="btn btn-primary">Cek Status Pendaftaran</a>
                    <a href="<?= url_pages('login.php') ?>" class="btn btn-accent">Login Portal Calon Siswa</a>
                    <button onclick="window.print()" class="btn btn-outline">Cetak Bukti</button>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
                <script>
                try {
                    var barcodeValue = <?= json_encode($sukses['no']) ?>;
                    if (typeof JsBarcode === 'function') {
                        JsBarcode('#barcodePpdb', barcodeValue, { format: 'CODE128', width: 2, height: 64, displayValue: false, margin: 0 });
                    } else {
                        var svg = document.getElementById('barcodePpdb'); svg.setAttribute('viewBox', '0 0 360 70');
                        var x = 4; for (var i = 0; i < barcodeValue.length * 8; i++) { var code = barcodeValue.charCodeAt(i % barcodeValue.length); var w = ((code + i) % 3) + 1; var bar = document.createElementNS('http://www.w3.org/2000/svg', 'rect'); bar.setAttribute('x', x); bar.setAttribute('y', 4); bar.setAttribute('width', w); bar.setAttribute('height', 62); bar.setAttribute('fill', '#0a2e5c'); svg.appendChild(bar); x += w + (((code + i) % 2) + 1); if (x > 356) break; }
                    }
                } catch (e) { /* barcode gagal dimuat — nomor tetap tercetak di atas */ }
                try { new QRCode(document.getElementById('qrcodePpdb'), { text: <?= json_encode($sukses['no']) ?>, width: 132, height: 132, correctLevel: QRCode.CorrectLevel.M }); } catch (e) {}
                </script>
            </div>
        <?php else: ?>

            <?php if ($errors): ?>
                <div class="alert alert-err">
                    <strong>Mohon perbaiki hal berikut:</strong>
                    <ul class="alert-list">
                        <?php foreach (array_unique($errors) as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="form-ppdb-intro">
                <span class="section-eyebrow">PPDB TA <?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) ?>/<?= e((int)explode('/', SITE_TAHUN_AJARAN)[0] + 2) ?></span>
                <h2 class="section-title">Formulir Pendaftaran <span class="text-accent">Peserta Didik Baru</span></h2>
                <p>Isi data dengan lengkap dan benar. Kolom bertanda <span class="wajib">*</span> wajib diisi. Data lain dapat dilengkapi kemudian melalui akun siswa setelah dinyatakan diterima.</p>
            </div>

            <form method="post" action="<?= url_pages('daftar-ppdb.php') ?>" enctype="multipart/form-data" class="form-ppdb" id="formPpdb" novalidate>
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="text" name="website" value="" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                <!-- ===== 1. DATA CALON SISWA ===== -->
                <fieldset class="form-section">
                    <legend><span class="form-sec-no">1</span> Data Calon Siswa</legend>
                    <div class="form-grid">
                        <div class="form-group form-span-2">
                            <label for="nama_lengkap">Nama Lengkap (sesuai akta/ijazah) <span class="wajib">*</span></label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" required maxlength="100" value="<?= e($old['nama_lengkap'] ?? '') ?>" placeholder="Contoh: Andi Pratama Saputra">
                        </div>
                        <div class="form-group">
                            <label for="nisn">NISN (10 digit) <span class="wajib">*</span></label>
                            <input type="text" id="nisn" name="nisn" required inputmode="numeric" pattern="\d{10}" maxlength="10" value="<?= e($old['nisn'] ?? '') ?>" placeholder="Contoh: 0061234567">
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin <span class="wajib">*</span></label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">— Pilih —</option>
                                <option value="L" <?= ($old['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="P" <?= ($old['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tempat_lahir">Tempat Lahir <span class="wajib">*</span></label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" required maxlength="60" value="<?= e($old['tempat_lahir'] ?? '') ?>" placeholder="Contoh: Malang">
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir <span class="wajib">*</span></label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required max="<?= e(date('Y-m-d')) ?>" value="<?= e($old['tanggal_lahir'] ?? '') ?>">
                        </div>
                        <div class="form-group form-span-2">
                            <label for="asal_sekolah">Asal Sekolah (SMP/MTs) <span class="wajib">*</span></label>
                            <input type="text" id="asal_sekolah" name="asal_sekolah" required maxlength="100" value="<?= e($old['asal_sekolah'] ?? '') ?>" placeholder="Contoh: SMP Negeri 1 Malang">
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No. HP/WhatsApp Siswa <span class="wajib">*</span></label>
                            <input type="tel" id="no_hp" name="no_hp" required maxlength="15" value="<?= e($old['no_hp'] ?? '') ?>" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Aktif <span class="wajib">*</span></label>
                            <input type="email" id="email" name="email" required maxlength="100" value="<?= e($old['email'] ?? '') ?>" placeholder="contoh@email.com">
                            <small class="form-hint">Dipakai untuk login ke portal calon siswa.</small>
                        </div>
                        <div class="form-group">
                            <label for="password">Password Akun <span class="wajib">*</span></label>
                            <input type="password" id="password" name="password" required minlength="6" maxlength="100" value="<?= e($old['password'] ?? '') ?>" placeholder="Minimal 6 karakter">
                            <small class="form-hint">Untuk login ke portal calon siswa &amp; melengkapi data nanti.</small>
                        </div>
                        <div class="form-group">
                            <label for="username">Username Login <span class="wajib">*</span></label>
                            <input type="text" id="username" name="username" required minlength="4" maxlength="20" pattern="[a-z0-9_]{4,20}" value="<?= e($old['username'] ?? '') ?>" placeholder="contoh: andi_2010" autocomplete="off">
                            <small class="form-hint">Huruf kecil, angka, garis bawah (4—20 karakter). Bisa dipakai login sebagai pengganti email.</small>
                        </div>
                    </div>
                </fieldset>

                <!-- ===== 2. ALAMAT LENGKAP ===== -->
                <fieldset class="form-section">
                    <legend><span class="form-sec-no">2</span> Alamat Lengkap</legend>
                    <p class="form-hint">Wilayah dapat dicari dengan mengetik beberapa huruf. Pilihan kota, kecamatan, dan kelurahan mengikuti wilayah sebelumnya.</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="provinsi">Provinsi <span class="wajib">*</span></label>
                            <input type="text" id="provinsi" name="provinsi" list="provinsiOptions" required maxlength="60" value="<?= e($old['provinsi'] ?? '') ?>" placeholder="Ketik untuk mencari provinsi">
                            <datalist id="provinsiOptions"><?php foreach ($provinsiList as $prov): ?><option value="<?= e($prov) ?>"></option><?php endforeach; ?></datalist>
                        </div>
                        <div class="form-group">
                            <label for="kab_kota">Kabupaten/Kota <span class="wajib">*</span></label>
                            <input type="text" id="kab_kota" name="kab_kota" list="kab_kotaOptions" required maxlength="60" value="<?= e($old['kab_kota'] ?? '') ?>" placeholder="Cari kabupaten/kota">
                        </div>
                        <div class="form-group">
                            <label for="kecamatan">Kecamatan <span class="wajib">*</span></label>
                            <input type="text" id="kecamatan" name="kecamatan" list="kecamatanOptions" required maxlength="60" value="<?= e($old['kecamatan'] ?? '') ?>" placeholder="Cari kecamatan">
                        </div>
                        <div class="form-group">
                            <label for="kelurahan">Kelurahan/Desa <span class="wajib">*</span></label>
                            <input type="text" id="kelurahan" name="kelurahan" list="kelurahanOptions" required maxlength="60" value="<?= e($old['kelurahan'] ?? '') ?>" placeholder="Cari kelurahan/desa">
                        </div>
                        <div class="form-group">
                            <label for="rt_rw">RT / RW <span class="wajib">*</span></label>
                            <input type="text" id="rt_rw" name="rt_rw" required maxlength="10" value="<?= e($old['rt_rw'] ?? '') ?>" placeholder="Contoh: 003/005">
                        </div>
                        <div class="form-group">
                            <label for="kode_pos">Kode Pos <span class="wajib">*</span></label>
                            <input type="text" id="kode_pos" name="kode_pos" required inputmode="numeric" pattern="\d{5}" maxlength="5" value="<?= e($old['kode_pos'] ?? '') ?>" placeholder="Contoh: 65145">
                        </div>
                        <div class="form-group form-span-2">
                            <label for="alamat_lengkap">Alamat Lengkap (nama jalan, nomor rumah, patokan) <span class="wajib">*</span></label>
                            <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" required placeholder="Contoh: Jl. Candi Panggung No. 12, dekat Masjid Al-Ikhlas"><?= e($old['alamat_lengkap'] ?? '') ?></textarea>
                        </div>
                    </div>
                </fieldset>

                <!-- ===== 3. DATA ORANG TUA ===== -->
                <fieldset class="form-section">
                    <legend><span class="form-sec-no">3</span> Data Orang Tua / Wali</legend>
                    <div class="ortu-grid">
                        <div class="ortu-card ortu-ayah">
                            <h3>Data Ayah / Wali</h3>
                            <div class="form-group">
                                <label for="nama_ayah">Nama Ayah <span class="wajib">*</span></label>
                                <input type="text" id="nama_ayah" name="nama_ayah" required maxlength="100" value="<?= e($old['nama_ayah'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ayah">Pekerjaan Ayah <span class="wajib">*</span></label>
                                <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" required maxlength="60" value="<?= e($old['pekerjaan_ayah'] ?? '') ?>" placeholder="Contoh: Wiraswasta">
                            </div>
                            <div class="form-group">
                                <label for="hp_ayah">No. HP Ayah <span class="wajib">*</span></label>
                                <input type="tel" id="hp_ayah" name="hp_ayah" required maxlength="15" value="<?= e($old['hp_ayah'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="ortu-card ortu-ibu">
                            <h3>Data Ibu / Wali</h3>
                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu <span class="wajib">*</span></label>
                                <input type="text" id="nama_ibu" name="nama_ibu" required maxlength="100" value="<?= e($old['nama_ibu'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ibu">Pekerjaan Ibu <span class="wajib">*</span></label>
                                <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" required maxlength="60" value="<?= e($old['pekerjaan_ibu'] ?? '') ?>" placeholder="Contoh: Ibu Rumah Tangga">
                            </div>
                            <div class="form-group">
                                <label for="hp_ibu">No. HP Ibu <span class="wajib">*</span></label>
                                <input type="tel" id="hp_ibu" name="hp_ibu" required maxlength="15" value="<?= e($old['hp_ibu'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- ===== 4. MINAT & BAKAT ===== -->
                <fieldset class="form-section">
                    <legend><span class="form-sec-no">4</span> Minat &amp; Bakat</legend>
                    <div class="form-grid">
                        <div class="form-group form-span-2">
                            <label for="hobi">Hobi <span class="wajib">*</span></label>
                            <input type="text" id="hobi" name="hobi" required maxlength="150" value="<?= e($old['hobi'] ?? '') ?>" placeholder="Contoh: Bermain futsal, desain grafis, bermain musik">
                        </div>
                        <div class="form-group form-span-2">
                            <label for="minat_bakat">Minat &amp; Bakat / Prestasi yang Pernah Diraih <span class="wajib">*</span></label>
                            <textarea id="minat_bakat" name="minat_bakat" rows="3" required placeholder="Contoh: Juara 2 lomba desain poster tingkat kota, aktif di ekstrakurikuler robotik"><?= e($old['minat_bakat'] ?? '') ?></textarea>
                        </div>
                    </div>
                </fieldset>

                <!-- ===== 5. PILIHAN JURUSAN ===== -->
                <fieldset class="form-section">
                    <legend><span class="form-sec-no">5</span> Jalur &amp; Pilihan Kompetensi Keahlian</legend>
                    <div class="form-grid">
                        <div class="form-group form-span-2">
                            <label for="jalur">Jalur Pendaftaran <span class="wajib">*</span></label>
                            <select id="jalur" name="jalur" required>
                                <option value="">— Pilih Jalur —</option>
                                <?php foreach ($jalurPpdb as $jp): ?>
                                    <?php $namaJp = (string)($jp['nama'] ?? ''); if ($namaJp === '') continue; ?>
                                    <option value="<?= e($namaJp) ?>" <?= ($old['jalur'] ?? '') === $namaJp ? 'selected' : '' ?>>
                                        <?= e(($jp['ikon'] ?? '') . ' ' . $namaJp . (!empty($jp['deskripsi']) ? ' — ' . cuplikan($jp['deskripsi'], 70) : '')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jurusan_1">Kompetensi Keahlian Pilihan 1 <span class="wajib">*</span></label>
                            <select id="jurusan_1" name="jurusan_1" required>
                                <option value="">— Pilih Jurusan —</option>
                                <?php foreach ($jurusanList as $j): ?>
                                    <option value="<?= e($j['slug']) ?>" <?= ($old['jurusan_1'] ?? '') === $j['slug'] ? 'selected' : '' ?>><?= e($j['short_name'] . ' — ' . $j['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jurusan_2">Kompetensi Keahlian Pilihan 2</label>
                            <select id="jurusan_2" name="jurusan_2" disabled aria-describedby="jurusan2Help">
                                <option value="">— Pilih Jurusan (opsional) —</option>
                                <?php foreach ($jurusanList as $j): ?>
                                    <option value="<?= e($j['slug']) ?>" <?= ($old['jurusan_2'] ?? '') === $j['slug'] ? 'selected' : '' ?>><?= e($j['short_name'] . ' — ' . $j['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-hint" id="jurusan2Help">Pilih pilihan 1 terlebih dahulu. Pilihan 2 tidak boleh sama dengan pilihan 1.</small>
                            <div class="form-inline-error" id="jurusanError" role="alert" aria-live="polite"></div>
                        </div>
                    </div>
                </fieldset>

                <!-- ===== 6. UNGGAH BERKAS ===== -->
                <fieldset class="form-section">
                    <legend><span class="form-sec-no">6</span> Unggah Berkas</legend>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="foto">Pas Foto Close-up (bebas background rapi) <span class="wajib">*</span></label>
                            <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp" required>
                            <small class="form-hint">Format JPG/PNG/WebP, maksimal 2 MB. Foto tampak wajah jelas, menghadap kamera.</small>
                        </div>
                        <div class="form-group">
                            <label for="kk">Scan/Foto Kartu Keluarga <span class="opsional">(tidak wajib)</span></label>
                            <input type="file" id="kk" name="kk" accept=".jpg,.jpeg,.png,.webp">
                            <small class="form-hint">Format JPG/PNG/WebP, maksimal 2 MB. Boleh dilengkapi kemudian setelah dinyatakan diterima.</small>
                        </div>
                    </div>
                </fieldset>

                <div class="form-pernyataan">
                    <label class="checkbox-line">
                        <input type="checkbox" name="pernyataan" value="1" <?= !empty($old['pernyataan']) ? 'checked' : '' ?>>
                        <span>Saya menyatakan bahwa seluruh data yang saya isikan adalah <strong>benar</strong> dan dapat dipertanggungjawabkan. Apabila dikemudian hari ditemukan ketidaksesuaian, saya bersedia menerima konsekuensi sesuai ketentuan sekolah. <span class="wajib">*</span></span>
                    </label>
                </div>

                <button type="submit" class="btn btn-accent btn-lg form-ppdb-submit" id="submitPpdb" disabled>
                    Kirim Pendaftaran
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M2 21 23 12 2 3v7l15 2-15 2v7Z"/></svg>
                </button>
            </form>
        <?php endif; ?>
    </div>
</section>

<script src="<?= asset('js/wilayah.js') ?>"></script>
<script>initWilayah(<?= json_encode(daftar_wilayah(), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>, {city:'kab_kota'});</script>
<?php include __DIR__ . '/../includes/footer.php';
