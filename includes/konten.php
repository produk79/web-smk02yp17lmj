<?php
/**
 * Lapisan konten yang dapat diedit lewat panel admin.
 * - Mode Turso : tabel posts / agenda / kegiatan / pengaturan
 * - Mode demo  : file data/konten.json (disemai otomatis dari demo-data.php)
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/turso.php';
require_once __DIR__ . '/demo-data.php';

// ====================== PENYIMPANAN JSON (MODE DEMO) ======================

function konten_file() {
    return __DIR__ . '/../data/konten.json';
}

function &konten_muat() {
    static $data = null;
    if ($data !== null) return $data;

    $file = konten_file();
    if (file_exists($file)) {
        $data = json_decode((string)file_get_contents($file), true);
        if (is_array($data)) {
            // Migrasi: pastikan kunci baru selalu tersedia
            $ubah = false;
            if (!isset($data['mitra'])) {
                $data['mitra'] = demo_mitra();
                $ubah = true;
            }
            if (!isset($data['galeri'])) {
                $data['galeri'] = array_values(array_filter(demo_galeri(), fn($g) => ($g['category'] ?? '') !== 'kegiatan'));
                $ubah = true;
            }
            if (!isset($data['jurusan'])) {
                $data['jurusan'] = demo_jurusan();
                $ubah = true;
            }
            if (!isset($data['prestasi'])) {
                $data['prestasi'] = demo_prestasi();
                $ubah = true;
            }
            if (!isset($data['sarana'])) {
                $data['sarana'] = demo_sarana();
                $ubah = true;
            }
            if (!isset($data['ppdb'])) {
                $data['ppdb'] = konten_ppdb_default();
                $ubah = true;
            }
            if (!isset($data['jenis_ppdb'])) {
                $data['jenis_ppdb'] = ppdb_jenis_default();
                $ubah = true;
            }
            if (!isset($data['jadwal_ppdb'])) {
                $data['jadwal_ppdb'] = ppdb_jadwal_default();
                $ubah = true;
            }
            if (!isset($data['sekolah'])) {
                $data['sekolah'] = sekolah_default_data();
                $ubah = true;
            }
            if (!isset($data['hero_slides'])) {
                $data['hero_slides'] = [
                    ['id'=>1,'title'=>'Kampus SMK Cendekia Nusantara','image'=>'hero-campus.jpg','caption'=>'Lingkungan belajar yang nyaman dan modern.','urutan'=>1,'aktif'=>1],
                    ['id'=>2,'title'=>'Gedung sekolah','image'=>'gedung.jpg','caption'=>'Fasilitas pendidikan untuk masa depan siswa.','urutan'=>2,'aktif'=>1],
                    ['id'=>3,'title'=>'Laboratorium berstandar industri','image'=>'lab-komputer.jpg','caption'=>'Belajar melalui praktik dan teknologi.','urutan'=>3,'aktif'=>1],
                ];
                $ubah = true;
            }
            if ($ubah) konten_simpan($data);
            return $data;
        }
    }

    $data = [
        'berita'      => array_values(array_filter(demo_posts(), fn($p) => $p['category'] === 'berita')),
        'pengumuman'  => array_values(array_filter(demo_posts(), fn($p) => $p['category'] === 'pengumuman')),
        'agenda'      => demo_agenda(),
        'kegiatan'    => konten_kegiatan_seed(),
        'mitra'       => demo_mitra(),
        'galeri'      => array_values(array_filter(demo_galeri(), fn($g) => ($g['category'] ?? '') !== 'kegiatan')),
        'jurusan'     => demo_jurusan(),
        'prestasi'    => demo_prestasi(),
        'sarana'      => demo_sarana(),
        'ppdb'        => konten_ppdb_default(),
        'visi_misi'   => konten_visi_misi_default(),
        'profil'      => konten_profil_default(),
        'sambutan'    => konten_sambutan_default(),
        'hero_slides' => [
            ['id'=>1,'title'=>'Kampus SMK Cendekia Nusantara','image'=>'hero-campus.jpg','caption'=>'Lingkungan belajar yang nyaman dan modern.','urutan'=>1,'aktif'=>1],
            ['id'=>2,'title'=>'Gedung sekolah','image'=>'gedung.jpg','caption'=>'Fasilitas pendidikan untuk masa depan siswa.','urutan'=>2,'aktif'=>1],
            ['id'=>3,'title'=>'Laboratorium berstandar industri','image'=>'lab-komputer.jpg','caption'=>'Belajar melalui praktik dan teknologi.','urutan'=>3,'aktif'=>1],
        ],
    ];
    konten_simpan($data);
    return $data;
}

function konten_simpan($data) {
    if (turso_enabled()) return;
    $file = konten_file();
    $dir = dirname($file);
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    @file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), LOCK_EX);
}

// ====================== HERO / SLIDER BERANDA ======================
function konten_hero_slides() {
    if (turso_enabled()) {
        try { turso_exec("CREATE TABLE IF NOT EXISTS hero_slides (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, image TEXT NOT NULL, caption TEXT, urutan INTEGER DEFAULT 0, aktif INTEGER DEFAULT 1, created_at TEXT DEFAULT (datetime('now')))"); } catch (Throwable $e) {}
        return turso_query('SELECT * FROM hero_slides WHERE aktif = 1 ORDER BY urutan, id DESC');
    }
    $d = &konten_muat(); return array_values(array_filter($d['hero_slides'] ?? [], fn($s) => !empty($s['aktif'])));
}
function konten_hero_semua() {
    if (turso_enabled()) { konten_hero_slides(); return turso_query('SELECT * FROM hero_slides ORDER BY urutan, id DESC'); }
    return konten_muat()['hero_slides'] ?? [];
}
function konten_hero_simpan($data, $id = null) {
    $item = ['title'=>trim((string)($data['title']??'')), 'image'=>trim((string)($data['image']??'')), 'caption'=>trim((string)($data['caption']??'')), 'urutan'=>(int)($data['urutan']??0), 'aktif'=>!empty($data['aktif'])?1:0];
    if (turso_enabled()) { konten_hero_slides(); if ($id) return turso_exec('UPDATE hero_slides SET title=?, image=?, caption=?, urutan=?, aktif=? WHERE id=?', [$item['title'],$item['image'],$item['caption'],$item['urutan'],$item['aktif'],(int)$id]); return turso_exec('INSERT INTO hero_slides (title,image,caption,urutan,aktif) VALUES (?,?,?,?,?)', [$item['title'],$item['image'],$item['caption'],$item['urutan'],$item['aktif']]); }
    $d=&konten_muat(); $item['id']=$id?(int)$id:konten_id_baru($d['hero_slides']??[]); if($id){foreach(($d['hero_slides']??[]) as $i=>$s)if((int)$s['id']===(int)$id){$d['hero_slides'][$i]=array_merge($s,$item);break;}}else{$d['hero_slides'][]=$item;} konten_simpan($d); return ['affected'=>1];
}
function konten_hero_hapus($id) { if(turso_enabled()){konten_hero_slides();return turso_exec('DELETE FROM hero_slides WHERE id=?',[(int)$id]);} $d=&konten_muat();$d['hero_slides']=array_values(array_filter($d['hero_slides']??[],fn($s)=>(int)$s['id']!==(int)$id));konten_simpan($d);return ['affected'=>1]; }

// ====================== PEMBANTU ======================

function konten_slug($teks, $id = '') {
    $slug = strtolower(trim((string)$teks));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    if ($slug === '') $slug = 'entri';
    $slug = substr($slug, 0, 80);
    if ($id !== '') $slug .= '-' . $id;
    return $slug;
}

function konten_id_baru($list) {
    $maks = 0;
    foreach ($list as $item) $maks = max($maks, (int)($item['id'] ?? 0));
    return $maks + 1;
}

function konten_bersihkan() {
    if (turso_enabled()) {
        turso_exec('DELETE FROM posts');
        turso_exec('DELETE FROM agenda');
        turso_exec('DELETE FROM kegiatan');
        turso_exec('DELETE FROM prestasi');
        turso_exec('DELETE FROM sarana');
        return;
    }
    $d = &konten_muat();
    $d['berita'] = []; $d['pengumuman'] = []; $d['agenda'] = []; $d['kegiatan'] = [];
    $d['prestasi'] = []; $d['sarana'] = [];
    konten_simpan($d);
}

// ====================== POST (BERITA & PENGUMUMAN) ======================

function konten_posts($kategori) {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM posts WHERE category = ? ORDER BY published_at DESC', [$kategori]);
    }
    return konten_muat()[$kategori] ?? [];
}

function konten_post_by_id($kategori, $id) {
    if (turso_enabled()) {
        $rows = turso_query('SELECT * FROM posts WHERE id = ? AND category = ?', [(int)$id, $kategori]);
        return $rows[0] ?? null;
    }
    foreach (konten_posts($kategori) as $p) {
        if ((int)$p['id'] === (int)$id) return $p;
    }
    return null;
}

function konten_post_simpan($kategori, $data, $id = null) {
    $id = $id ? (int)$id : null;
    $slug = konten_slug($data['title'], $id ?: substr(md5(uniqid('', true)), 0, 6));

    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE posts SET title = ?, slug = ?, excerpt = ?, content = ?, image = ?, author = ?, published_at = ? WHERE id = ? AND category = ?',
                [$data['title'], $slug, $data['excerpt'], $data['content'], $data['image'], $data['author'], $data['published_at'], $id, $kategori]
            );
        }
        return turso_exec(
            'INSERT INTO posts (title, slug, category, excerpt, content, image, author, is_featured, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)',
            [$data['title'], $slug, $kategori, $data['excerpt'], $data['content'], $data['image'], $data['author'], $data['published_at']]
        );
    }

    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua[$kategori]),
        'category' => $kategori,
        'title' => $data['title'],
        'slug' => $slug,
        'excerpt' => $data['excerpt'],
        'content' => $data['content'],
        'image' => $data['image'],
        'author' => $data['author'],
        'is_featured' => 0,
        'published_at' => $data['published_at'],
    ];
    if ($id) {
        foreach ($semua[$kategori] as $i => $p) {
            if ((int)$p['id'] === $id) { $semua[$kategori][$i] = array_merge($p, $item); break; }
        }
    } else {
        array_unshift($semua[$kategori], $item);
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_post_hapus($kategori, $id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM posts WHERE id = ? AND category = ?', [(int)$id, $kategori]);
    }
    $semua = &konten_muat();
    $semua[$kategori] = array_values(array_filter($semua[$kategori], fn($p) => (int)$p['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== AGENDA ======================

function konten_agenda() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM agenda ORDER BY date ASC');
    }
    return konten_muat()['agenda'] ?? [];
}

function konten_agenda_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE agenda SET title = ?, date = ?, time = ?, location = ?, description = ? WHERE id = ?',
                [$data['title'], $data['date'], $data['time'], $data['location'], $data['description'], $id]
            );
        }
        return turso_exec(
            'INSERT INTO agenda (title, date, time, location, description) VALUES (?, ?, ?, ?, ?)',
            [$data['title'], $data['date'], $data['time'], $data['location'], $data['description']]
        );
    }
    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua['agenda']),
        'title' => $data['title'],
        'date' => $data['date'],
        'time' => $data['time'],
        'location' => $data['location'],
        'description' => $data['description'],
    ];
    if ($id) {
        foreach ($semua['agenda'] as $i => $a) {
            if ((int)$a['id'] === $id) { $semua['agenda'][$i] = array_merge($a, $item); break; }
        }
    } else {
        $semua['agenda'][] = $item;
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_agenda_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM agenda WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['agenda'] = array_values(array_filter($semua['agenda'], fn($a) => (int)$a['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== KEGIATAN SEKOLAH ======================

function konten_kegiatan_seed() {
    $hasil = [];
    foreach (demo_galeri() as $g) {
        if (($g['category'] ?? '') !== 'kegiatan') continue;
        $hasil[] = [
            'id' => $g['id'], 'judul' => $g['title'], 'tanggal' => '', 'lokasi' => '',
            'deskripsi' => '', 'gambar' => $g['image'], 'kategori' => 'kegiatan',
        ];
    }
    return $hasil;
}

function konten_kegiatan() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM kegiatan ORDER BY tanggal DESC, id DESC');
    }
    return konten_muat()['kegiatan'] ?? [];
}

function konten_kegiatan_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE kegiatan SET judul = ?, tanggal = ?, lokasi = ?, deskripsi = ?, gambar = ? WHERE id = ?',
                [$data['judul'], $data['tanggal'], $data['lokasi'], $data['deskripsi'], $data['gambar'], $id]
            );
        }
        return turso_exec(
            'INSERT INTO kegiatan (judul, tanggal, lokasi, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)',
            [$data['judul'], $data['tanggal'], $data['lokasi'], $data['deskripsi'], $data['gambar']]
        );
    }
    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua['kegiatan']),
        'judul' => $data['judul'],
        'tanggal' => $data['tanggal'],
        'lokasi' => $data['lokasi'],
        'deskripsi' => $data['deskripsi'],
        'gambar' => $data['gambar'],
        'kategori' => 'kegiatan',
    ];
    if ($id) {
        foreach ($semua['kegiatan'] as $i => $k) {
            if ((int)$k['id'] === $id) { $semua['kegiatan'][$i] = array_merge($k, $item); break; }
        }
    } else {
        array_unshift($semua['kegiatan'], $item);
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_kegiatan_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM kegiatan WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['kegiatan'] = array_values(array_filter($semua['kegiatan'], fn($k) => (int)$k['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== JURUSAN (KOMPETENSI KEAHLIAN) ======================

function konten_jurusan() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM jurusan ORDER BY id');
    }
    return konten_muat()['jurusan'] ?? demo_jurusan();
}

function konten_jurusan_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE jurusan SET name = ?, short_name = ?, slug = ?, icon = ?, akreditasi = ?, deskripsi = ?, detail = ?, prospek = ?, image = ? WHERE id = ?',
                [$data['name'], $data['short_name'], $data['slug'], $data['icon'], $data['akreditasi'],
                 $data['deskripsi'], $data['detail'], $data['prospek'], $data['image'], $id]
            );
        }
        return turso_exec(
            'INSERT INTO jurusan (name, short_name, slug, icon, akreditasi, deskripsi, detail, prospek, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['name'], $data['short_name'], $data['slug'], $data['icon'], $data['akreditasi'],
             $data['deskripsi'], $data['detail'], $data['prospek'], $data['image']]
        );
    }
    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua['jurusan']),
        'name' => $data['name'],
        'short_name' => $data['short_name'],
        'slug' => $data['slug'],
        'icon' => $data['icon'],
        'akreditasi' => $data['akreditasi'],
        'deskripsi' => $data['deskripsi'],
        'detail' => $data['detail'],
        'prospek' => $data['prospek'],
        'image' => $data['image'],
    ];
    if ($id) {
        foreach ($semua['jurusan'] as $i => $j) {
            if ((int)$j['id'] === $id) { $semua['jurusan'][$i] = array_merge($j, $item); break; }
        }
    } else {
        $semua['jurusan'][] = $item;
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_jurusan_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM jurusan WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['jurusan'] = array_values(array_filter($semua['jurusan'], fn($j) => (int)$j['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== GALERI (NON-KEGIATAN) ======================

function konten_galeri() {
    if (turso_enabled()) {
        return turso_query("SELECT * FROM galeri WHERE category != 'kegiatan' ORDER BY id DESC");
    }
    return konten_muat()['galeri'] ?? [];
}

function konten_galeri_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE galeri SET title = ?, image = ?, category = ? WHERE id = ? AND category != ?',
                [$data['title'], $data['image'], $data['category'], $id, 'kegiatan']
            );
        }
        return turso_exec(
            'INSERT INTO galeri (title, image, category) VALUES (?, ?, ?)',
            [$data['title'], $data['image'], $data['category']]
        );
    }
    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua['galeri']),
        'title' => $data['title'],
        'image' => $data['image'],
        'category' => $data['category'],
    ];
    if ($id) {
        foreach ($semua['galeri'] as $i => $g) {
            if ((int)$g['id'] === $id) { $semua['galeri'][$i] = array_merge($g, $item); break; }
        }
    } else {
        array_unshift($semua['galeri'], $item);
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_galeri_hapus($id) {
    if (turso_enabled()) {
        return turso_exec("DELETE FROM galeri WHERE id = ? AND category != 'kegiatan'", [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['galeri'] = array_values(array_filter($semua['galeri'], fn($g) => (int)$g['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== PRESTASI ======================

function konten_prestasi() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM prestasi ORDER BY year DESC, id DESC');
    }
    return konten_muat()['prestasi'] ?? [];
}

function konten_prestasi_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE prestasi SET title = ?, student = ?, event = ?, level = ?, year = ? WHERE id = ?',
                [$data['title'], $data['student'], $data['event'], $data['level'], (int)$data['year'], $id]
            );
        }
        return turso_exec(
            'INSERT INTO prestasi (title, student, event, level, year) VALUES (?, ?, ?, ?, ?)',
            [$data['title'], $data['student'], $data['event'], $data['level'], (int)$data['year']]
        );
    }
    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua['prestasi']),
        'title' => $data['title'],
        'student' => $data['student'],
        'event' => $data['event'],
        'level' => $data['level'],
        'year' => (int)$data['year'],
    ];
    if ($id) {
        foreach ($semua['prestasi'] as $i => $p) {
            if ((int)$p['id'] === $id) { $semua['prestasi'][$i] = array_merge($p, $item); break; }
        }
    } else {
        array_unshift($semua['prestasi'], $item);
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_prestasi_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM prestasi WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['prestasi'] = array_values(array_filter($semua['prestasi'], fn($p) => (int)$p['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== SARANA & PRASARANA ======================

function konten_sarana() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM sarana ORDER BY urutan, id');
    }
    return konten_muat()['sarana'] ?? [];
}

function konten_sarana_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE sarana SET nama = ?, ikon = ?, deskripsi = ?, urutan = ? WHERE id = ?',
                [$data['nama'], $data['ikon'], $data['deskripsi'], (int)$data['urutan'], $id]
            );
        }
        return turso_exec(
            'INSERT INTO sarana (nama, ikon, deskripsi, urutan) VALUES (?, ?, ?, ?)',
            [$data['nama'], $data['ikon'], $data['deskripsi'], (int)$data['urutan']]
        );
    }
    $semua = &konten_muat();
    $item = [
        'id' => $id ?: konten_id_baru($semua['sarana']),
        'nama' => $data['nama'],
        'ikon' => $data['ikon'],
        'deskripsi' => $data['deskripsi'],
        'urutan' => (int)$data['urutan'],
    ];
    if ($id) {
        foreach ($semua['sarana'] as $i => $s) {
            if ((int)$s['id'] === $id) { $semua['sarana'][$i] = array_merge($s, $item); break; }
        }
    } else {
        $semua['sarana'][] = $item;
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_sarana_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM sarana WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['sarana'] = array_values(array_filter($semua['sarana'], fn($s) => (int)$s['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== PENGATURAN PPDB ======================

function konten_ppdb_default() {
    return [
        'tanggal_tutup' => defined('PPDB_TANGGAL_TUTUP') ? PPDB_TANGGAL_TUTUP : '2026-12-31',
        'jam_tutup'     => defined('PPDB_JAM_TUTUP') ? PPDB_JAM_TUTUP : '23:59:59',
        'kuota'         => 360,
        'info'          => 'Gelombang 1 dibuka 12 Januari — 28 Februari ' . ((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) . '. Gratis biaya pendaftaran!',
    ];
}

function konten_ppdb() {
    return konten_pengaturan('ppdb', konten_ppdb_default());
}

function konten_ppdb_simpan($v) {
    $tanggal = trim((string)($v['tanggal_tutup'] ?? ''));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $tanggal = PPDB_TANGGAL_TUTUP;
    $jam = trim((string)($v['jam_tutup'] ?? ''));
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $jam)) $jam = PPDB_JAM_TUTUP;
    return konten_pengaturan_simpan('ppdb', [
        'tanggal_tutup' => $tanggal,
        'jam_tutup'     => $jam,
        'kuota'         => max(1, (int)($v['kuota'] ?? 360)),
        'info'          => trim((string)($v['info'] ?? '')),
    ]);
}

// ====================== JALUR & JADWAL PPDB ======================

function ppdb_pastikan_tabel() {
    static $selesai = false;
    if ($selesai || !turso_enabled()) return;
    $selesai = true;
    try {
        turso_exec("CREATE TABLE IF NOT EXISTS jenis_ppdb (
            id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT NOT NULL, ikon TEXT,
            deskripsi TEXT, syarat TEXT, biaya_mode TEXT DEFAULT 'gratis',
            biaya_nominal INTEGER DEFAULT 0, urutan INTEGER DEFAULT 0)");
        turso_exec("CREATE TABLE IF NOT EXISTS jadwal_ppdb (
            id INTEGER PRIMARY KEY AUTOINCREMENT, tahapan TEXT NOT NULL,
            mulai TEXT, selesai TEXT, urutan INTEGER DEFAULT 0)");
    } catch (Throwable $e) {
        // Tabel biasanya sudah dibuat dari schema.sql; error akan terlihat
        // pada query berikutnya bila benar-benar gagal.
    }
}

/** Query PPDB; bila tabel belum ada, buat sekali lalu ulangi. */
function ppdb_query($sql, $args = []) {
    try {
        return turso_query($sql, $args);
    } catch (Throwable $e) {
        ppdb_pastikan_tabel();
        return turso_query($sql, $args);
    }
}

/** Insert/update/delete PPDB; bila tabel belum ada, buat sekali lalu ulangi. */
function ppdb_exec($sql, $args = []) {
    try {
        return turso_exec($sql, $args);
    } catch (Throwable $e) {
        ppdb_pastikan_tabel();
        return turso_exec($sql, $args);
    }
}

function ppdb_jenis_default() {
    return [
        [
            'id' => 1, 'nama' => 'Prestasi', 'ikon' => '🏆',
            'deskripsi' => 'Bagi calon siswa berprestasi akademik maupun non-akademik (olahraga, seni, keagamaan) minimal tingkat kota/kabupaten.',
            'syarat' => "Piagam/sertifikat prestasi minimal tingkat kota/kabupaten\nFotokopi rapor semester 1-5 dengan rata-rata minimal 85\nSurat keterangan peringkat 10 besar dari sekolah asal\nIjazah SMP/MTs atau Surat Keterangan Lulus (SKL)\nFotokopi Kartu Keluarga (KK)\nPas foto berwarna 3x4 sebanyak 4 lembar",
            'biaya_mode' => 'gratis', 'biaya_nominal' => 0, 'urutan' => 1,
        ],
        [
            'id' => 2, 'nama' => 'Reguler', 'ikon' => '📋',
            'deskripsi' => 'Jalur utama dengan seleksi tes potensi akademik dan wawancara. Terbuka untuk seluruh lulusan SMP/MTs.',
            'syarat' => "Ijazah SMP/MTs atau Surat Keterangan Lulus (SKL) asli\nFotokopi Kartu Keluarga (KK)\nFotokopi akta kelahiran\nPas foto berwarna 3x4 sebanyak 4 lembar\nMengikuti tes potensi akademik\nMengikuti wawancara",
            'biaya_mode' => 'gratis', 'biaya_nominal' => 0, 'urutan' => 2,
        ],
        [
            'id' => 3, 'nama' => 'Afirmasi', 'ikon' => '🤝',
            'deskripsi' => 'Bagi calon siswa dari keluarga kurang mampu (pemegang KIP/PKH) dan penyandang disabilitas.',
            'syarat' => "Fotokopi KIP/PKH atau surat keterangan tidak mampu\nFotokopi Kartu Keluarga (KK)\nIjazah SMP/MTs atau Surat Keterangan Lulus (SKL)\nPas foto berwarna 3x4 sebanyak 4 lembar\nVerifikasi berkas oleh panitia PPDB\nWawancara orang tua/wali",
            'biaya_mode' => 'gratis', 'biaya_nominal' => 0, 'urutan' => 3,
        ],
    ];
}

function ppdb_jadwal_default() {
    return [
        ['id' => 1, 'tahapan' => 'Pendaftaran Gelombang 1 (online)', 'mulai' => '2027-01-12', 'selesai' => '2027-02-28', 'urutan' => 1],
        ['id' => 2, 'tahapan' => 'Verifikasi berkas', 'mulai' => '2027-01-13', 'selesai' => '2027-03-01', 'urutan' => 2],
        ['id' => 3, 'tahapan' => 'Tes potensi akademik', 'mulai' => '2027-03-07', 'selesai' => '2027-03-07', 'urutan' => 3],
        ['id' => 4, 'tahapan' => 'Wawancara', 'mulai' => '2027-03-08', 'selesai' => '2027-03-09', 'urutan' => 4],
        ['id' => 5, 'tahapan' => 'Pengumuman hasil', 'mulai' => '2027-03-14', 'selesai' => '2027-03-14', 'urutan' => 5],
        ['id' => 6, 'tahapan' => 'Daftar ulang', 'mulai' => '2027-03-15', 'selesai' => '2027-03-20', 'urutan' => 6],
    ];
}

/** Daftar jalur PPDB. */
function konten_jenis_ppdb() {
    if (turso_enabled()) {
        return ppdb_query('SELECT * FROM jenis_ppdb ORDER BY urutan, id');
    }
    return konten_muat()['jenis_ppdb'] ?? ppdb_jenis_default();
}

function konten_jenis_ppdb_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    $mode = (($data['biaya_mode'] ?? 'gratis') === 'nominal') ? 'nominal' : 'gratis';
    $item = [
        'nama'          => trim((string)($data['nama'] ?? '')),
        'ikon'          => trim((string)($data['ikon'] ?? '')),
        'deskripsi'     => trim((string)($data['deskripsi'] ?? '')),
        'syarat'        => trim((string)($data['syarat'] ?? '')),
        'biaya_mode'    => $mode,
        'biaya_nominal' => $mode === 'nominal' ? max(0, (int)($data['biaya_nominal'] ?? 0)) : 0,
        'urutan'        => (int)($data['urutan'] ?? 0),
    ];

    if (turso_enabled()) {
        if ($id) {
            return ppdb_exec(
                'UPDATE jenis_ppdb SET nama = ?, ikon = ?, deskripsi = ?, syarat = ?, biaya_mode = ?, biaya_nominal = ?, urutan = ? WHERE id = ?',
                [$item['nama'], $item['ikon'], $item['deskripsi'], $item['syarat'], $item['biaya_mode'], $item['biaya_nominal'], $item['urutan'], $id]
            );
        }
        return ppdb_exec(
            'INSERT INTO jenis_ppdb (nama, ikon, deskripsi, syarat, biaya_mode, biaya_nominal, urutan) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$item['nama'], $item['ikon'], $item['deskripsi'], $item['syarat'], $item['biaya_mode'], $item['biaya_nominal'], $item['urutan']]
        );
    }

    $semua = &konten_muat();
    if (!isset($semua['jenis_ppdb'])) $semua['jenis_ppdb'] = [];
    if ($id) {
        foreach ($semua['jenis_ppdb'] as $i => $j) {
            if ((int)$j['id'] === $id) { $semua['jenis_ppdb'][$i] = array_merge($j, $item, ['id' => $id]); break; }
        }
    } else {
        $item['id'] = konten_id_baru($semua['jenis_ppdb']);
        $semua['jenis_ppdb'][] = $item;
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_jenis_ppdb_hapus($id) {
    if (turso_enabled()) {
        return ppdb_exec('DELETE FROM jenis_ppdb WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['jenis_ppdb'] = array_values(array_filter($semua['jenis_ppdb'] ?? [], fn($j) => (int)$j['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

/** Daftar tahapan/jadwal PPDB. */
function konten_jadwal_ppdb() {
    if (turso_enabled()) {
        return ppdb_query('SELECT * FROM jadwal_ppdb ORDER BY urutan, id');
    }
    return konten_muat()['jadwal_ppdb'] ?? ppdb_jadwal_default();
}

function konten_jadwal_ppdb_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    $item = [
        'tahapan' => trim((string)($data['tahapan'] ?? '')),
        'mulai'   => trim((string)($data['mulai'] ?? '')),
        'selesai' => trim((string)($data['selesai'] ?? '')),
        'urutan'  => (int)($data['urutan'] ?? 0),
    ];

    if (turso_enabled()) {
        if ($id) {
            return ppdb_exec(
                'UPDATE jadwal_ppdb SET tahapan = ?, mulai = ?, selesai = ?, urutan = ? WHERE id = ?',
                [$item['tahapan'], $item['mulai'], $item['selesai'], $item['urutan'], $id]
            );
        }
        return ppdb_exec(
            'INSERT INTO jadwal_ppdb (tahapan, mulai, selesai, urutan) VALUES (?, ?, ?, ?)',
            [$item['tahapan'], $item['mulai'], $item['selesai'], $item['urutan']]
        );
    }

    $semua = &konten_muat();
    if (!isset($semua['jadwal_ppdb'])) $semua['jadwal_ppdb'] = [];
    if ($id) {
        foreach ($semua['jadwal_ppdb'] as $i => $j) {
            if ((int)$j['id'] === $id) { $semua['jadwal_ppdb'][$i] = array_merge($j, $item, ['id' => $id]); break; }
        }
    } else {
        $item['id'] = konten_id_baru($semua['jadwal_ppdb']);
        $semua['jadwal_ppdb'][] = $item;
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_jadwal_ppdb_hapus($id) {
    if (turso_enabled()) {
        return ppdb_exec('DELETE FROM jadwal_ppdb WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['jadwal_ppdb'] = array_values(array_filter($semua['jadwal_ppdb'] ?? [], fn($j) => (int)$j['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

// ====================== DATA SEKOLAH ======================

function sekolah_default_data() {
    $sosmed = [];
    foreach ([
        ['Instagram', defined('SOCIAL_IG') ? SOCIAL_IG : '', 'instagram'],
        ['YouTube', defined('SOCIAL_YT') ? SOCIAL_YT : '', 'youtube'],
        ['Facebook', defined('SOCIAL_FB') ? SOCIAL_FB : '', 'facebook'],
        ['TikTok', defined('SOCIAL_TIKTOK') ? SOCIAL_TIKTOK : '', 'tiktok'],
    ] as $s) {
        if ($s[1] !== '') $sosmed[] = ['nama' => $s[0], 'url' => $s[1], 'ikon' => $s[2]];
    }
    return [
        'nama'       => SITE_NAME,
        'alamat'     => SITE_ALAMAT,
        'provinsi'   => 'Jawa Timur',
        'kota_kab'   => 'Kota Malang',
        'kecamatan'  => 'Lowokwaru',
        'kelurahan'  => '',
        'telepon'    => SITE_TELP,
        'email'      => SITE_EMAIL,
        'latitude'   => defined('SITE_LATITUDE') ? SITE_LATITUDE : '',
        'longitude'  => defined('SITE_LONGITUDE') ? SITE_LONGITUDE : '',
        'maps_url'   => defined('SITE_MAPS_URL') ? SITE_MAPS_URL : '',
        'maps_embed' => defined('SITE_MAPS_EMBED') ? SITE_MAPS_EMBED : '',
        'logo'       => asset('img/logo.svg'),
        'favicon'    => asset('img/logo.svg'),
        'sosmed'     => $sosmed,
    ];
}

function sekolah_pastikan_tabel() {
    static $selesai = false;
    if ($selesai || !turso_enabled()) return;
    $selesai = true;
    try {
        turso_exec("CREATE TABLE IF NOT EXISTS sekolah (
            id INTEGER PRIMARY KEY, nama TEXT, alamat TEXT, provinsi TEXT, kota_kab TEXT, kecamatan TEXT, kelurahan TEXT, telepon TEXT, email TEXT,
            latitude TEXT, longitude TEXT, maps_url TEXT, maps_embed TEXT,
            logo TEXT, favicon TEXT, sosmed TEXT DEFAULT '[]', updated_at TEXT)");
        try { turso_exec('ALTER TABLE sekolah ADD COLUMN logo TEXT'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE sekolah ADD COLUMN favicon TEXT'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE sekolah ADD COLUMN provinsi TEXT'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE sekolah ADD COLUMN kota_kab TEXT'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE sekolah ADD COLUMN kecamatan TEXT'); } catch (Throwable $e) {}
        try { turso_exec('ALTER TABLE sekolah ADD COLUMN kelurahan TEXT'); } catch (Throwable $e) {}
    } catch (Throwable $e) {
        // Diabaikan; query berikutnya akan melaporkan error bila tabel benar-benar gagal dibuat.
    }
}

/** Query data sekolah; bila tabel belum ada, buat sekali lalu ulangi. */
function sekolah_query($sql, $args = []) {
    try {
        return turso_query($sql, $args);
    } catch (Throwable $e) {
        sekolah_pastikan_tabel();
        return turso_query($sql, $args);
    }
}

/** Simpan data sekolah; bila tabel belum ada, buat sekali lalu ulangi. */
function sekolah_exec($sql, $args = []) {
    try {
        return turso_exec($sql, $args);
    } catch (Throwable $e) {
        sekolah_pastikan_tabel();
        return turso_exec($sql, $args);
    }
}

function sekolah_normal_sosmed($list) {
    if (is_string($list)) {
        $decoded = json_decode($list, true);
        $list = is_array($decoded) ? $decoded : [];
    }
    $hasil = [];
    foreach ((array)$list as $s) {
        if (is_string($s)) $s = ['nama' => $s, 'url' => $s];
        $nama = trim((string)($s['nama'] ?? ''));
        $url  = trim((string)($s['url'] ?? ''));
        if ($nama === '' && $url === '') continue;
        if ($nama === '') $nama = $url;
        $hasil[] = [
            'nama' => $nama,
            'url'  => $url,
            'ikon' => trim((string)($s['ikon'] ?? 'website')) ?: 'website',
        ];
    }
    return $hasil;
}

/** Data identitas sekolah. Diisi dari database; bila belum ada, memakai nilai config.php. */
function sekolah_info($refresh = false) {
    if ($refresh || !isset($GLOBALS['sekolah_info_cache'])) {
        $info = null;
        if (turso_enabled()) {
            $rows = sekolah_query('SELECT * FROM sekolah WHERE id = 1');
            if ($rows) {
                $info = $rows[0];
                $info['logo'] = $info['logo'] ?? asset('img/logo.svg');
                $info['favicon'] = $info['favicon'] ?? asset('img/logo.svg');
                $info['provinsi'] = $info['provinsi'] ?? '';
                $info['kota_kab'] = $info['kota_kab'] ?? '';
                $info['kecamatan'] = $info['kecamatan'] ?? '';
                $info['kelurahan'] = $info['kelurahan'] ?? '';
                $info['sosmed'] = sekolah_normal_sosmed($info['sosmed'] ?? '[]');
            } else {
                $info = sekolah_default_data();
                try {
                    sekolah_exec(
                        'INSERT OR REPLACE INTO sekolah (id, nama, alamat, provinsi, kota_kab, kecamatan, kelurahan, telepon, email, latitude, longitude, maps_url, maps_embed, logo, favicon, sosmed, updated_at) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [$info['nama'], $info['alamat'], $info['provinsi'], $info['kota_kab'], $info['kecamatan'], $info['kelurahan'], $info['telepon'], $info['email'], $info['latitude'],
                         $info['longitude'], $info['maps_url'], $info['maps_embed'],
                         $info['logo'], $info['favicon'], json_encode($info['sosmed'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                         date('Y-m-d H:i:s')]
                    );
                } catch (Throwable $e) { /* tetap tampilkan nilai bawaan */ }
            }
        } else {
            $d = &konten_muat();
            if (isset($d['sekolah']) && is_array($d['sekolah'])) {
                $info = $d['sekolah'];
                $info['sosmed'] = sekolah_normal_sosmed($info['sosmed'] ?? []);
                $info['provinsi'] = $info['provinsi'] ?? '';
                $info['kota_kab'] = $info['kota_kab'] ?? '';
                $info['kecamatan'] = $info['kecamatan'] ?? '';
                $info['kelurahan'] = $info['kelurahan'] ?? '';
            } else {
                $info = sekolah_default_data();
                $d['sekolah'] = $info;
                konten_simpan($d);
            }
        }
        $GLOBALS['sekolah_info_cache'] = $info;
    }
    return $GLOBALS['sekolah_info_cache'];
}

function sekolah_simpan($data) {
    $info = [
        'nama'       => trim((string)($data['nama'] ?? '')),
        'alamat'     => trim((string)($data['alamat'] ?? '')),
        'provinsi'   => trim((string)($data['provinsi'] ?? '')),
        'kota_kab'   => trim((string)($data['kota_kab'] ?? '')),
        'kecamatan'  => trim((string)($data['kecamatan'] ?? '')),
        'kelurahan'  => trim((string)($data['kelurahan'] ?? '')),
        'telepon'    => trim((string)($data['telepon'] ?? '')),
        'email'      => trim((string)($data['email'] ?? '')),
        'latitude'   => trim((string)($data['latitude'] ?? '')),
        'longitude'  => trim((string)($data['longitude'] ?? '')),
        'maps_url'   => trim((string)($data['maps_url'] ?? '')),
        'maps_embed' => trim((string)($data['maps_embed'] ?? '')),
        'logo'       => trim((string)($data['logo'] ?? asset('img/logo.svg'))),
        'favicon'    => trim((string)($data['favicon'] ?? asset('img/logo.svg'))),
        'sosmed'     => sekolah_normal_sosmed($data['sosmed'] ?? []),
    ];

    if (turso_enabled()) {
        $hasil = sekolah_exec(
            'INSERT OR REPLACE INTO sekolah (id, nama, alamat, provinsi, kota_kab, kecamatan, kelurahan, telepon, email, latitude, longitude, maps_url, maps_embed, logo, favicon, sosmed, updated_at) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$info['nama'], $info['alamat'], $info['provinsi'], $info['kota_kab'], $info['kecamatan'], $info['kelurahan'], $info['telepon'], $info['email'], $info['latitude'],
             $info['longitude'], $info['maps_url'], $info['maps_embed'],
             $info['logo'], $info['favicon'], json_encode($info['sosmed'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
             date('Y-m-d H:i:s')]
        );
    } else {
        $d = &konten_muat();
        $d['sekolah'] = $info;
        konten_simpan($d);
        $hasil = ['affected' => 1];
    }

    unset($GLOBALS['sekolah_info_cache']);
    return $hasil;
}

function sekolah_maps_url($info = null) {
    $info = $info ?: sekolah_info();
    if (!empty($info['maps_url'])) return $info['maps_url'];
    $lat = trim((string)($info['latitude'] ?? ''));
    $lng = trim((string)($info['longitude'] ?? ''));
    if ($lat !== '' || $lng !== '') {
        return 'https://www.google.com/maps?q=' . rawurlencode(trim($lat . ',' . $lng, ','));
    }
    $alamatLengkap = sekolah_alamat_lengkap($info);
    if ($alamatLengkap !== '') {
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamatLengkap);
    }
    return defined('SITE_MAPS_URL') ? SITE_MAPS_URL : '';
}

function sekolah_maps_embed($info = null) {
    $info = $info ?: sekolah_info();
    if (!empty($info['maps_embed'])) return $info['maps_embed'];
    $lat = trim((string)($info['latitude'] ?? ''));
    $lng = trim((string)($info['longitude'] ?? ''));
    $q = ($lat !== '' || $lng !== '') ? trim($lat . ',' . $lng, ',') : sekolah_alamat_lengkap($info);
    if ($q === '') return '';
    return 'https://www.google.com/maps?q=' . rawurlencode($q) . '&output=embed';
}

function sekolah_alamat_lengkap($info = null) {
    $info = $info ?: sekolah_info();
    return implode(', ', array_filter([
        trim((string)($info['alamat'] ?? '')),
        trim((string)($info['kelurahan'] ?? '')),
        trim((string)($info['kecamatan'] ?? '')),
        trim((string)($info['kota_kab'] ?? '')),
        trim((string)($info['provinsi'] ?? '')),
    ]));
}

// ====================== PENGATURAN (VISI MISI, PROFIL, SAMBUTAN) ======================

function konten_pengaturan($kunci, $default) {
    if (turso_enabled()) {
        $rows = turso_query('SELECT nilai FROM pengaturan WHERE kunci = ?', [$kunci]);
        if ($rows) {
            $v = json_decode((string)$rows[0]['nilai'], true);
            if (is_array($v)) return $v;
        }
        return $default;
    }
    return konten_muat()[$kunci] ?? $default;
}

function konten_pengaturan_simpan($kunci, $nilai) {
    if (turso_enabled()) {
        turso_exec('DELETE FROM pengaturan WHERE kunci = ?', [$kunci]);
        return turso_exec('INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?)', [$kunci, json_encode($nilai, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }
    $d = &konten_muat();
    $d[$kunci] = $nilai;
    konten_simpan($d);
    return ['affected' => 1];
}

// ===== Konfigurasi API eksternal =====

function konten_api_eksternal() {
    return konten_pengaturan('api_eksternal', []);
}

function konten_api_eksternal_simpan($list) {
    return konten_pengaturan_simpan('api_eksternal', array_values($list));
}

// ====================== MITRA INDUSTRI ======================

function konten_mitra() {
    if (turso_enabled()) {
        return turso_query('SELECT * FROM partners ORDER BY urutan, id');
    }
    return konten_muat()['mitra'] ?? [];
}

function konten_mitra_simpan($data, $id = null) {
    $id = $id ? (int)$id : null;
    if (turso_enabled()) {
        if ($id) {
            return turso_exec(
                'UPDATE partners SET nama = ?, logo = ?, website = ?, urutan = ? WHERE id = ?',
                [$data['nama'], $data['logo'], $data['website'], (int)$data['urutan'], $id]
            );
        }
        return turso_exec(
            'INSERT INTO partners (nama, logo, website, urutan) VALUES (?, ?, ?, ?)',
            [$data['nama'], $data['logo'], $data['website'], (int)$data['urutan']]
        );
    }
    $semua = &konten_muat();
    if (!isset($semua['mitra'])) $semua['mitra'] = [];
    $item = [
        'id' => $id ?: konten_id_baru($semua['mitra']),
        'nama' => $data['nama'],
        'logo' => $data['logo'],
        'website' => $data['website'],
        'urutan' => (int)$data['urutan'],
    ];
    if ($id) {
        foreach ($semua['mitra'] as $i => $m) {
            if ((int)$m['id'] === $id) { $semua['mitra'][$i] = array_merge($m, $item); break; }
        }
    } else {
        $semua['mitra'][] = $item;
    }
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_mitra_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM partners WHERE id = ?', [(int)$id]);
    }
    $semua = &konten_muat();
    $semua['mitra'] = array_values(array_filter($semua['mitra'] ?? [], fn($m) => (int)$m['id'] !== (int)$id));
    konten_simpan($semua);
    return ['affected' => 1];
}

function konten_visi_misi() {
    return konten_pengaturan('visi_misi', konten_visi_misi_default());
}

function konten_visi_misi_simpan($v) {
    $misi = array_values(array_filter(array_map('trim', (array)($v['misi'] ?? [])), fn($m) => $m !== ''));
    return konten_pengaturan_simpan('visi_misi', ['visi' => trim((string)$v['visi']), 'misi' => $misi]);
}

function konten_profil() {
    return konten_pengaturan('profil', konten_profil_default());
}

function konten_profil_simpan($v) {
    $sejarah = [];
    foreach ((array)($v['sejarah'] ?? []) as $s) {
        $s = (array)$s;
        if (trim($s['judul'] ?? '') === '') continue;
        $sejarah[] = [
            'tahun' => trim($s['tahun'] ?? ''),
            'judul' => trim($s['judul']),
            'deskripsi' => trim($s['deskripsi'] ?? ''),
        ];
    }
    return konten_pengaturan_simpan('profil', ['tentang' => trim((string)$v['tentang']), 'sejarah' => $sejarah]);
}

function konten_sambutan() {
    return konten_pengaturan('sambutan', konten_sambutan_default());
}

function konten_sambutan_simpan($v) {
    return konten_pengaturan_simpan('sambutan', [
        'nama' => trim((string)($v['nama'] ?? '')),
        'jabatan' => trim((string)($v['jabatan'] ?? '')),
        'foto' => trim((string)($v['foto'] ?? '')),
        'salam_pembuka' => trim((string)($v['salam_pembuka'] ?? '')),
        'isi' => trim((string)($v['isi'] ?? '')),
        'salam_penutup' => trim((string)($v['salam_penutup'] ?? '')),
    ]);
}

// ====================== NILAI BAWAAN ======================

function konten_visi_misi_default() {
    return [
        'visi' => 'Menjadi sekolah menengah kejuruan unggul yang menghasilkan lulusan terampil, berkarakter, berdaya saing global, dan berjiwa wirausaha pada tahun 2030.',
        'misi' => [
            'Menyelenggarakan pembelajaran berbasis industri yang selaras dengan kebutuhan dunia kerja.',
            'Mengembangkan kompetensi siswa melalui praktik, sertifikasi, dan kewirausahaan.',
            'Menanamkan nilai-nilai karakter, kejujuran, dan kedisiplinan melalui pembiasaan.',
            'Membangun kemitraan strategis dengan industri, perguruan tinggi, dan masyarakat.',
            'Mengembangkan budaya mutu, inovasi, dan layanan pendidikan yang profesional.',
        ],
    ];
}

function konten_profil_default() {
    return [
        'tentang' => 'SMK Cendekia Nusantara adalah sekolah menengah kejuruan unggulan di Kota Malang dengan 6 kompetensi keahlian berstandar industri. Kami memadukan pembelajaran teori, praktik di bengkel/laboratorium modern, serta praktik kerja lapangan di perusahaan mitra.',
        'sejarah' => [
            ['tahun' => '1998', 'judul' => 'Berdirinya Sekolah', 'deskripsi' => 'SMK Cendekia Nusantara resmi berdiri dengan 2 kompetensi keahlian awal: Teknik Komputer dan Jaringan serta Akuntansi, dengan jumlah siswa perdana 120 orang.'],
            ['tahun' => '2005', 'judul' => 'Penambahan Kompetensi Keahlian', 'deskripsi' => 'Dibuka kompetensi keahlian Rekayasa Perangkat Lunak dan Teknik Kendaraan Ringan Otomotif seiring meningkatnya kebutuhan industri.'],
            ['tahun' => '2013', 'judul' => 'Akreditasi A', 'deskripsi' => 'Seluruh kompetensi keahlian berhasil meraih akreditasi A dari Badan Akreditasi Nasional Sekolah/Madrasah (BAN-S/M).'],
            ['tahun' => '2018', 'judul' => 'SMK Rujukan Nasional', 'deskripsi' => 'Ditetapkan sebagai SMK Rujukan Nasional oleh Direktorat PSMK, Kementerian Pendidikan dan Kebudayaan.'],
            ['tahun' => '2023', 'judul' => 'Teaching Factory & Sertifikasi LSP', 'deskripsi' => 'Meresmikan gedung teaching factory dan menjadi Tempat Uji Kompetensi (TUK) resmi LSP P1 untuk sertifikasi kompetensi siswa.'],
            ['tahun' => '2026', 'judul' => 'Menuju Sekolah Bertaraf Internasional', 'deskripsi' => 'Menjalin kerja sama dengan sekolah vokasi di 5 negara dan memperluas program magang industri ke luar negeri.'],
        ],
    ];
}

function konten_sambutan_default() {
    return [
        'nama' => 'Drs. Bambang Suryadi, M.Pd.',
        'jabatan' => 'Kepala Sekolah',
        'foto' => 'kepsek.jpg',
        'salam_pembuka' => "Assalamu'alaikum Warahmatullahi Wabarakatuh",
        'isi' => '<p>Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat dan karunia-Nya. Selamat datang di website resmi SMK Cendekia Nusantara. Website ini kami hadirkan sebagai media informasi dan komunikasi antara sekolah, siswa, orang tua, serta masyarakat luas.</p><p>Sebagai sekolah menengah kejuruan, kami berkomitmen mencetak lulusan yang tidak hanya cerdas secara akademik, tetapi juga terampil, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan. Melalui kurikulum yang selaras dengan kebutuhan industri, pembelajaran berbasis proyek, serta penguatan pendidikan karakter, kami optimis dapat mewujudkan generasi emas Indonesia.</p><p>Kami mengundang putra-putri terbaik bangsa untuk bergabung bersama kami. Mari bersama-sama membangun masa depan yang lebih baik melalui pendidikan vokasi yang bermutu.</p>',
        'salam_penutup' => "Wassalamu'alaikum Warahmatullahi Wabarakatuh.",
    ];
}

// ====================== PENGISI KONTEN ACAK ======================

/**
 * Mengganti seluruh konten (berita, pengumuman, kegiatan, agenda,
 * visi misi, profil, sambutan) dengan data acak yang masuk akal.
 */
function konten_isi_acak() {
    $ambil = fn($arr) => $arr[array_rand($arr)];
    $ambilN = function ($arr, $n) { $c = $arr; shuffle($c); return array_slice($c, 0, $n); };

    $gambar = ['hero-campus.jpg', 'gedung.jpg', 'lab-komputer.jpg', 'bengkel.jpg', 'multimedia.jpg', 'kunjungan.jpg', 'robotik.jpg', 'pramuka.jpg', 'kepsek.jpg'];
    $jur = ['RPL', 'TKJ', 'DKV', 'TKRO', 'TBSM', 'AKL'];
    $kelas = ['X', 'XI', 'XII'];
    $tingkat = ['Kota Malang', 'Provinsi Jawa Timur', 'Nasional'];
    $mitra = ['PT Astra Daihatsu Motor', 'PT Telkom Indonesia', 'PT PLN (Persero)', 'Bank BRI', 'PT Yamaha Indonesia', 'Indomaret Group', 'AXIOO Class Program', 'Google Indonesia'];
    $pelatihan = ['Kewirausahaan Digital', 'Desain Grafis', 'Robotik dan IoT', 'Jaringan Komputer', 'Fotografi Produk', 'Public Speaking', 'Servis Sepeda Motor', 'Akuntansi Komputer'];

    $paragrafBank = [
        'Kegiatan ini berlangsung lancar dan mendapat apresiasi dari seluruh peserta serta guru pembimbing.',
        'Kepala sekolah menyampaikan rasa bangga atas capaian ini dan berharap menjadi motivasi bagi siswa lainnya.',
        'Para peserta mengaku mendapatkan banyak pengalaman berharga selama mengikuti kegiatan.',
        'Persiapan dilakukan secara intensif selama beberapa pekan dengan bimbingan para guru.',
        'Sekolah berkomitmen terus mendukung pengembangan minat dan bakat seluruh siswa.',
        'Kegiatan ini merupakan bagian dari program unggulan sekolah dalam mencetak lulusan yang terampil dan berkarakter.',
        'Antusiasme terlihat dari banyaknya siswa yang berpartisipasi aktif dari awal hingga akhir acara.',
        'Dukungan orang tua dan komite sekolah turut menyukseskan jalannya kegiatan ini.',
        'Hasil kegiatan ini akan ditindaklanjuti dengan program pembinaan berkelanjutan.',
        'Seluruh peserta diharapkan dapat menerapkan ilmu yang diperoleh dalam kehidupan sehari-hari.',
        'Dokumentasi lengkap kegiatan dapat dilihat pada galeri website sekolah.',
        'Kerja sama yang baik antara siswa, guru, dan pihak terkait menjadi kunci keberhasilan acara ini.',
    ];
    $pembukaBank = [
        'Kegiatan ini diselenggarakan di lingkungan sekolah dan diikuti oleh seluruh siswa serta dewan guru dengan penuh semangat.',
        'Acara ini berlangsung meriah dan mendapat sambutan hangat dari seluruh warga sekolah.',
        'Kegiatan yang berlangsung sejak pagi ini diikuti ratusan siswa dari berbagai jurusan.',
        'Acara ini merupakan agenda rutin sekolah yang selalu dinanti oleh para siswa.',
    ];

    $subjekList = [
        'Siswa ' . $ambil($jur), 'Tim ' . $ambil($jur), 'Siswa Kelas ' . $ambil($kelas),
        'Tim Robotik Sekolah', 'Kontingen Pramuka', 'Tim Futsal Sekolah', 'OSIS Sekolah',
        'Siswa ' . $ambil($jur),
    ];
    $predikatList = ['Raih Juara %d', 'Berhasil Lolos ke', 'Menangkan', 'Ikuti', 'Selenggarakan', 'Gelar', 'Torehkan Prestasi di', 'Sukses Ikuti', 'Raih Penghargaan di'];
    $objekList = [
        'LKS Web Technologies', 'Kompetisi Robotik Line Follower', 'Festival Film Pelajar',
        'Olimpiade Matematika SMK', 'Lomba Desain Grafis Nasional', 'Olimpiade Akuntansi',
        'Lomba Cerdas Cermat', 'Turnamen E-Sport Pelajar', 'Lomba Debat Bahasa Indonesia',
        'Tingkat ' . $ambil($tingkat), 'Workshop ' . $ambil($pelatihan),
        'Sertifikasi Kompetensi ' . $ambil($pelatihan), 'Pentas Seni dan Gelar Karya',
        'Bazar Kewirausahaan Sekolah', 'Pekan Olahraga antar Kelas', 'Kegiatan Donor Darah PMR',
    ];

    // ===== BERITA (12) =====
    $beritaBaru = [];
    for ($i = 0; $i < 12; $i++) {
        $judul = $ambil($subjekList) . ' ' . sprintf($ambil($predikatList), rand(1, 3)) . ' ' . $ambil($objekList);
        $pembuka = $ambil($pembukaBank);
        $paras = $ambilN($paragrafBank, 3);
        $ts = time() - rand(1, 60) * 86400 - rand(0, 86400);
        $beritaBaru[] = [
            'title' => $judul,
            'excerpt' => cuplikan($pembuka, 150),
            'content' => '<p>' . $pembuka . '</p><p>' . implode('</p><p>', $paras) . '</p>',
            'image' => $ambil($gambar),
            'author' => 'Humas ' . SITE_SHORT,
            'published_at' => date('Y-m-d H:i:s', $ts),
        ];
    }
    shuffle($beritaBaru);

    // ===== PENGUMUMAN (8) =====
    $objekPeng = ['Ujian Akhir Semester', 'Praktik Kerja Lapangan', 'Kegiatan Ekstrakurikuler', 'Pembagian Rapor', 'Penerimaan Beasiswa', 'Lomba Kompetensi Siswa', 'Peringatan Hari Besar', 'Pentas Seni dan Gelar Karya', 'Tes Seleksi Olimpiade', 'Program Magang Industri'];
    $semester = ['Ganjil', 'Genap'];
    $judulPeng = [
        'Jadwal %s Semester %s Tahun Ajaran %s',
        'Pendaftaran %s Dibuka Mulai %s',
        'Pengumuman Penerima %s Semester %s',
        'Pendataan %s untuk Siswa Kelas %s',
        'Libur Semester %s dan Hari Efektif Semester %s',
        'Perubahan Jadwal %s Semester %s',
        'Hasil Seleksi %s Telah Diumumkan',
        'Informasi %s untuk Seluruh Warga Sekolah',
    ];
    $pengBaru = [];
    for ($i = 0; $i < 8; $i++) {
        $judul = sprintf(
            $ambil($judulPeng),
            $ambil($objekPeng), $ambil($semester), SITE_TAHUN_AJARAN,
            '12 Januari 2027', $ambil($kelas), $ambil($semester)
        );
        $ts = time() - rand(1, 30) * 86400 - rand(0, 86400);
        $pengBaru[] = [
            'title' => $judul,
            'excerpt' => 'Diberitahukan kepada seluruh siswa dan orang tua/wali agar memperhatikan informasi berikut dengan saksama.',
            'content' => '<p>Diberitahukan kepada seluruh siswa dan orang tua/wali ' . SITE_NAME . ' terkait hal berikut.</p><ul><li>Kegiatan: ' . $judul . '</li><li>Informasi lengkap: papan pengumuman sekolah dan website resmi</li><li>Narahubung: wali kelas masing-masing</li></ul><p>' . $ambil($paragrafBank) . '</p><p>Demikian pengumuman ini disampaikan. Atas perhatian dan kerja samanya kami ucapkan terima kasih.</p>',
            'image' => '',
            'author' => $ambil(['Panitia Kegiatan', 'Waka Kurikulum', 'Bagian Kesiswaan', 'Bursa Kerja Khusus (BKK)']),
            'published_at' => date('Y-m-d H:i:s', $ts),
        ];
    }
    shuffle($pengBaru);

    // ===== AGENDA (8) =====
    $judulAgenda = ['Ujian Akhir Semester', 'Pembagian Rapor', 'Sosialisasi PKL', 'Pentas Seni dan Gelar Karya', 'Rapat Orang Tua Siswa', 'Class Meeting', 'Upacara Hari Besar', 'Workshop Kewirausahaan', 'Gelar Karya P5', 'Tes Seleksi Ekstrakurikuler', 'Donor Darah PMR', 'Jalan Sehat Keluarga Sekolah'];
    $waktuAgenda = ['07.00 WIB', '07.30 WIB', '08.00 WIB', '08.30 WIB', '09.00 WIB', '10.00 WIB', '13.00 WIB', '14.30 WIB'];
    $lokasiAgenda = ['Aula Sekolah', 'Lapangan Utama', 'Ruang Kelas Masing-masing', 'Laboratorium Komputer', 'Bengkel Otomotif', 'Online', 'Perpustakaan', 'Masjid Sekolah', 'Studio DKV'];
    $ketAgenda = ['Seluruh siswa wajib hadir tepat waktu.', 'Orang tua/wali diharapkan hadir.', 'Informasi lebih lanjut hubungi wali kelas.', 'Siswa wajib mengenakan seragam lengkap.', 'Peserta diminta hadir 15 menit sebelum acara dimulai.', 'Kegiatan ini wajib diikuti seluruh siswa.'];
    $agendaBaru = [];
    foreach ($ambilN($judulAgenda, 8) as $ja) {
        $agendaBaru[] = [
            'title' => $ja,
            'date' => date('Y-m-d', time() + rand(2, 60) * 86400),
            'time' => $ambil($waktuAgenda),
            'location' => $ambil($lokasiAgenda),
            'description' => $ambil($ketAgenda),
        ];
    }
    shuffle($agendaBaru);

    // ===== KEGIATAN (9) =====
    $judulKegiatan = ['Kunjungan Industri', 'Praktik Kerja Lapangan', 'Workshop Desain', 'Latihan Dasar Pramuka', 'Class Meeting', 'Bazar Kewirausahaan', 'Peringatan Hari Guru', 'Lomba Kebersihan Kelas', 'Pelatihan Robotik', 'Study Tour Edukasi', 'Pentas Seni Akhir Tahun', 'Kegiatan Bakti Sosial'];
    $lokasiKegiatan = ['Aula Sekolah', 'Lapangan Utama', 'Laboratorium Komputer', 'Bengkel Otomotif', 'Studio DKV', 'Perpustakaan Sekolah', 'Masjid Sekolah', 'Gedung Serbaguna'];
    $ketKegiatan = ['Kegiatan diikuti siswa dari berbagai jurusan dengan penuh antusias.', 'Acara berlangsung meriah dan mendapat apresiasi dari warga sekolah.', 'Kegiatan ini menjadi ajang mengasah keterampilan dan kreativitas siswa.', 'Seluruh peserta mengikuti rangkaian acara dari awal hingga akhir.', 'Kegiatan ditutup dengan penampilan terbaik dari para siswa.'];
    $kegiatanBaru = [];
    foreach ($ambilN($judulKegiatan, 9) as $jk) {
        $kegiatanBaru[] = [
            'judul' => $jk,
            'tanggal' => date('Y-m-d', time() - rand(5, 120) * 86400),
            'lokasi' => $ambil($lokasiKegiatan),
            'deskripsi' => $ambil($ketKegiatan),
            'gambar' => $ambil($gambar),
        ];
    }
    shuffle($kegiatanBaru);

    // ===== VISI MISI (2 VARIAN) =====
    $visiVarian = [
        konten_visi_misi_default(),
        [
            'visi' => 'Terwujudnya lulusan SMK yang profesional, berakhlak mulia, mandiri, dan mampu bersaing di era industri 4.0 pada tahun 2032.',
            'misi' => [
                'Menyelenggarakan pendidikan vokasi berkualitas berbasis teknologi digital.',
                'Membentuk karakter siswa yang religius, jujur, disiplin, dan bertanggung jawab.',
                'Meningkatkan kompetensi guru melalui pelatihan dan sertifikasi berkelanjutan.',
                'Memperluas kerja sama dengan dunia usaha dan dunia industri.',
                'Mendorong budaya inovasi dan kewirausahaan di lingkungan sekolah.',
            ],
        ],
    ];

    // ===== PROFIL (2 VARIAN TENTANG + SEJARAH ACAK) =====
    $tentangVarian = [
        konten_profil_default()['tentang'],
        'SMK Cendekia Nusantara berdiri sejak 1998 dan terus berkembang menjadi salah satu SMK terbaik di Jawa Timur. Dengan dukungan guru berpengalaman dan fasilitas modern, sekolah berkomitmen menghasilkan lulusan yang siap kerja, siap kuliah, dan siap berwirausaha.',
    ];
    $sejarahBank = array_merge(konten_profil_default()['sejarah'], [
        ['tahun' => '2008', 'judul' => 'Kerja Sama Industri Pertama', 'deskripsi' => 'Menandatangani MoU dengan industri otomotif nasional untuk program PKL dan rekrutmen lulusan.'],
        ['tahun' => '2015', 'judul' => 'Laboratorium Terpadu', 'deskripsi' => 'Membangun gedung laboratorium terpadu 3 lantai untuk mendukung praktik seluruh jurusan.'],
        ['tahun' => '2021', 'judul' => 'Pembelajaran Digital', 'deskripsi' => 'Menerapkan pembelajaran campuran (blended learning) dengan platform digital sekolah.'],
        ['tahun' => '2024', 'judul' => 'Program Magang Luar Negeri', 'deskripsi' => 'Memberangkatkan siswa pertama pada program magang industri ke luar negeri.'],
    ]);
    $sejarahAcak = $ambilN($sejarahBank, 6);
    usort($sejarahAcak, fn($a, $b) => strcmp($a['tahun'], $b['tahun']));

    // ===== SAMBUTAN (2 VARIAN) =====
    $sambutanVarian = [
        konten_sambutan_default(),
        [
            'nama' => 'Drs. Bambang Suryadi, M.Pd.',
            'jabatan' => 'Kepala Sekolah',
            'foto' => 'kepsek.jpg',
            'salam_pembuka' => 'Salam sejahtera bagi kita semua',
            'isi' => '<p>Selamat datang di website resmi SMK Cendekia Nusantara. Website ini menjadi jendela informasi bagi masyarakat untuk mengenal lebih dekat seluruh program dan kegiatan sekolah kami.</p><p>Kami percaya setiap anak memiliki potensi unggul. Melalui pendidikan vokasi yang bermutu, kami siap mengantarkan putra-putri bangsa menjadi generasi yang terampil, kreatif, dan berdaya saing.</p><p>Terima kasih atas kepercayaan Bapak/Ibu kepada sekolah kami. Mari bergandengan tangan memajukan pendidikan vokasi Indonesia.</p>',
            'salam_penutup' => 'Salam hormat,',
        ],
    ];

    // ===== PRESTASI (8) =====
    $prestasiObjek = ['LKS Web Technologies', 'Kompetisi Robotik Line Follower', 'Festival Film Pelajar', 'Olimpiade Matematika SMK', 'Lomba Desain Grafis', 'Olimpiade Akuntansi', 'Turnamen Futsal Pelajar', 'Lomba Cerdas Cermat', 'Lomba Debat Bahasa Indonesia', 'Pekan Olahraga Pelajar'];
    $prestasiBaru = [];
    foreach ($ambilN($prestasiObjek, 8) as $po) {
        $prestasiBaru[] = [
            'title' => trim(sprintf($ambil(['Juara %d', 'Medali Emas', 'Medali Perak', 'Best Design', 'Juara Harapan %d']), rand(1, 3)) . ' ' . $po),
            'student' => $ambil($subjekList),
            'event' => $po . ' ' . $ambil($tingkat),
            'level' => $ambil($tingkat),
            'year' => (int)date('Y') - rand(0, 2),
        ];
    }
    shuffle($prestasiBaru);

    // ===== SARANA (8, urutan diacak) =====
    $saranaBaru = $ambilN(demo_sarana(), 8);
    $no = 1;
    foreach ($saranaBaru as &$s) {
        $s['urutan'] = $no++;
        unset($s['id']);
    }
    unset($s);

    // ===== SIMPAN SEMUA =====
    konten_bersihkan();
    foreach ($beritaBaru as $b) konten_post_simpan('berita', $b);
    foreach ($pengBaru as $p) konten_post_simpan('pengumuman', $p);
    foreach ($agendaBaru as $a) konten_agenda_simpan($a);
    foreach ($kegiatanBaru as $k) konten_kegiatan_simpan($k);
    foreach ($prestasiBaru as $p) konten_prestasi_simpan($p);
    foreach ($saranaBaru as $s) konten_sarana_simpan($s);
    konten_visi_misi_simpan($ambil($visiVarian));
    konten_profil_simpan(['tentang' => $ambil($tentangVarian), 'sejarah' => $sejarahAcak]);
    konten_sambutan_simpan($ambil($sambutanVarian));
}
