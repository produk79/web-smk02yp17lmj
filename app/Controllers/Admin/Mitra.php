<?php

namespace App\Controllers\Admin;

class Mitra extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/mitra.php');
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
        konten_mitra_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Mitra berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $nama = trim((string)($_POST['nama'] ?? ''));
        $website = trim((string)($_POST['website'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($nama) < 3) $errors[] = 'Nama mitra minimal 3 karakter.';
        if ($website !== '' && !preg_match('#^https?://#i', $website)) $errors[] = 'Alamat website harus diawali http:// atau https://.';

        $logo = trim((string)($_POST['logo_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['logo_baru'] ?? null, 'mitra');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $logo = $up['path'];

        if ($logo === '') $errors[] = 'Logo wajib diunggah atau diisi nama file (mis. img/mitra/telkom.svg).';

        if (!$errors) {
            konten_mitra_simpan([
                'nama' => $nama, 'logo' => $logo, 'website' => $website, 'urutan' => $urutan,
            ], $id);
            admin_flash_set('sukses', 'Mitra berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'nama' => $nama, 'logo' => $logo, 'website' => $website, 'urutan' => $urutan];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'nama' => '', 'logo' => '', 'website' => '', 'urutan' => 1];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_mitra() as $m) {
            if ((int)$m['id'] === $id) { $item = $m; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Mitra tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/mitra', get_defined_vars());
    }
}
