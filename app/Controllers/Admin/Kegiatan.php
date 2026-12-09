<?php

namespace App\Controllers\Admin;

class Kegiatan extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$baseUrl = base_path('/admin/kegiatan.php');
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
        konten_kegiatan_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Kegiatan berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $judul = trim((string)($_POST['judul'] ?? ''));
        $tanggal = trim((string)($_POST['tanggal'] ?? ''));
        $lokasi = trim((string)($_POST['lokasi'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));

        $errors = [];
        if (mb_strlen($judul) < 5) $errors[] = 'Judul kegiatan minimal 5 karakter.';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $errors[] = 'Tanggal kegiatan wajib diisi dengan format benar.';
        if ($deskripsi === '') $errors[] = 'Deskripsi singkat wajib diisi.';

        $gambar = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'kegiatan');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $gambar = $up['path'];

        if (!$errors) {
            konten_kegiatan_simpan([
                'judul' => $judul, 'tanggal' => $tanggal, 'lokasi' => $lokasi,
                'deskripsi' => $deskripsi, 'gambar' => $gambar,
            ], $id);
            admin_flash_set('sukses', 'Kegiatan berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'judul' => $judul, 'tanggal' => $tanggal, 'lokasi' => $lokasi, 'deskripsi' => $deskripsi, 'gambar' => $gambar];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'judul' => '', 'tanggal' => date('Y-m-d'), 'lokasi' => '', 'deskripsi' => '', 'gambar' => ''];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_kegiatan() as $k) {
            if ((int)$k['id'] === $id) { $item = $k; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Kegiatan tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/kegiatan', get_defined_vars());
    }
}
