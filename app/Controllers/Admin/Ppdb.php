<?php

namespace App\Controllers\Admin;

class Ppdb extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/ppdb.php');
$ppdb = konten_ppdb();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }

    $tanggal = trim((string)($_POST['tanggal_tutup'] ?? ''));
    $jam = trim((string)($_POST['jam_tutup'] ?? ''));
    $kuota = (int)($_POST['kuota'] ?? 0);
    $info = trim((string)($_POST['info'] ?? ''));

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $formError[] = 'Tanggal tutup wajib diisi dengan format benar (YYYY-MM-DD).';
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $jam)) $formError[] = 'Jam tutup wajib diisi dengan format JJ:MM:DD.';
    if ($kuota < 1) $formError[] = 'Kuota pendaftar minimal 1.';

    if (!$formError) {
        konten_ppdb_simpan([
            'tanggal_tutup' => $tanggal, 'jam_tutup' => $jam, 'kuota' => $kuota, 'info' => $info,
        ]);
        admin_flash_set('sukses', 'Pengaturan PPDB berhasil disimpan.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $ppdb = ['tanggal_tutup' => $tanggal, 'jam_tutup' => $jam, 'kuota' => $kuota, 'info' => $info];
}

$pendaftar = jumlah_pendaftar();
$sisaKuota = max(0, (int)$ppdb['kuota'] - $pendaftar);

        return view('admin/ppdb', get_defined_vars());
    }
}
