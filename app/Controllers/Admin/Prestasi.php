<?php

namespace App\Controllers\Admin;

class Prestasi extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$baseUrl = base_path('/admin/prestasi.php');
$tampilForm = false;
$item = null;
$formError = [];
$levelList = ['Kota', 'Provinsi', 'Nasional', 'Internasional'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_prestasi_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Prestasi berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $title = trim((string)($_POST['title'] ?? ''));
        $student = trim((string)($_POST['student'] ?? ''));
        $event = trim((string)($_POST['event'] ?? ''));
        $level = trim((string)($_POST['level'] ?? ''));
        $year = (int)($_POST['year'] ?? 0);

        $errors = [];
        if (mb_strlen($title) < 5) $errors[] = 'Judul prestasi minimal 5 karakter.';
        if ($student === '') $errors[] = 'Nama siswa/tim wajib diisi.';
        if ($event === '') $errors[] = 'Nama ajang/event wajib diisi.';
        if (!in_array($level, $levelList, true)) $errors[] = 'Pilih tingkat prestasi yang valid.';
        if ($year < 1998 || $year > (int)date('Y') + 1) $errors[] = 'Tahun prestasi tidak valid.';

        if (!$errors) {
            konten_prestasi_simpan([
                'title' => $title, 'student' => $student, 'event' => $event,
                'level' => $level, 'year' => $year,
            ], $id);
            admin_flash_set('sukses', 'Prestasi berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'title' => $title, 'student' => $student, 'event' => $event, 'level' => $level, 'year' => $year];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'title' => '', 'student' => '', 'event' => '', 'level' => 'Kota', 'year' => (int)date('Y')];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_prestasi() as $p) {
            if ((int)$p['id'] === $id) { $item = $p; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Prestasi tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/prestasi', get_defined_vars());
    }
}
