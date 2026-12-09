<?php

namespace App\Controllers\Admin;

class Sambutan extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$sambutan = konten_sambutan();
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . base_path('/admin/sambutan.php'));
        exit;
    }
    $nama = trim((string)($_POST['nama'] ?? ''));
    $jabatan = trim((string)($_POST['jabatan'] ?? ''));
    $salamPembuka = trim((string)($_POST['salam_pembuka'] ?? ''));
    $isi = trim((string)($_POST['isi'] ?? ''));
    $salamPenutup = trim((string)($_POST['salam_penutup'] ?? ''));

    $errors = [];
    if ($nama === '') $errors[] = 'Nama kepala sekolah wajib diisi.';
    if (mb_strlen(strip_tags($isi)) < 20) $errors[] = 'Isi sambutan minimal 20 karakter.';

    $foto = trim((string)($_POST['foto_lama'] ?? ''));
    $up = admin_upload_gambar($_FILES['foto_baru'] ?? null, 'kepsek');
    if (isset($up['error'])) $errors[] = $up['error'];
    elseif (isset($up['path'])) $foto = $up['path'];

    if (!$errors) {
        konten_sambutan_simpan([
            'nama' => $nama, 'jabatan' => $jabatan, 'foto' => $foto,
            'salam_pembuka' => $salamPembuka, 'isi' => $isi, 'salam_penutup' => $salamPenutup,
        ]);
        admin_flash_set('sukses', 'Sambutan kepala sekolah berhasil disimpan.');
        header('Location: ' . base_path('/admin/sambutan.php'));
        exit;
    }
    $sambutan = [
        'nama' => $nama, 'jabatan' => $jabatan, 'foto' => $foto,
        'salam_pembuka' => $salamPembuka, 'isi' => $isi, 'salam_penutup' => $salamPenutup,
    ];
    $formError = $errors;
}

        return view('admin/sambutan', get_defined_vars());
    }
}
