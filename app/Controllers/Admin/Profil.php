<?php

namespace App\Controllers\Admin;

class Profil extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$profil = konten_profil();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . base_path('/admin/profil.php'));
        exit;
    }
    $tentang = trim((string)($_POST['tentang'] ?? ''));
    $tahunArr = (array)($_POST['sejarah']['tahun'] ?? []);
    $judulArr = (array)($_POST['sejarah']['judul'] ?? []);
    $deskripsiArr = (array)($_POST['sejarah']['deskripsi'] ?? []);
    $sejarah = [];
    foreach ($tahunArr as $i => $tahun) {
        $judul = trim((string)($judulArr[$i] ?? ''));
        if ($judul === '') continue;
        $sejarah[] = [
            'tahun' => trim((string)$tahun),
            'judul' => $judul,
            'deskripsi' => trim((string)($deskripsiArr[$i] ?? '')),
        ];
    }

    $errors = [];
    if (mb_strlen($tentang) < 20) $errors[] = 'Deskripsi tentang sekolah minimal 20 karakter.';
    if (!$sejarah) $errors[] = 'Minimal satu baris sejarah wajib diisi.';

    if (!$errors) {
        konten_profil_simpan(['tentang' => $tentang, 'sejarah' => $sejarah]);
        admin_flash_set('sukses', 'Profil sekolah berhasil disimpan.');
        header('Location: ' . base_path('/admin/profil.php'));
        exit;
    }
    $profil = ['tentang' => $tentang, 'sejarah' => $sejarah];
    $formError = $errors;
}

        return view('admin/profil', get_defined_vars());
    }
}
