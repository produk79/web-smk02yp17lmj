<?php

namespace App\Controllers\Admin;

class ApiEksternal extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator']);

$baseUrl = base_path('/admin/api-eksternal.php');
$errors = [];
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $errors[] = 'Sesi berakhir, silakan coba lagi.';
    } else {
        $mode = (string)($_POST['mode'] ?? '');
        $list = konten_api_eksternal();

        if ($mode === 'tambah') {
            $nama = trim((string)($_POST['nama'] ?? ''));
            $apiKey = trim((string)($_POST['api_key'] ?? ''));
            $password = trim((string)($_POST['password'] ?? ''));
            $website = trim((string)($_POST['website'] ?? ''));

            if ($nama === '') $errors[] = 'Nama layanan wajib diisi.';
            if ($apiKey === '') $errors[] = 'API key wajib diisi.';
            if ($website === '' || !filter_var($website, FILTER_VALIDATE_URL)) $errors[] = 'Website sumber harus URL yang valid (contoh: https://api.contoh.com).';

            if (!$errors) {
                $id = 1;
                foreach ($list as $l) $id = max($id, (int)($l['id'] ?? 0) + 1);
                $list[] = [
                    'id' => $id,
                    'nama' => $nama,
                    'api_key' => $apiKey,
                    'password' => $password,
                    'website' => $website,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                konten_api_eksternal_simpan($list);
                $sukses = 'Konfigurasi API "' . $nama . '" berhasil ditambahkan.';
            }
        } elseif ($mode === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            $list = array_values(array_filter($list, fn($l) => (int)($l['id'] ?? 0) !== $id));
            konten_api_eksternal_simpan($list);
            $sukses = 'Konfigurasi API dihapus.';
        }
    }
}

$list = konten_api_eksternal();
$tampilForm = qs('aksi') === 'baru' || (!empty($errors) && ($_POST['mode'] ?? '') === 'tambah');

        return view('admin/api-eksternal', get_defined_vars());
    }
}
