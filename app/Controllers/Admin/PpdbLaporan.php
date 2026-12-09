<?php

namespace App\Controllers\Admin;

class PpdbLaporan extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$rows = pendaftar_daftar();
$filter = (string)($_GET['status_bayar'] ?? 'semua');
if (in_array($filter, ['lunas', 'belum'], true)) $rows = array_values(array_filter($rows, fn($r) => ($r['status_bayar'] ?? 'belum') === $filter));

if (($_GET['format'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-administrasi-ppdb-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['No Pendaftaran', 'Nama', 'Asal Sekolah', 'Jalur', 'Pilihan 1', 'Status Seleksi', 'Status Pembayaran', 'Nominal', 'Tanggal Bayar', 'Catatan', 'Tanggal Daftar']);
    foreach ($rows as $r) fputcsv($out, [$r['no_pendaftaran'] ?? '', $r['nama_lengkap'] ?? '', $r['asal_sekolah'] ?? '', $r['jalur'] ?? '', $r['jurusan_1'] ?? '', $r['status'] ?? 'pending', $r['status_bayar'] ?? 'belum', $r['payment_nominal'] ?? 0, $r['payment_date'] ?? '', $r['payment_note'] ?? '', $r['created_at'] ?? '']);
    exit;
}

        return view('admin/ppdb-laporan', get_defined_vars());
    }
}
