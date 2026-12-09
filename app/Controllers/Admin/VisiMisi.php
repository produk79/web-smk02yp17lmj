<?php

namespace App\Controllers\Admin;

class VisiMisi extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$visiMisi = konten_visi_misi();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . base_path('/admin/visi-misi.php'));
        exit;
    }
    $visi = trim((string)($_POST['visi'] ?? ''));
    $misi = preg_split('/\r\n|\r|\n/', (string)($_POST['misi'] ?? ''));
    $misi = array_values(array_filter(array_map('trim', $misi), fn($m) => $m !== ''));

    $errors = [];
    if (mb_strlen($visi) < 20) $errors[] = 'Visi minimal 20 karakter.';
    if (!$misi) $errors[] = 'Isi minimal satu misi (satu misi per baris).';

    if (!$errors) {
        konten_visi_misi_simpan(['visi' => $visi, 'misi' => $misi]);
        admin_flash_set('sukses', 'Visi & misi berhasil disimpan. Perubahan langsung tampil di halaman Profil.');
        header('Location: ' . base_path('/admin/visi-misi.php'));
        exit;
    }
    $visiMisi = ['visi' => $visi, 'misi' => $misi];
    $formError = $errors;
}

        return view('admin/visi-misi', get_defined_vars());
    }
}
