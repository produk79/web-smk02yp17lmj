<?php
/**
 * Analitik pengunjung: jumlah kunjungan, kota & negara asal, durasi tiap device.
 * Tampil hanya di panel admin (admin/pengunjung.php).
 * Mode Turso : tabel kunjungan + ip_cache. Mode demo : data/kunjungan.log + data/ip-cache.json.
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/turso.php';

function lacak_file_log() { return dirname(__DIR__) . '/data/kunjungan.log'; }
function lacak_file_ip()  { return dirname(__DIR__) . '/data/ip-cache.json'; }

/** Abaikan bot/crawler agar statistik hanya berisi manusia. */
function lacak_bot() {
    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '') return true;
    foreach (['bot', 'crawl', 'spider', 'slurp', 'headless', 'preview', 'curl', 'wget', 'python'] as $k) {
        if (strpos($ua, $k) !== false) return true;
    }
    return false;
}

/** ID perangkat dari cookie (bertahan 2 tahun). */
function lacak_vid() {
    if (!empty($_COOKIE['vid']) && is_string($_COOKIE['vid']) && strlen($_COOKIE['vid']) <= 64) {
        return $_COOKIE['vid'];
    }
    $vid = bin2hex(random_bytes(10));
    setcookie('vid', $vid, time() + 63072000, cookie_path(base_path('/')));
    $_COOKIE['vid'] = $vid;
    return $vid;
}

function lacak_ip() {
    $xff = (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '');
    if ($xff !== '') {
        $ip = trim(explode(',', $xff)[0]);
    } else {
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
}

function lacak_ip_publik($ip) {
    return $ip !== '' && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
}

/** Cari kota & negara dari IP (ip-api.com, gratis tanpa kunci; hasil di-cache). */
function lacak_geo($ip) {
    if ($ip === '') return ['Tidak diketahui', 'Tidak diketahui'];
    if (!lacak_ip_publik($ip)) return ['Lokal', 'Lokal'];

    if (turso_enabled()) {
        $rows = turso_query('SELECT kota, negara FROM ip_cache WHERE ip = ?', [$ip]);
        if ($rows) return [(string)$rows[0]['kota'], (string)$rows[0]['negara']];
    } else {
        $cache = lacak_cache_ip_muat();
        if (isset($cache[$ip])) return [$cache[$ip]['kota'], $cache[$ip]['negara']];
    }

    list($kota, $negara) = lacak_geo_tanya($ip);

    if (turso_enabled()) {
        try {
            turso_exec('INSERT OR REPLACE INTO ip_cache (ip, kota, negara, dibuat) VALUES (?,?,?,?)',
                [$ip, $kota, $negara, date('Y-m-d H:i:s')]);
        } catch (Exception $e) { /* cache gagal — statistik tetap jalan */ }
    } else {
        $cache = lacak_cache_ip_muat();
        $cache[$ip] = ['kota' => $kota, 'negara' => $negara, 'waktu' => date('Y-m-d H:i:s')];
        @file_put_contents(lacak_file_ip(), json_encode($cache, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
    return [$kota, $negara];
}

function lacak_geo_tanya($ip) {
    $url = 'https://ip-api.com/json/' . rawurlencode($ip) . '?fields=status,country,city&lang=en';
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
    } else {
        $res = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 3]]));
    }
    if (is_string($res)) {
        $j = json_decode($res, true);
        if (is_array($j) && ($j['status'] ?? '') === 'success') {
            return [(string)($j['city'] ?? 'Tidak diketahui'), (string)($j['country'] ?? 'Tidak diketahui')];
        }
    }
    return ['Tidak diketahui', 'Tidak diketahui'];
}

function lacak_cache_ip_muat() {
    static $cache = null;
    if ($cache !== null) return $cache;
    $file = lacak_file_ip();
    $cache = [];
    if (file_exists($file)) {
        $d = json_decode((string)file_get_contents($file), true);
        if (is_array($d)) $cache = $d;
    }
    return $cache;
}

function lacak_perangkat() {
    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if (strpos($ua, 'ipad') !== false || strpos($ua, 'tablet') !== false) return 'Tablet';
    if (strpos($ua, 'mobile') !== false || strpos($ua, 'android') !== false || strpos($ua, 'iphone') !== false) return 'HP';
    return 'Desktop';
}

function lacak_halaman() {
    $p = (string)($_SERVER['REQUEST_URI'] ?? '');
    if ($p === '' || $p === '/') $p = 'Beranda';
    return mb_substr($p, 0, 120);
}

/** Catat awal kunjungan. Kembalian: id baris (untuk laporan durasi), atau null bila diabaikan. */
function lacak_mulai() {
    if (lacak_bot()) return null;
    $vid = lacak_vid();
    $ip = lacak_ip();
    list($kota, $negara) = lacak_geo($ip);

    if (turso_enabled()) {
        $res = turso_exec(
            'INSERT INTO kunjungan (vid, ip, kota, negara, perangkat, halaman, mulai, tanggal) VALUES (?,?,?,?,?,?,?,?)',
            [$vid, $ip, $kota, $negara, lacak_perangkat(), lacak_halaman(), date('Y-m-d H:i:s'), date('Y-m-d')]
        );
        return $res ? (int)$res['last_id'] : null;
    }

    $file = lacak_file_log();
    $id = 1;
    if (file_exists($file)) {
        $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $id = count($lines) + 1;
    }
    $baris = [
        'id' => $id, 'vid' => $vid, 'ip' => $ip, 'kota' => $kota, 'negara' => $negara,
        'perangkat' => lacak_perangkat(), 'halaman' => lacak_halaman(),
        'mulai' => date('Y-m-d H:i:s'), 'durasi' => 0, 'tanggal' => date('Y-m-d'),
    ];
    @file_put_contents($file, json_encode($baris, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
    return $id;
}

/** Simpan durasi kunjungan (dikirim JS saat pengunjung meninggalkan halaman). */
function lacak_selesai($id, $durasi) {
    $id = (int)$id;
    $durasi = max(0, min((int)$durasi, 86400));
    if ($id <= 0 || $durasi <= 0) return;

    if (turso_enabled()) {
        turso_exec('UPDATE kunjungan SET durasi = MAX(durasi, ?) WHERE id = ?', [$durasi, $id]);
        return;
    }

    $file = lacak_file_log();
    if (!file_exists($file)) return;
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $ubah = false;
    foreach ($lines as $i => $line) {
        $d = json_decode($line, true);
        if (is_array($d) && (int)($d['id'] ?? 0) === $id) {
            $d['durasi'] = max((int)($d['durasi'] ?? 0), $durasi);
            $lines[$i] = json_encode($d, JSON_UNESCAPED_UNICODE);
            $ubah = true;
            break;
        }
    }
    if ($ubah) @file_put_contents($file, implode("\n", $lines) . "\n", LOCK_EX);
}

function lacak_demo_baca() {
    $file = lacak_file_log();
    if (!file_exists($file)) return [];
    $rows = [];
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $d = json_decode($line, true);
        if (is_array($d)) $rows[] = $d;
    }
    return $rows;
}

function lacak_ringkasan() {
    if (turso_enabled()) {
        $t = turso_query('SELECT COUNT(*) jml FROM kunjungan');
        $u = turso_query('SELECT COUNT(DISTINCT vid) jml FROM kunjungan');
        $d = turso_query('SELECT COALESCE(ROUND(AVG(durasi)),0) jml FROM kunjungan WHERE durasi > 0');
        return [
            'total' => (int)($t[0]['jml'] ?? 0),
            'unik'  => (int)($u[0]['jml'] ?? 0),
            'rata'  => (int)($d[0]['jml'] ?? 0),
        ];
    }
    $rows = lacak_demo_baca();
    $vid = [];
    $durasi = [];
    foreach ($rows as $r) {
        $vid[(string)($r['vid'] ?? '')] = true;
        if ((int)($r['durasi'] ?? 0) > 0) $durasi[] = (int)$r['durasi'];
    }
    return [
        'total' => count($rows),
        'unik'  => count($vid),
        'rata'  => $durasi ? (int)round(array_sum($durasi) / count($durasi)) : 0,
    ];
}

function lacak_top_kota($n = 5) {
    $n = (int)$n;
    if (turso_enabled()) {
        return turso_query("SELECT kota, COUNT(*) jml, COALESCE(SUM(durasi),0) durasi FROM kunjungan WHERE kota != '' GROUP BY kota ORDER BY jml DESC, durasi DESC LIMIT " . $n);
    }
    return lacak_demo_group('kota', $n);
}

function lacak_top_negara($n = 5) {
    $n = (int)$n;
    if (turso_enabled()) {
        return turso_query("SELECT negara, COUNT(*) jml, COALESCE(SUM(durasi),0) durasi FROM kunjungan WHERE negara != '' GROUP BY negara ORDER BY jml DESC, durasi DESC LIMIT " . $n);
    }
    return lacak_demo_group('negara', $n);
}

function lacak_demo_group($kunci, $n) {
    $group = [];
    foreach (lacak_demo_baca() as $r) {
        $k = (string)($r[$kunci] ?? '');
        if ($k === '') continue;
        if (!isset($group[$k])) $group[$k] = ['jml' => 0, 'durasi' => 0];
        $group[$k]['jml']++;
        $group[$k]['durasi'] += (int)($r['durasi'] ?? 0);
    }
    uasort($group, function ($a, $b) { return $b['jml'] <=> $a['jml']; });
    $hasil = [];
    $i = 0;
    foreach ($group as $k => $g) {
        $hasil[] = [$kunci => $k, 'jml' => $g['jml'], 'durasi' => $g['durasi']];
        if (++$i >= $n) break;
    }
    return $hasil;
}

/** Daftar device: jumlah kunjungan, total durasi, kota/negara, terakhir aktif. */
function lacak_perangkat_list($n = 50) {
    $n = (int)$n;
    if (turso_enabled()) {
        return turso_query('SELECT vid, MAX(perangkat) perangkat, MAX(kota) kota, MAX(negara) negara, COUNT(*) jml, COALESCE(SUM(durasi),0) durasi, MAX(mulai) terakhir FROM kunjungan GROUP BY vid ORDER BY terakhir DESC LIMIT ' . $n);
    }
    $map = [];
    foreach (lacak_demo_baca() as $r) {
        $vid = (string)($r['vid'] ?? '');
        if (!isset($map[$vid])) {
            $map[$vid] = ['vid' => $vid, 'perangkat' => $r['perangkat'] ?? '', 'kota' => $r['kota'] ?? '',
                'negara' => $r['negara'] ?? '', 'jml' => 0, 'durasi' => 0, 'terakhir' => ''];
        }
        $map[$vid]['jml']++;
        $map[$vid]['durasi'] += (int)($r['durasi'] ?? 0);
        if (($r['mulai'] ?? '') > $map[$vid]['terakhir']) $map[$vid]['terakhir'] = $r['mulai'];
    }
    usort($map, function ($a, $b) { return strcmp($b['terakhir'], $a['terakhir']); });
    return array_slice(array_values($map), 0, $n);
}

function lacak_harian($n = 7) {
    $n = (int)$n;
    if (turso_enabled()) {
        return turso_query('SELECT tanggal, COUNT(*) jml, COUNT(DISTINCT vid) unik, COALESCE(SUM(durasi),0) durasi FROM kunjungan GROUP BY tanggal ORDER BY tanggal DESC LIMIT ' . $n);
    }
    $map = [];
    foreach (lacak_demo_baca() as $r) {
        $t = (string)($r['tanggal'] ?? '');
        if ($t === '') continue;
        if (!isset($map[$t])) $map[$t] = ['tanggal' => $t, 'jml' => 0, 'unik' => [], 'durasi' => 0];
        $map[$t]['jml']++;
        $map[$t]['unik'][(string)($r['vid'] ?? '')] = true;
        $map[$t]['durasi'] += (int)($r['durasi'] ?? 0);
    }
    krsort($map);
    $hasil = [];
    foreach ($map as $t => $g) {
        $hasil[] = ['tanggal' => $t, 'jml' => $g['jml'], 'unik' => count($g['unik']), 'durasi' => $g['durasi']];
        if (count($hasil) >= $n) break;
    }
    return $hasil;
}

function lacak_format_durasi($detik) {
    $detik = (int)$detik;
    if ($detik <= 0) return '—';
    if ($detik < 60) return $detik . ' dtk';
    $m = intdiv($detik, 60);
    $s = $detik % 60;
    if ($m < 60) return $m . ' mnt' . ($s ? ' ' . $s . ' dtk' : '');
    $j = intdiv($m, 60);
    $m = $m % 60;
    return $j . ' jam' . ($m ? ' ' . $m . ' mnt' : '');
}
