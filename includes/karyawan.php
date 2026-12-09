<?php
/**
 * Data Karyawan / Pegawai Sekolah.
 * - Mode Turso : tabel karyawan
 * - Mode demo  : file data/karyawan.json (disemai otomatis)
 *
 * Kolom utama: nama, no_induk, tgl_masuk, tgl_berhenti, jabatan, no_hp.
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/turso.php';

function karyawan_file() {
    return __DIR__ . '/../data/karyawan.json';
}

/** Data contoh karyawan untuk mode demo / instalasi awal. */
function karyawan_seed_data() {
    return [
        ['id'=>1,'no_induk'=>'KRY-001','nama'=>'Drs. Bambang Suryadi, M.Pd.','jabatan'=>'Kepala Sekolah','tgl_masuk'=>'2008-07-01','tgl_berhenti'=>'','no_hp'=>'0812-3456-7891','email'=>'bambang.suryadi@smkcendekia.sch.id','alamat'=>'Jl. Pendidikan No. 1, Lowokwaru, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>2,'no_induk'=>'KRY-002','nama'=>'Ratna Dewi, S.Pd.','jabatan'=>'Wakil Kepala Sekolah Bidang Kurikulum','tgl_masuk'=>'2010-07-15','tgl_berhenti'=>'','no_hp'=>'0812-3456-7892','email'=>'ratna.dewi@smkcendekia.sch.id','alamat'=>'Jl. Soekarno-Hatta No. 45, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>3,'no_induk'=>'KRY-003','nama'=>'Hendra Wijaya, S.T.','jabatan'=>'Guru Informatika / Pembina Robotik','tgl_masuk'=>'2014-07-01','tgl_berhenti'=>'','no_hp'=>'0812-3456-7893','email'=>'hendra.wijaya@smkcendekia.sch.id','alamat'=>'Jl. Ijen No. 12, Malang','status'=>'aktif','catatan'=>'Pembina ekstrakurikuler robotik'],
        ['id'=>4,'no_induk'=>'KRY-004','nama'=>'Sutrisno, S.Pd.','jabatan'=>'Kepala Program Keahlian TKRO','tgl_masuk'=>'2011-07-18','tgl_berhenti'=>'','no_hp'=>'0813-2345-6789','email'=>'sutrisno@smkcendekia.sch.id','alamat'=>'Jl. Sulfat No. 88, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>5,'no_induk'=>'KRY-005','nama'=>'Dinda Ayu Lestari, S.Ds.','jabatan'=>'Guru Desain Komunikasi Visual','tgl_masuk'=>'2017-07-17','tgl_berhenti'=>'','no_hp'=>'0813-3456-7890','email'=>'dinda.ayu@smkcendekia.sch.id','alamat'=>'Jl. Kawi No. 21, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>6,'no_induk'=>'KRY-006','nama'=>'Ahmad Fauzi, S.Kom.','jabatan'=>'Guru Rekayasa Perangkat Lunak','tgl_masuk'=>'2016-01-04','tgl_berhenti'=>'','no_hp'=>'0813-4567-8901','email'=>'ahmad.fauzi@smkcendekia.sch.id','alamat'=>'Jl. Semeru No. 7, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>7,'no_induk'=>'KRY-007','nama'=>'Siti Nurhaliza, S.E.','jabatan'=>'Guru Akuntansi dan Keuangan Lembaga','tgl_masuk'=>'2013-07-15','tgl_berhenti'=>'','no_hp'=>'0813-5678-9012','email'=>'siti.nurhaliza@smkcendekia.sch.id','alamat'=>'Jl. Basuki Rahmat No. 3, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>8,'no_induk'=>'KRY-008','nama'=>'Agus Setiawan, S.Pd.','jabatan'=>'Guru Matematika','tgl_masuk'=>'2015-07-13','tgl_berhenti'=>'','no_hp'=>'0813-6789-0123','email'=>'agus.setiawan@smkcendekia.sch.id','alamat'=>'Jl. MT Haryono No. 19, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>9,'no_induk'=>'KRY-009','nama'=>'Maya Puspitasari, S.Pd.','jabatan'=>'Guru Bahasa Inggris','tgl_masuk'=>'2018-07-16','tgl_berhenti'=>'','no_hp'=>'0813-7890-1234','email'=>'maya.puspitasari@smkcendekia.sch.id','alamat'=>'Jl. Danau Toba No. 5, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>10,'no_induk'=>'KRY-010','nama'=>'Rudi Hartono','jabatan'=>'Staf Tata Usaha','tgl_masuk'=>'2012-02-01','tgl_berhenti'=>'','no_hp'=>'0813-8901-2345','email'=>'rudi.hartono@smkcendekia.sch.id','alamat'=>'Jl. Candi Mendut No. 11, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>11,'no_induk'=>'KRY-011','nama'=>'Nia Kurniawati, A.Md.','jabatan'=>'Staf Perpustakaan','tgl_masuk'=>'2019-08-01','tgl_berhenti'=>'2024-06-30','no_hp'=>'0813-9012-3456','email'=>'nia.kurniawati@smkcendekia.sch.id','alamat'=>'Jl. Candi Panggung No. 8, Malang','status'=>'nonaktif','catatan'=>'Pindah domisili'],
        ['id'=>12,'no_induk'=>'KRY-012','nama'=>'Dedi Santoso','jabatan'=>'Teknisi Laboratorium Komputer','tgl_masuk'=>'2020-09-01','tgl_berhenti'=>'','no_hp'=>'0821-1234-5678','email'=>'dedi.santoso@smkcendekia.sch.id','alamat'=>'Jl. Simpang Sulfat No. 2, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>13,'no_induk'=>'KRY-013','nama'=>'Lestari Wulandari, S.Psi.','jabatan'=>'Guru Bimbingan Konseling','tgl_masuk'=>'2021-07-19','tgl_berhenti'=>'','no_hp'=>'0821-2345-6789','email'=>'lestari.wulandari@smkcendekia.sch.id','alamat'=>'Jl. Araya No. 33, Malang','status'=>'aktif','catatan'=>''],
        ['id'=>14,'no_induk'=>'KRY-014','nama'=>'Joko Prasetyo','jabatan'=>'Petugas Keamanan','tgl_masuk'=>'2018-01-08','tgl_berhenti'=>'2025-12-31','no_hp'=>'0821-3456-7890','email'=>'','alamat'=>'Jl. Raya Tlogomas No. 60, Malang','status'=>'nonaktif','catatan'=>'Pensiun'],
        ['id'=>15,'no_induk'=>'KRY-015','nama'=>'Wulan Sari, S.Pd.','jabatan'=>'Guru Teknik dan Bisnis Sepeda Motor','tgl_masuk'=>'2022-07-18','tgl_berhenti'=>'','no_hp'=>'0821-4567-8901','email'=>'wulan.sari@smkcendekia.sch.id','alamat'=>'Jl. Joyo Agung No. 14, Malang','status'=>'aktif','catatan'=>''],
    ];
}

function &karyawan_muat() {
    static $data = null;
    if ($data !== null) return $data;

    $file = karyawan_file();
    if (is_file($file)) {
        $data = json_decode((string)file_get_contents($file), true);
        if (is_array($data) && isset($data['karyawan']) && is_array($data['karyawan'])) {
            return $data;
        }
    }
    $data = ['karyawan' => karyawan_seed_data()];
    karyawan_simpan_json($data);
    return $data;
}

function karyawan_simpan_json($data) {
    if (turso_enabled()) return;
    $file = karyawan_file();
    $dir = dirname($file);
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    @file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), LOCK_EX);
}

/** Pastikan tabel tersedia di Turso (aman dipanggil berulang). */
function karyawan_pastikan_tabel() {
    if (!turso_enabled()) return;
    static $selesai = false;
    if ($selesai) return;
    $selesai = true;
    try {
        turso_exec("CREATE TABLE IF NOT EXISTS karyawan (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            no_induk TEXT UNIQUE NOT NULL,
            nama TEXT NOT NULL,
            jabatan TEXT,
            tgl_masuk TEXT,
            tgl_berhenti TEXT,
            no_hp TEXT,
            email TEXT,
            alamat TEXT,
            status TEXT DEFAULT 'aktif',
            catatan TEXT,
            created_at TEXT DEFAULT (datetime('now'))
        )");
        turso_exec('CREATE INDEX IF NOT EXISTS idx_karyawan_status ON karyawan(status)');
    } catch (Throwable $e) { /* tabel mungkin sudah ada */ }
}

function karyawan_normal($data, $id = null) {
    $tglMasuk = trim((string)($data['tgl_masuk'] ?? ''));
    $tglBerhenti = trim((string)($data['tgl_berhenti'] ?? ''));
    $status = trim((string)($data['status'] ?? 'aktif'));
    if (!in_array($status, ['aktif', 'nonaktif'], true)) $status = 'aktif';
    if ($tglBerhenti !== '') $status = 'nonaktif';
    return [
        'id' => $id ? (int)$id : null,
        'no_induk' => trim((string)($data['no_induk'] ?? '')),
        'nama' => trim((string)($data['nama'] ?? '')),
        'jabatan' => trim((string)($data['jabatan'] ?? '')),
        'tgl_masuk' => $tglMasuk,
        'tgl_berhenti' => $tglBerhenti,
        'no_hp' => trim((string)($data['no_hp'] ?? '')),
        'email' => trim((string)($data['email'] ?? '')),
        'alamat' => trim((string)($data['alamat'] ?? '')),
        'status' => $status,
        'catatan' => trim((string)($data['catatan'] ?? '')),
    ];
}

/** Daftar karyawan. $filter: ['q' => pencarian, 'status' => aktif|nonaktif]. */
function karyawan_daftar($filter = []) {
    $q = trim((string)($filter['q'] ?? ''));
    $status = trim((string)($filter['status'] ?? ''));

    if (turso_enabled()) {
        karyawan_pastikan_tabel();
        $sql = 'SELECT * FROM karyawan WHERE 1=1';
        $args = [];
        if ($q !== '') {
            $sql .= ' AND (nama LIKE ? OR no_induk LIKE ? OR jabatan LIKE ? OR no_hp LIKE ? OR email LIKE ?)';
            $like = '%' . $q . '%';
            array_push($args, $like, $like, $like, $like, $like);
        }
        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $sql .= ' AND status = ?';
            $args[] = $status;
        }
        $sql .= " ORDER BY CASE status WHEN 'aktif' THEN 0 ELSE 1 END, no_induk, nama";
        return turso_query($sql, $args);
    }

    $rows = karyawan_muat()['karyawan'] ?? [];
    if ($q !== '') {
        $rows = array_values(array_filter($rows, function ($k) use ($q) {
            foreach (['nama', 'no_induk', 'jabatan', 'no_hp', 'email'] as $f) {
                if (stripos((string)($k[$f] ?? ''), $q) !== false) return true;
            }
            return false;
        }));
    }
    if (in_array($status, ['aktif', 'nonaktif'], true)) {
        $rows = array_values(array_filter($rows, fn($k) => ($k['status'] ?? 'aktif') === $status));
    }
    usort($rows, function ($a, $b) {
        $sa = ($a['status'] ?? 'aktif') === 'aktif' ? 0 : 1;
        $sb = ($b['status'] ?? 'aktif') === 'aktif' ? 0 : 1;
        if ($sa !== $sb) return $sa - $sb;
        return strcasecmp((string)($a['no_induk'] ?? ''), (string)($b['no_induk'] ?? ''));
    });
    return $rows;
}

function karyawan_cari($id) {
    $id = (int)$id;
    if ($id <= 0) return null;
    if (turso_enabled()) {
        karyawan_pastikan_tabel();
        $rows = turso_query('SELECT * FROM karyawan WHERE id = ?', [$id]);
        return $rows[0] ?? null;
    }
    foreach (karyawan_muat()['karyawan'] ?? [] as $k) {
        if ((int)$k['id'] === $id) return $k;
    }
    return null;
}

/** Cari berdasarkan nomor induk (untuk cek duplikat). */
function karyawan_cari_no_induk($noInduk, $kecualiId = 0) {
    $noInduk = trim((string)$noInduk);
    if ($noInduk === '') return null;
    if (turso_enabled()) {
        karyawan_pastikan_tabel();
        $rows = turso_query('SELECT * FROM karyawan WHERE no_induk = ?', [$noInduk]);
        $row = $rows[0] ?? null;
        return ($row && (int)$row['id'] !== (int)$kecualiId) ? $row : null;
    }
    foreach (karyawan_muat()['karyawan'] ?? [] as $k) {
        if ((string)$k['no_induk'] === $noInduk && (int)$k['id'] !== (int)$kecualiId) return $k;
    }
    return null;
}

function karyawan_simpan($data, $id = null) {
    $item = karyawan_normal($data, $id);
    if (turso_enabled()) {
        karyawan_pastikan_tabel();
        if ($item['id']) {
            turso_exec(
                'UPDATE karyawan SET no_induk = ?, nama = ?, jabatan = ?, tgl_masuk = ?, tgl_berhenti = ?, no_hp = ?, email = ?, alamat = ?, status = ?, catatan = ? WHERE id = ?',
                [$item['no_induk'], $item['nama'], $item['jabatan'], $item['tgl_masuk'], $item['tgl_berhenti'], $item['no_hp'], $item['email'], $item['alamat'], $item['status'], $item['catatan'], $item['id']]
            );
            return ['affected' => 1, 'last_id' => $item['id']];
        }
        $res = turso_exec(
            'INSERT INTO karyawan (no_induk, nama, jabatan, tgl_masuk, tgl_berhenti, no_hp, email, alamat, status, catatan, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$item['no_induk'], $item['nama'], $item['jabatan'], $item['tgl_masuk'], $item['tgl_berhenti'], $item['no_hp'], $item['email'], $item['alamat'], $item['status'], $item['catatan'], date('Y-m-d H:i:s')]
        );
        return $res ?: ['affected' => 1];
    }

    $d = &karyawan_muat();
    if ($item['id']) {
        foreach ($d['karyawan'] as $i => $k) {
            if ((int)$k['id'] === (int)$item['id']) {
                $d['karyawan'][$i] = array_merge($k, $item);
                break;
            }
        }
    } else {
        $item['id'] = 1;
        foreach ($d['karyawan'] as $k) $item['id'] = max($item['id'], (int)$k['id'] + 1);
        $item['created_at'] = date('Y-m-d H:i:s');
        array_unshift($d['karyawan'], $item);
    }
    karyawan_simpan_json($d);
    return ['affected' => 1, 'last_id' => $item['id']];
}

function karyawan_hapus($id) {
    $id = (int)$id;
    if (turso_enabled()) {
        karyawan_pastikan_tabel();
        return turso_exec('DELETE FROM karyawan WHERE id = ?', [$id]);
    }
    $d = &karyawan_muat();
    $d['karyawan'] = array_values(array_filter($d['karyawan'] ?? [], fn($k) => (int)$k['id'] !== $id));
    karyawan_simpan_json($d);
    return ['affected' => 1];
}

function karyawan_jumlah($status = null) {
    if (turso_enabled()) {
        karyawan_pastikan_tabel();
        if ($status === null) {
            $rows = turso_query('SELECT COUNT(*) AS jml FROM karyawan');
        } else {
            $rows = turso_query('SELECT COUNT(*) AS jml FROM karyawan WHERE status = ?', [$status]);
        }
        return (int)($rows[0]['jml'] ?? 0);
    }
    $rows = karyawan_muat()['karyawan'] ?? [];
    if ($status === null) return count($rows);
    return count(array_filter($rows, fn($k) => ($k['status'] ?? 'aktif') === $status));
}
