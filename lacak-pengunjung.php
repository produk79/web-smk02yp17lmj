<?php
/**
 * Titik akhir pelaporan durasi kunjungan (dipanggil JS via sendBeacon).
 * Menerima POST id + durasi (detik), tanpa perlu login.
 */
require_once __DIR__ . '/includes/lacak.php';

$id = (int)($_POST['id'] ?? 0);
$durasi = (int)($_POST['durasi'] ?? 0);
if ($id > 0 && $durasi > 0) {
    lacak_selesai($id, $durasi);
}

http_response_code(204);
exit;
