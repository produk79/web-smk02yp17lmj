<?php
/**
 * Lapisan akses data.
 * Bila Turso aktif: ambil dari database. Bila belum: pakai data demo.
 * Struktur data keduanya identik sehingga halaman tidak perlu diubah.
 */

require_once __DIR__ . '/turso.php';
require_once __DIR__ . '/demo-data.php';
require_once __DIR__ . '/konten.php';

function get_posts($category = null, $limit = null, $exclude_id = null) {
    if (turso_enabled()) {
        $sql = 'SELECT * FROM posts WHERE 1=1';
        $args = [];
        if ($category) { $sql .= ' AND category = ?'; $args[] = $category; }
        if ($exclude_id) { $sql .= ' AND id != ?'; $args[] = (int)$exclude_id; }
        $sql .= ' ORDER BY published_at DESC';
        if ($limit) { $sql .= ' LIMIT ' . (int)$limit; }
        return turso_query($sql, $args);
    }
    $posts = $category
        ? konten_posts($category)
        : array_merge(konten_posts('berita'), konten_posts('pengumuman'));
    if ($exclude_id) $posts = array_values(array_filter($posts, fn($p) => $p['id'] !== (int)$exclude_id));
    usort($posts, fn($a, $b) => strcmp($b['published_at'], $a['published_at']));
    if ($limit) $posts = array_slice($posts, 0, (int)$limit);
    return $posts;
}

function get_post_by_slug($slug) {
    if (turso_enabled()) {
        $rows = turso_query('SELECT * FROM posts WHERE slug = ?', [$slug]);
        return $rows[0] ?? null;
    }
    foreach (array_merge(konten_posts('berita'), konten_posts('pengumuman')) as $p) {
        if ($p['slug'] === $slug) return $p;
    }
    return null;
}

function get_jurusan($slug = null) {
    if (turso_enabled()) {
        if ($slug) {
            $rows = turso_query('SELECT * FROM jurusan WHERE slug = ?', [$slug]);
            return $rows[0] ?? null;
        }
        return turso_query('SELECT * FROM jurusan ORDER BY id');
    }
    $list = konten_jurusan();
    if ($slug) {
        foreach ($list as $j) if ($j['slug'] === $slug) return $j;
        return null;
    }
    return $list;
}

function get_galeri($category = null) {
    if (turso_enabled()) {
        $galeri = turso_query('SELECT id, title, image, category FROM galeri ORDER BY id DESC');
        $kegiatan = array_map(fn($k) => [
            'id' => $k['id'], 'title' => $k['judul'], 'image' => $k['gambar'] ?: 'gedung.jpg', 'category' => 'kegiatan',
        ], turso_query('SELECT id, judul, gambar FROM kegiatan ORDER BY id DESC'));
        $list = array_merge($galeri, $kegiatan);
        if ($category && $category !== 'semua') {
            $list = array_values(array_filter($list, fn($g) => ($g['category'] ?? '') === $category));
        }
        return $list;
    }
    $nonKegiatan = konten_galeri();
    $kegiatan = array_map(fn($k) => [
        'id' => $k['id'], 'title' => $k['judul'], 'image' => $k['gambar'] ?: 'gedung.jpg', 'category' => 'kegiatan',
    ], konten_kegiatan());
    $list = array_merge($nonKegiatan, $kegiatan);
    if ($category && $category !== 'semua') {
        $list = array_values(array_filter($list, fn($g) => ($g['category'] ?? '') === $category));
    }
    return $list;
}

function get_kegiatan($limit = null) {
    if (turso_enabled()) {
        $sql = 'SELECT * FROM kegiatan ORDER BY tanggal DESC, id DESC';
        if ($limit) $sql .= ' LIMIT ' . (int)$limit;
        return turso_query($sql);
    }
    $list = konten_kegiatan();
    usort($list, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));
    if ($limit) $list = array_slice($list, 0, (int)$limit);
    return $list;
}

function get_prestasi() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM prestasi ORDER BY year DESC, id DESC');
    }
    return konten_prestasi();
}

function get_sarana() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM sarana ORDER BY urutan, id');
    }
    return konten_sarana();
}

function get_agenda($limit = null) {
    if (turso_enabled()) {
        $sql = 'SELECT * FROM agenda ORDER BY date ASC';
        if ($limit) $sql .= ' LIMIT ' . (int)$limit;
        return turso_query($sql);
    }
    $list = konten_agenda();
    usort($list, fn($a, $b) => strcmp($a['date'], $b['date']));
    if ($limit) $list = array_slice($list, 0, (int)$limit);
    return $list;
}

function get_mitra() {
    return konten_mitra();
}

function get_stats() {
    if (turso_enabled()) {
        $rows = turso_query('SELECT * FROM stats ORDER BY id');
        return array_map(function ($r) {
            return ['angka' => (int)$r['angka'], 'label' => $r['label'], 'suffix' => $r['suffix'] ?? ''];
        }, $rows);
    }
    return demo_stats();
}

function simpan_pesan($nama, $email, $subjek, $isi) {
    if (turso_enabled()) {
        return turso_exec(
            'INSERT INTO pesan (nama, email, subjek, isi, created_at) VALUES (?, ?, ?, ?, ?)',
            [$nama, $email, $subjek, $isi, date('Y-m-d H:i:s')]
        );
    }
    // Mode demo: pesan disimpan ke file lokal agar form tetap berfungsi
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $line = json_encode([
        'waktu' => date('Y-m-d H:i:s'),
        'nama' => $nama, 'email' => $email, 'subjek' => $subjek, 'isi' => $isi,
    ], JSON_UNESCAPED_UNICODE);
    @file_put_contents($dir . '/pesan.log', $line . "\n", FILE_APPEND | LOCK_EX);
    return ['last_id' => 1, 'affected' => 1];
}

// ===== Pendaftaran PPDB =====

/** Menghasilkan nomor pendaftaran unik: PPDB-2027-0001 */
function nomor_pendaftaran_baru() {
    $tahun = (int)date('Y');
    $prefix = 'PPDB-' . $tahun . '-';
    if (turso_enabled()) {
        $rows = turso_query("SELECT COUNT(*) AS jml FROM pendaftar WHERE no_pendaftaran LIKE ?", [$prefix . '%']);
        $n = (int)($rows[0]['jml'] ?? 0) + 1;
    } else {
        $log = __DIR__ . '/../data/pendaftar.log';
        $n = 1;
        if (file_exists($log)) {
            $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $n = count($lines) + 1;
        }
    }
    return $prefix . str_pad((string)$n, 4, '0', STR_PAD_LEFT);
}

/**
 * Menyimpan data pendaftar PPDB.
 * $data: array asosiatif sesuai kolom tabel pendaftar.
 */
function simpan_pendaftar($data) {
    $data['no_pendaftaran'] = $data['no_pendaftaran'] ?? nomor_pendaftaran_baru();
    $data['created_at'] = date('Y-m-d H:i:s');
    $data['status'] = 'pending';
    $data['status_bayar'] = $data['status_bayar'] ?? 'belum';

    if (turso_enabled()) {
        $kolom = ['no_pendaftaran','nama_lengkap','nisn','jenis_kelamin','tempat_lahir','tanggal_lahir',
                  'asal_sekolah','provinsi','kab_kota','kecamatan','kelurahan','rt_rw','kode_pos',
                  'alamat_lengkap','no_hp','email','username','jalur','jurusan_1','jurusan_2',
                  'nama_ayah','pekerjaan_ayah','hp_ayah','nama_ibu','pekerjaan_ibu','hp_ibu',
                  'hobi','minat_bakat','foto','kk','status','status_bayar','created_at'];
        $sql = 'INSERT INTO pendaftar (' . implode(',', $kolom) . ') VALUES (' . implode(',', array_fill(0, count($kolom), '?')) . ')';
        $args = array_map(fn($k) => $data[$k] ?? '', $kolom);
        return turso_exec($sql, $args);
    }

    // Mode demo: simpan ke file log lokal
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $line = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @file_put_contents($dir . '/pendaftar.log', $line . "\n", FILE_APPEND | LOCK_EX);
    return ['last_id' => 1, 'affected' => 1];
}

// ===== Data pendaftar PPDB (portal & panel admin) =====

function pendaftar_log_file() {
    return __DIR__ . '/../data/pendaftar.log';
}

function pendaftar_baca_log() {
    $log = pendaftar_log_file();
    if (!file_exists($log)) return [];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $rows = [];
    foreach ($lines as $line) {
        $d = json_decode($line, true);
        if (is_array($d)) $rows[] = $d;
    }
    return $rows;
}

/** Daftar semua pendaftar (terbaru dulu). */
function pendaftar_daftar() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM pendaftar ORDER BY id DESC');
    }
    return array_reverse(pendaftar_baca_log());
}

function pendaftar_cari_email($email) {
    if (turso_enabled()) {
        $rows = turso_query('SELECT * FROM pendaftar WHERE email = ? ORDER BY id DESC', [$email]);
        return $rows[0] ?? null;
    }
    $rows = array_reverse(pendaftar_baca_log());
    foreach ($rows as $d) {
        if (($d['email'] ?? '') === $email) return $d;
    }
    return null;
}

function pendaftar_by_no($no) {
    if (turso_enabled()) {
        $rows = turso_query('SELECT * FROM pendaftar WHERE no_pendaftaran = ? ORDER BY id DESC', [$no]);
        return $rows[0] ?? null;
    }
    $rows = array_reverse(pendaftar_baca_log());
    foreach ($rows as $d) {
        if (($d['no_pendaftaran'] ?? '') === $no) return $d;
    }
    return null;
}

function pendaftar_cari_nisn($nisn) {
    if (turso_enabled()) {
        $rows = turso_query('SELECT * FROM pendaftar WHERE nisn = ? ORDER BY id DESC', [$nisn]);
        return $rows[0] ?? null;
    }
    $rows = array_reverse(pendaftar_baca_log());
    foreach ($rows as $d) {
        if (($d['nisn'] ?? '') === $nisn) return $d;
    }
    return null;
}

/** Perbarui data pendaftar berdasarkan email (hanya kolom yang diberikan). */
function pendaftar_update($email, $data) {
    if (turso_enabled()) {
        $set = [];
        $args = [];
        foreach ($data as $k => $v) { $set[] = $k . ' = ?'; $args[] = $v; }
        $args[] = $email;
        return turso_exec('UPDATE pendaftar SET ' . implode(', ', $set) . ' WHERE email = ?', $args);
    }
    $log = pendaftar_log_file();
    if (!file_exists($log)) return ['affected' => 0];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $ketemu = false;
    for ($i = count($lines) - 1; $i >= 0; $i--) {
        $d = json_decode($lines[$i], true);
        if (is_array($d) && ($d['email'] ?? '') === $email) {
            $lines[$i] = json_encode(array_merge($d, $data), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $ketemu = true;
            break;
        }
    }
    if ($ketemu) {
        @file_put_contents($log, implode("\n", $lines) . "\n", LOCK_EX);
    }
    return ['affected' => $ketemu ? 1 : 0];
}

function pendaftar_set_status($no, $status) {
    if (turso_enabled()) {
        return turso_exec('UPDATE pendaftar SET status = ? WHERE no_pendaftaran = ?', [$status, $no]);
    }
    $log = pendaftar_log_file();
    if (!file_exists($log)) return ['affected' => 0];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $ketemu = false;
    for ($i = count($lines) - 1; $i >= 0; $i--) {
        $d = json_decode($lines[$i], true);
        if (is_array($d) && ($d['no_pendaftaran'] ?? '') === $no) {
            $d['status'] = $status;
            $lines[$i] = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $ketemu = true;
            break;
        }
    }
    if ($ketemu) {
        @file_put_contents($log, implode("\n", $lines) . "\n", LOCK_EX);
    }
    return ['affected' => $ketemu ? 1 : 0];
}

function pendaftar_set_status_bayar($no, $status) {
    if (turso_enabled()) {
        return turso_exec('UPDATE pendaftar SET status_bayar = ? WHERE no_pendaftaran = ?', [$status, $no]);
    }
    $log = pendaftar_log_file();
    if (!file_exists($log)) return ['affected' => 0];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $ketemu = false;
    for ($i = count($lines) - 1; $i >= 0; $i--) {
        $d = json_decode($lines[$i], true);
        if (is_array($d) && ($d['no_pendaftaran'] ?? '') === $no) {
            $d['status_bayar'] = $status;
            $lines[$i] = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $ketemu = true;
            break;
        }
    }
    if ($ketemu) {
        @file_put_contents($log, implode("\n", $lines) . "\n", LOCK_EX);
    }
    return ['affected' => $ketemu ? 1 : 0];
}

function pendaftar_set_pembayaran($no, $status, $nominal, $tanggal, $catatan = '') {
    $nominal = max(0, (int)$nominal);
    if (turso_enabled()) {
        try { turso_exec('ALTER TABLE pendaftar ADD COLUMN payment_nominal INTEGER DEFAULT 0'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE pendaftar ADD COLUMN payment_date TEXT'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE pendaftar ADD COLUMN payment_note TEXT'); } catch (Throwable $e) {}
        return turso_exec('UPDATE pendaftar SET status_bayar = ?, payment_nominal = ?, payment_date = ?, payment_note = ? WHERE no_pendaftaran = ?', [$status, $nominal, $tanggal, $catatan, $no]);
    }
    $log = pendaftar_log_file(); if (!file_exists($log)) return ['affected' => 0];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES); $ketemu = false;
    for ($i = count($lines) - 1; $i >= 0; $i--) {
        $d = json_decode($lines[$i], true);
        if (is_array($d) && ($d['no_pendaftaran'] ?? '') === $no) {
            $d['status_bayar'] = $status; $d['payment_nominal'] = $nominal; $d['payment_date'] = $tanggal; $d['payment_note'] = $catatan;
            $lines[$i] = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); $ketemu = true; break;
        }
    }
    if ($ketemu) @file_put_contents($log, implode("\n", $lines) . "\n", LOCK_EX);
    return ['affected' => $ketemu ? 1 : 0];
}

function jumlah_pendaftar() {
    if (turso_enabled()) {
        $rows = turso_query('SELECT COUNT(*) AS jml FROM pendaftar');
        return (int)($rows[0]['jml'] ?? 0);
    }
    return count(pendaftar_baca_log());
}

function jumlah_pesan() {
    if (turso_enabled()) {
        $rows = turso_query('SELECT COUNT(*) AS jml FROM pesan');
        return (int)($rows[0]['jml'] ?? 0);
    }
    $log = __DIR__ . '/../data/pesan.log';
    if (!file_exists($log)) return 0;
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return count($lines);
}

/** Daftar pesan kontak (terbaru dulu). */
function pesan_daftar() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM pesan ORDER BY id DESC');
    }
    $log = __DIR__ . '/../data/pesan.log';
    if (!file_exists($log)) return [];
    $rows = [];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $d = json_decode($line, true);
        if (!is_array($d)) continue;
        $rows[] = [
            'id' => count($rows) + 1,
            'nama' => $d['nama'] ?? '', 'email' => $d['email'] ?? '',
            'subjek' => $d['subjek'] ?? '', 'isi' => $d['isi'] ?? '',
            'created_at' => $d['waktu'] ?? '',
        ];
    }
    return array_reverse($rows);
}

function pesan_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM pesan WHERE id = ?', [(int)$id]);
    }
    $log = __DIR__ . '/../data/pesan.log';
    if (!file_exists($log)) return ['affected' => 0];
    $lines = file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    // id demo = urutan baris (baris pertama = 1)
    $idx = (int)$id - 1;
    if (!isset($lines[$idx])) return ['affected' => 0];
    unset($lines[$idx]);
    @file_put_contents($log, count($lines) ? implode("\n", array_values($lines)) . "\n" : '', LOCK_EX);
    return ['affected' => 1];
}

// ===== Penghitung pengunjung =====
function tambah_pengunjung() {
    $today = date('Y-m-d');
    if (turso_enabled()) {
        $row = turso_query('SELECT jumlah FROM pengunjung WHERE tanggal = ?', [$today]);
        if ($row) {
            turso_exec('UPDATE pengunjung SET jumlah = jumlah + 1 WHERE tanggal = ?', [$today]);
        } else {
            turso_exec('INSERT INTO pengunjung (tanggal, jumlah) VALUES (?, 1)', [$today]);
        }
        $sum = turso_query('SELECT COALESCE(SUM(jumlah),0) AS total FROM pengunjung');
        return (int)($sum[0]['total'] ?? 0);
    }
    // Mode demo: tidak ada basis data kunjungan, jadi tampilkan 0 (bukan angka palsu).
    return 0;
}
