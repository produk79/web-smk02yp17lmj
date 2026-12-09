<?php
/**
 * Migrasi database aman dan idempotent.
 * Tidak menghapus atau menimpa data. Jalankan:
 *   php db/migrate.php
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/turso.php';
require_once __DIR__ . '/../includes/users.php';
require_once __DIR__ . '/../includes/karyawan.php';

if (!turso_enabled()) {
    fwrite(STDERR, "TURSO_URL / TURSO_TOKEN belum dikonfigurasi.\n");
    exit(1);
}

$sql = [
    'CREATE TABLE IF NOT EXISTS pengaturan (kunci TEXT PRIMARY KEY, nilai TEXT)',
    'CREATE TABLE IF NOT EXISTS hero_slides (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, image TEXT NOT NULL, caption TEXT, urutan INTEGER DEFAULT 0, aktif INTEGER DEFAULT 1, created_at TEXT DEFAULT (datetime(\'now\')))',
    'CREATE TABLE IF NOT EXISTS sekolah (id INTEGER PRIMARY KEY, nama TEXT, alamat TEXT, provinsi TEXT, kota_kab TEXT, kecamatan TEXT, kelurahan TEXT, telepon TEXT, email TEXT, latitude TEXT, longitude TEXT, maps_url TEXT, maps_embed TEXT, logo TEXT, favicon TEXT, sosmed TEXT DEFAULT \'[]\', updated_at TEXT)',
    'CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT UNIQUE NOT NULL, username TEXT UNIQUE, password TEXT NOT NULL, nama TEXT, role TEXT DEFAULT \'calon\', created_at TEXT DEFAULT (datetime(\'now\')))',
    'CREATE TABLE IF NOT EXISTS role_permissions (id INTEGER PRIMARY KEY AUTOINCREMENT, role TEXT NOT NULL, feature TEXT NOT NULL, allowed INTEGER NOT NULL DEFAULT 0, UNIQUE(role, feature))',
    'CREATE INDEX IF NOT EXISTS idx_role_permissions_role ON role_permissions(role)',
    'CREATE TABLE IF NOT EXISTS karyawan (id INTEGER PRIMARY KEY AUTOINCREMENT, no_induk TEXT UNIQUE NOT NULL, nama TEXT NOT NULL, jabatan TEXT, tgl_masuk TEXT, tgl_berhenti TEXT, no_hp TEXT, email TEXT, alamat TEXT, status TEXT NOT NULL DEFAULT \'aktif\', catatan TEXT, created_at TEXT DEFAULT (datetime(\'now\')))',
    'CREATE INDEX IF NOT EXISTS idx_karyawan_status ON karyawan(status)',
    'CREATE INDEX IF NOT EXISTS idx_karyawan_no_induk ON karyawan(no_induk)',
];

$columns = [
    'sekolah' => ['provinsi TEXT', 'kota_kab TEXT', 'kecamatan TEXT', 'kelurahan TEXT', 'logo TEXT', 'favicon TEXT', 'sosmed TEXT DEFAULT \'[]\''],
    'hero_slides' => ['caption TEXT', 'urutan INTEGER DEFAULT 0', 'aktif INTEGER DEFAULT 1'],
    'users' => ['username TEXT', 'role TEXT DEFAULT \'calon\''],
];

$ok = 0; $warn = 0;
foreach ($sql as $statement) {
    try { turso_exec($statement); $ok++; echo "OK  ", substr($statement, 0, 75), "\n"; }
    catch (Throwable $e) { $warn++; echo "WARN ", $e->getMessage(), "\n"; }
}
foreach ($columns as $table => $items) foreach ($items as $definition) {
    try { turso_exec("ALTER TABLE {$table} ADD COLUMN {$definition}"); echo "OK  column {$table}.{$definition}\n"; $ok++; }
    catch (Throwable $e) { /* kolom sudah ada = kondisi normal */ }
}

// Izin awal hanya diisi jika belum ada; administrator tetap selalu full access di aplikasi.
$defaults = [
    'tu' => ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana','jurusan','ppdb','pendaftar','ppdb-laporan','ppdb-jalur','ppdb-jadwal','pesan','mitra','sekolah','profil','sambutan','visi-misi','hero','karyawan'],
    'guru' => ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana'],
];
$features = ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana','jurusan','ppdb','pendaftar','ppdb-laporan','ppdb-jalur','ppdb-jadwal','pesan','mitra','sekolah','profil','sambutan','visi-misi','hero','karyawan','pengunjung','pengguna','server','api'];
foreach ($defaults as $role => $allowed) foreach ($features as $feature) {
    try { turso_exec('INSERT OR IGNORE INTO role_permissions (role, feature, allowed) VALUES (?, ?, ?)', [$role, $feature, in_array($feature, $allowed, true) ? 1 : 0]); $ok++; }
    catch (Throwable $e) { $warn++; }
}

// Izin awal portal untuk siswa dan calon siswa (semua fitur portal diizinkan).
$portalFeatures = array_keys(portal_permission_features());
foreach (portal_permission_roles() as $role) foreach ($portalFeatures as $feature) {
    try { turso_exec('INSERT OR IGNORE INTO role_permissions (role, feature, allowed) VALUES (?, ?, 1)', [$role, $feature]); $ok++; }
    catch (Throwable $e) { $warn++; }
}

// Data awal karyawan hanya diisi bila tabel masih kosong.
try {
    $cek = turso_query('SELECT COUNT(*) AS jml FROM karyawan');
    if ((int)($cek[0]['jml'] ?? 0) === 0) {
        $jumlahSeed = 0;
        foreach (karyawan_seed_data() as $k) {
            turso_exec(
                'INSERT OR IGNORE INTO karyawan (no_induk, nama, jabatan, tgl_masuk, tgl_berhenti, no_hp, email, alamat, status, catatan, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$k['no_induk'], $k['nama'], $k['jabatan'], $k['tgl_masuk'], $k['tgl_berhenti'], $k['no_hp'], $k['email'], $k['alamat'], $k['status'], $k['catatan'], date('Y-m-d H:i:s')]
            );
            $jumlahSeed++;
        }
        echo "OK  seed karyawan: {$jumlahSeed} data awal\n";
        $ok += $jumlahSeed;
    } else {
        echo "OK  tabel karyawan sudah berisi data, seed dilewati\n";
    }
} catch (Throwable $e) {
    $warn++;
    echo "WARN gagal mengisi data karyawan: ", $e->getMessage(), "\n";
}

echo "Migrasi selesai: {$ok} operasi berhasil, {$warn} peringatan dapat diabaikan bila objek sudah ada.\n";
