<?php
/**
 * Migrasi database aman dan idempotent.
 * Tidak menghapus atau menimpa data. Jalankan:
 *   /Applications/XAMPP/xamppfiles/bin/php db/migrate.php
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/turso.php';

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
    'tu' => ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana','jurusan','ppdb','pendaftar','ppdb-laporan','ppdb-jalur','ppdb-jadwal','pesan','mitra','sekolah','profil','sambutan','visi-misi','hero'],
    'guru' => ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana'],
];
$features = ['dashboard','berita','pengumuman','kegiatan','agenda','galeri','prestasi','sarana','jurusan','ppdb','pendaftar','ppdb-laporan','ppdb-jalur','ppdb-jadwal','pesan','mitra','sekolah','profil','sambutan','visi-misi','hero','pengunjung','pengguna','server','api'];
foreach ($defaults as $role => $allowed) foreach ($features as $feature) {
    try { turso_exec('INSERT OR IGNORE INTO role_permissions (role, feature, allowed) VALUES (?, ?, ?)', [$role, $feature, in_array($feature, $allowed, true) ? 1 : 0]); $ok++; }
    catch (Throwable $e) { $warn++; }
}

echo "Migrasi selesai: {$ok} operasi berhasil, {$warn} peringatan dapat diabaikan bila objek sudah ada.\n";
