<?php
/**
 * Skrip instalasi database Turso:
 *   1. Membuat tabel (db/schema.sql)
 *   2. Mengisi data awal (db/seed.sql)
 *
 * Cara pakai:
 *   1. Salin config.local.example.php menjadi config.local.php, isi TURSO_URL & TURSO_TOKEN
 *   2. Jalankan:  php db/seed.php
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/turso.php';

if (!turso_enabled()) {
    fwrite(STDERR, "TURSO_URL / TURSO_TOKEN belum diisi.\n");
    fwrite(STDERR, "Salin config.local.example.php menjadi config.local.php lalu isi kredensialnya.\n");
    exit(1);
}

// Pisahkan pernyataan SQL (abaikan komentar -- dan baris kosong)
function split_sql($file) {
    $sql = file_get_contents($file);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql); // hapus komentar
    $parts = preg_split('/;\s*(?:\r?\n|$)/', $sql);
    return array_values(array_filter(array_map('trim', $parts)));
}

$files = [__DIR__ . '/schema.sql', __DIR__ . '/seed.sql'];
$totalOk = 0;
$totalErr = 0;

foreach ($files as $file) {
    echo "Menjalankan: " . basename($file) . "\n";
    foreach (split_sql($file) as $stmt) {
        echo "  - " . substr(str_replace("\n", ' ', $stmt), 0, 70) . "... ";
        try {
            turso_exec($stmt);
            echo "OK\n";
            $totalOk++;
        } catch (Exception $e) {
            echo "GAGAL: " . $e->getMessage() . "\n";
            $totalErr++;
        }
    }
}

echo "\nSelesai. {$totalOk} berhasil, {$totalErr} gagal.\n";
if ($totalErr === 0) {
    echo "Website sekarang terhubung ke database Turso.\n";
}
