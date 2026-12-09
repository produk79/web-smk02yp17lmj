<?php

namespace App\Controllers\Admin;

class Agenda extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$baseUrl = base_path('/admin/agenda.php');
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
        konten_agenda_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Agenda berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $judul = trim((string)($_POST['judul'] ?? ''));
        $tanggal = trim((string)($_POST['tanggal'] ?? ''));
        $waktu = trim((string)($_POST['waktu'] ?? ''));
        $lokasi = trim((string)($_POST['lokasi'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));

        $errors = [];
        if (mb_strlen($judul) < 5) $errors[] = 'Nama agenda minimal 5 karakter.';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $errors[] = 'Tanggal agenda wajib diisi dengan format benar.';

        if (!$errors) {
            konten_agenda_simpan([
                'title' => $judul, 'date' => $tanggal, 'time' => $waktu,
                'location' => $lokasi, 'description' => $deskripsi,
            ], $id);
            admin_flash_set('sukses', 'Agenda berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'title' => $judul, 'date' => $tanggal, 'time' => $waktu, 'location' => $lokasi, 'description' => $deskripsi];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'title' => '', 'date' => date('Y-m-d', time() + 86400), 'time' => '08.00 WIB', 'location' => '', 'description' => ''];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_agenda() as $a) {
            if ((int)$a['id'] === $id) { $item = $a; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Agenda tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/agenda', get_defined_vars());
    }
}
