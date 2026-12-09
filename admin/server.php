<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
admin_require_login(['administrator']);

/** Kirim satu pernyataan SQL ke pipeline Turso (dengan argumen terparameterisasi opsional). */
function server_request($url, $token, $sql, $args = []) {
    $url = turso_url_normal($url) . '/v2/pipeline';
    $stmt = ['sql' => $sql];
    if (count($args)) {
        $stmt['args'] = [];
        foreach ($args as $a) {
            if (is_int($a))       { $type = 'integer'; $value = (string)$a; }
            elseif (is_float($a)) { $type = 'float';   $value = (string)$a; }
            elseif ($a === null)  { $type = 'null';    $value = null; }
            else                  { $type = 'text';    $value = (string)$a; }
            $item = ['type' => $type];
            if ($type === 'null') $item['value'] = null;
            else $item['value'] = $value;
            $stmt['args'][] = $item;
        }
    }
    $body = json_encode(['requests' => [
        ['type' => 'execute', 'stmt' => $stmt],
        ['type' => 'close'],
    ]]);
    if (!function_exists('curl_init')) {
        throw new RuntimeException('Ekstensi curl tidak tersedia di server.');
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) throw new RuntimeException('Gagal terhubung: ' . $err);
    $json = json_decode($res, true);
    $r = $json['results'][0] ?? null;
    if (!is_array($r) || ($r['type'] ?? '') !== 'ok') {
        throw new RuntimeException('Error Turso: ' . ($r['error']['message'] ?? substr((string)$res, 0, 200)));
    }
    return $r['response']['result'] ?? null;
}

/** Ubah hasil SELECT Turso menjadi array asosiatif. */
function server_baris($result) {
    if (!$result || !isset($result['cols'])) return [];
    $cols = array_column($result['cols'], 'name');
    $rows = [];
    foreach ($result['rows'] ?? [] as $row) {
        $assoc = [];
        foreach ($row as $i => $cell) {
            $type = $cell['type'] ?? 'text';
            $v    = $cell['value'] ?? null;
            if ($type === 'integer') $v = ($v === null) ? null : (int)$v;
            elseif ($type === 'float') $v = ($v === null) ? null : (float)$v;
            elseif ($type === 'null') $v = null;
            $assoc[$cols[$i] ?? $i] = $v;
        }
        $rows[] = $assoc;
    }
    return $rows;
}

function server_init_schema($url, $token) {
    $schema = (string)@file_get_contents(dirname(__DIR__) . '/db/schema.sql');
    $statements = array_values(array_filter(array_map('trim', explode(';', $schema))));
    $ok = 0;
    $gagal = [];
    foreach ($statements as $stmt) {
        try {
            server_request($url, $token, $stmt);
            $ok++;
        } catch (Exception $e) {
            $gagal[] = substr($stmt, 0, 60) . ' — ' . $e->getMessage();
        }
    }
    return [$ok, $gagal];
}

/**
 * Impor data lokal (mode demo) ke database Turso — dijalankan sekali saat
 * database masih kosong, agar website langsung tampil penuh setelah terhubung.
 * Kembalian: [jumlahTabelTerisi, jumlahBarisTotal].
 */
function server_impor_demo($url, $token) {
    $cek = server_baris(server_request($url, $token, 'SELECT COUNT(*) AS jml FROM posts'));
    if ((int)($cek[0]['jml'] ?? 0) > 0) return null; // sudah berisi — lewati

    $total = 0;
    $tabel = 0;

    // Baca dari berkas lokal (bukan fungsi konten_*) agar data demo tetap
    // terimpor walau config.local.php sudah menunjuk database lain.
    $semua = &konten_muat();
    $lokalUsers = users_muat()['users'];

    // ---- posts (berita + pengumuman) ----
    $nPosts = 0;
    foreach (['berita' => $semua['berita'] ?? [], 'pengumuman' => $semua['pengumuman'] ?? []] as $kategori => $posts) {
        foreach ($posts as $p) {
            server_request($url, $token,
                'INSERT INTO posts (title, slug, category, excerpt, content, image, author, is_featured, published_at) VALUES (?,?,?,?,?,?,?,?,?)',
                [$p['title'], $p['slug'], $kategori, $p['excerpt'] ?? '', $p['content'] ?? '',
                 $p['image'] ?? '', $p['author'] ?? 'Humas', (int)($p['is_featured'] ?? 0), $p['published_at'] ?? date('Y-m-d H:i:s')]);
            $nPosts++;
        }
    }
    $total += $nPosts; $tabel++;

    // ---- jurusan ----
    $n = 0;
    foreach (($semua['jurusan'] ?? demo_jurusan()) as $j) {
        server_request($url, $token,
            'INSERT INTO jurusan (name, short_name, slug, icon, akreditasi, deskripsi, detail, prospek, image) VALUES (?,?,?,?,?,?,?,?,?)',
            [$j['name'], $j['short_name'], $j['slug'], $j['icon'] ?? 'code', $j['akreditasi'] ?? 'A',
             $j['deskripsi'] ?? '', $j['detail'] ?? '', $j['prospek'] ?? '', $j['image'] ?? '']);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- galeri (non-kegiatan) ----
    $n = 0;
    foreach (($semua['galeri'] ?? array_values(array_filter(demo_galeri(), fn($g) => ($g['category'] ?? '') !== 'kegiatan'))) as $g) {
        server_request($url, $token,
            'INSERT INTO galeri (title, image, category) VALUES (?,?,?)',
            [$g['title'], $g['image'] ?? '', $g['category'] ?? 'kegiatan']);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- prestasi ----
    $n = 0;
    foreach (($semua['prestasi'] ?? demo_prestasi()) as $p) {
        server_request($url, $token,
            'INSERT INTO prestasi (title, student, event, level, year) VALUES (?,?,?,?,?)',
            [$p['title'], $p['student'] ?? '', $p['event'] ?? '', $p['level'] ?? '', (int)($p['year'] ?? 0)]);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- sarana & prasarana ----
    $n = 0;
    foreach (($semua['sarana'] ?? demo_sarana()) as $s) {
        server_request($url, $token,
            'INSERT INTO sarana (nama, ikon, deskripsi, urutan) VALUES (?,?,?,?)',
            [$s['nama'], $s['ikon'] ?? '', $s['deskripsi'] ?? '', (int)($s['urutan'] ?? 0)]);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- agenda ----
    $n = 0;
    foreach (($semua['agenda'] ?? []) as $a) {
        server_request($url, $token,
            'INSERT INTO agenda (title, date, time, location, description) VALUES (?,?,?,?,?)',
            [$a['title'], $a['date'] ?? '', $a['time'] ?? '', $a['location'] ?? '', $a['description'] ?? '']);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- kegiatan ----
    $n = 0;
    foreach (($semua['kegiatan'] ?? []) as $k) {
        server_request($url, $token,
            'INSERT INTO kegiatan (judul, tanggal, lokasi, deskripsi, gambar) VALUES (?,?,?,?,?)',
            [$k['judul'], $k['tanggal'] ?? '', $k['lokasi'] ?? '', $k['deskripsi'] ?? '', $k['gambar'] ?? '']);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- partners (mitra) ----
    $n = 0;
    foreach (($semua['mitra'] ?? []) as $m) {
        server_request($url, $token,
            'INSERT INTO partners (nama, logo, website, urutan) VALUES (?,?,?,?)',
            [$m['nama'], $m['logo'] ?? '', $m['website'] ?? '', (int)($m['urutan'] ?? 0)]);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- stats ----
    $n = 0;
    foreach (demo_stats() as $s) {
        server_request($url, $token,
            'INSERT INTO stats (angka, label, suffix) VALUES (?,?,?)',
            [(int)$s['angka'], $s['label'], $s['suffix'] ?? '']);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- pengaturan (visi misi, profil, sambutan, ppdb, api eksternal) ----
    $n = 0;
    foreach (['visi_misi', 'profil', 'sambutan', 'ppdb', 'api_eksternal'] as $kunci) {
        if (!isset($semua[$kunci])) continue;
        server_request($url, $token,
            'INSERT INTO pengaturan (kunci, nilai) VALUES (?,?)',
            [$kunci, json_encode($semua[$kunci], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- users (password hash ikut dibawa agar login tetap berfungsi) ----
    $n = 0;
    foreach ($lokalUsers as $u) {
        server_request($url, $token,
            'INSERT INTO users (id, email, username, password, nama, role, created_at) VALUES (?,?,?,?,?,?,?)',
            [(int)$u['id'], $u['email'], $u['username'] ?? null, $u['password'], $u['nama'] ?? '', $u['role'] ?? 'calon', $u['created_at'] ?? date('Y-m-d H:i:s')]);
        $n++;
    }
    $total += $n; $tabel++;

    // ---- pesan kontak ----
    $n = 0;
    $logPesan = dirname(__DIR__) . '/data/pesan.log';
    if (file_exists($logPesan)) {
        foreach (file($logPesan, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $d = json_decode($line, true);
            if (!is_array($d)) continue;
            server_request($url, $token,
                'INSERT INTO pesan (nama, email, subjek, isi, created_at) VALUES (?,?,?,?,?)',
                [$d['nama'] ?? '', $d['email'] ?? '', $d['subjek'] ?? '', $d['isi'] ?? '', $d['waktu'] ?? date('Y-m-d H:i:s')]);
            $n++;
        }
    }
    $total += $n; $tabel++;

    // ---- pendaftar PPDB ----
    $n = 0;
    foreach (pendaftar_baca_log() as $d) {
        $kolom = ['no_pendaftaran','nama_lengkap','nisn','jenis_kelamin','tempat_lahir','tanggal_lahir',
                  'asal_sekolah','provinsi','kab_kota','kecamatan','kelurahan','rt_rw','kode_pos',
                  'alamat_lengkap','no_hp','email','username','jalur','jurusan_1','jurusan_2',
                  'nama_ayah','pekerjaan_ayah','hp_ayah','nama_ibu','pekerjaan_ibu','hp_ibu',
                  'hobi','minat_bakat','foto','kk','status','status_bayar','created_at'];
        $args = array_map(fn($k) => $d[$k] ?? '', $kolom);
        server_request($url, $token,
            'INSERT INTO pendaftar (' . implode(',', $kolom) . ') VALUES (' . implode(',', array_fill(0, count($kolom), '?')) . ')',
            $args);
        $n++;
    }
    $total += $n; $tabel++;

    return [$tabel, $total];
}

function server_mask($teks) {
    if (!is_string($teks) || $teks === '') return '';
    if (strlen($teks) <= 10) return '••••••';
    return substr($teks, 0, 6) . '…' . substr($teks, -4);
}

/**
 * Simpan kredensial tanpa bergantung pada satu lokasi saja. Beberapa hosting
 * membuat root website read-only, tetapi memberikan izin tulis pada data/.
 * Menulis atomik mencegah file konfigurasi menjadi setengah isi saat request
 * terputus.
 */
function server_tulis_konfigurasi($isi) {
    $root = dirname(__DIR__);
    $targets = [
        ['path' => $root . '/config.local.php', 'label' => 'config.local.php'],
        ['path' => $root . '/data/turso-config.php', 'label' => 'data/turso-config.php'],
    ];
    $alasan = [];
    foreach ($targets as $target) {
        $path = $target['path'];
        $dir = dirname($path);
        if (!is_dir($dir) || !is_writable($dir)) {
            $alasan[] = $target['label'] . ': folder tidak writable';
            continue;
        }
        if (is_file($path) && !is_writable($path)) {
            @chmod($path, 0660);
        }
        // Jika folder tidak mengizinkan rename tetapi file lama writable,
        // tulis langsung ke file tersebut sebagai jalur kompatibilitas.
        if (is_file($path) && is_writable($path)) {
            $direct = @file_put_contents($path, $isi, LOCK_EX);
            if ($direct !== false && $direct === strlen($isi)) {
                @chmod($path, 0600);
                return ['path' => $path, 'label' => $target['label'], 'fallback' => $target['label'] !== 'config.local.php'];
            }
        }
        $tmp = @tempnam($dir, '.config-');
        if ($tmp === false) {
            $alasan[] = $target['label'] . ': tidak bisa membuat file sementara';
            continue;
        }
        $written = @file_put_contents($tmp, $isi, LOCK_EX);
        if ($written === false || $written !== strlen($isi)) {
            @unlink($tmp);
            $detail = error_get_last();
            $alasan[] = $target['label'] . ': ' . ($detail['message'] ?? 'gagal menulis');
            continue;
        }
        @chmod($tmp, 0600);
        if (@rename($tmp, $path)) {
            @chmod($path, 0600);
            return ['path' => $path, 'label' => $target['label'], 'fallback' => $target['label'] !== 'config.local.php'];
        }
        @unlink($tmp);
        $alasan[] = $target['label'] . ': gagal mengganti file konfigurasi';
    }
    return ['error' => implode('; ', $alasan)];
}

$pesan = '';
$pesanTipe = 'sukses';
$hasilTes = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $pesan = 'Sesi berakhir, silakan coba lagi.';
        $pesanTipe = 'gagal';
    } else {
        $mode = (string)($_POST['mode'] ?? '');
        $urlAsli = trim((string)($_POST['db_url'] ?? ''));
        $token = trim((string)($_POST['db_token'] ?? ''));
        $url = turso_url_normal($urlAsli);

        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL) || strpos($url, 'https://') !== 0) {
            $pesan = 'Database Key tidak valid. Harus berupa URL database Turso (https://... atau libsql://...).';
            $pesanTipe = 'gagal';
        } elseif ($token === '') {
            $pesan = 'Token Key (password) database wajib diisi.';
            $pesanTipe = 'gagal';
        } elseif ($mode === 'tes') {
            try {
                server_request($url, $token, 'SELECT 1 AS ok');
                $hasilTes = 'Koneksi berhasil! Database Turso merespons dengan baik.';
            } catch (Exception $e) {
                $hasilTes = 'GAGAL: ' . $e->getMessage();
            }
        } elseif ($mode === 'simpan') {
            $isi = "<?php\n// Kredensial Turso — dikelola dari Panel Admin (Pengaturan Server).\n"
                 . "// JANGAN unggah file ini ke repositori publik.\n"
                 . "define('TURSO_URL', " . var_export($url, true) . ");\n"
                 . "define('TURSO_TOKEN', " . var_export($token, true) . ");\n";
            $simpanConfig = server_tulis_konfigurasi($isi);
            if (isset($simpanConfig['error'])) {
                $pesan = 'Koneksi berhasil, tetapi kredensial belum dapat disimpan. ' . $simpanConfig['error'] . '. Beri izin tulis pada config.local.php atau folder data/. Jika memakai hosting terkelola, gunakan environment variable TURSO_URL dan TURSO_TOKEN.';
                $pesanTipe = 'gagal';
            } else {
                list($ok, $gagal) = server_init_schema($url, $token);
                $impor = null;
                if (!$gagal) {
                    try {
                        $impor = server_impor_demo($url, $token);
                    } catch (Exception $e) {
                        $impor = false;
                        $gagal[] = 'Impor data awal: ' . $e->getMessage();
                    }
                }
                $pesan = 'Berhasil! Website sekarang TERHUBUNG ke database Turso. Tabel dibuat: ' . $ok . '. Kredensial disimpan di ' . $simpanConfig['label'] . '.';
                if (is_array($impor)) {
                    $pesan .= ' Data website diimpor: ' . $impor[1] . ' baris (' . $impor[0] . ' tabel terisi).';
                } elseif ($impor === null) {
                    $pesan .= ' Database sudah berisi data — impor dilewati.';
                }
                if ($gagal) {
                    $pesanTipe = 'gagal';
                    $pesan .= ' (' . count($gagal) . ' langkah gagal — lihat catatan di bawah.)';
                    $hasilTes = implode("\n", $gagal);
                }
            }
        }
    }
}

$configLocalAda = file_exists(dirname(__DIR__) . '/config.local.php');
$configRuntimeAda = file_exists(dirname(__DIR__) . '/data/turso-config.php');
$rootWritable = is_writable(dirname(__DIR__));
$dataWritable = is_writable(dirname(__DIR__) . '/data');

admin_header('Pengaturan Server', 'server');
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
            <tr><th>Mode</th><td><?= DEMO_MODE ? 'Demo (data disimpan lokal di folder data/)' : '✅ Terhubung ke database Turso' ?></td></tr>
            <tr><th>Database Key (URL)</th><td><code><?= e(TURSO_URL !== '' ? turso_url_normal(TURSO_URL) : '—') ?></code></td></tr>
            <tr><th>Token Key (password)</th><td><code><?= e(server_mask(TURSO_TOKEN)) ?></code></td></tr>
            <tr><th>File konfigurasi</th><td><?= $configLocalAda ? 'config.local.php tersedia' : ($configRuntimeAda ? 'data/turso-config.php (fallback hosting)' : 'Belum ada (mode demo aktif)') ?></td></tr>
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
