<?php

namespace App\Controllers\Admin;

class Sarana extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$baseUrl = base_path('/admin/sarana.php');
$tampilForm = false;
$item = null;
$formError = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_sarana_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Sarana berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $nama = trim((string)($_POST['nama'] ?? ''));
        $ikon = trim((string)($_POST['ikon'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($nama) < 3) $errors[] = 'Nama sarana minimal 3 karakter.';
        if ($deskripsi === '') $errors[] = 'Deskripsi sarana wajib diisi.';

        if (!$errors) {
            konten_sarana_simpan([
                'nama' => $nama, 'ikon' => $ikon, 'deskripsi' => $deskripsi, 'urutan' => $urutan,
            ], $id);
            admin_flash_set('sukses', 'Sarana berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'nama' => $nama, 'ikon' => $ikon, 'deskripsi' => $deskripsi, 'urutan' => $urutan];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'nama' => '', 'ikon' => '', 'deskripsi' => '', 'urutan' => count(konten_sarana()) + 1];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_sarana() as $s) {
            if ((int)$s['id'] === $id) { $item = $s; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Sarana tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/sarana', get_defined_vars());
    }
}
