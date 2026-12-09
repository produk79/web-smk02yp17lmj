<?php

namespace App\Controllers\Admin;

class Pesan extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/pesan.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ((string)($_POST['mode'] ?? '') === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        pesan_hapus($id);
        admin_flash_set('sukses', 'Pesan berhasil dihapus.');
    }
    header('Location: ' . $baseUrl);
    exit;
}

$daftar = pesan_daftar();
$bukaId = (int)qs('lihat');
$buka = null;
if ($bukaId) {
    foreach ($daftar as $p) {
        if ((int)$p['id'] === $bukaId) { $buka = $p; break; }
    }
}

        return view('admin/pesan', get_defined_vars());
    }
}
