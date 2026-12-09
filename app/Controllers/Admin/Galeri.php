<?php

namespace App\Controllers\Admin;

class Galeri extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$baseUrl = base_path('/admin/galeri.php');
$tampilForm = false;
$item = null;
$formError = [];
$kategoriList = ['fasilitas' => 'Fasilitas', 'lomba' => 'Lomba'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_galeri_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Foto galeri berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));

        $errors = [];
        if (mb_strlen($title) < 3) $errors[] = 'Judul foto minimal 3 karakter.';
        if (!isset($kategoriList[$category])) $errors[] = 'Kategori foto tidak valid.';

        $image = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'galeri');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $image = $up['path'];

        if (!$errors) {
            konten_galeri_simpan([
                'title' => $title, 'image' => $image, 'category' => $category,
            ], $id);
            admin_flash_set('sukses', 'Foto galeri berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'title' => $title, 'image' => $image, 'category' => $category];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'title' => '', 'image' => '', 'category' => 'fasilitas'];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_galeri() as $g) {
            if ((int)$g['id'] === $id) { $item = $g; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Foto galeri tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/galeri', get_defined_vars());
    }
}
