<?php

namespace App\Controllers\Admin;

class Jurusan extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/jurusan.php');
$tampilForm = false;
$item = null;
$formError = [];
$iconList = ['code' => 'Kode (RPL)', 'network' => 'Jaringan (TKJ)', 'design' => 'Desain (DKV)', 'car' => 'Mobil (TKRO)', 'motor' => 'Motor (TBSM)', 'calc' => 'Kalkulator (AKL)'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');
    if ($mode === 'hapus') {
        konten_jurusan_hapus((int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', 'Jurusan berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $name = trim((string)($_POST['name'] ?? ''));
        $shortName = strtoupper(trim((string)($_POST['short_name'] ?? '')));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $icon = trim((string)($_POST['icon'] ?? ''));
        $akreditasi = strtoupper(trim((string)($_POST['akreditasi'] ?? '')));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $detail = trim((string)($_POST['detail'] ?? ''));
        $prospek = trim((string)($_POST['prospek'] ?? ''));

        if ($slug === '') $slug = konten_slug($name);

        $errors = [];
        if (mb_strlen($name) < 5) $errors[] = 'Nama jurusan minimal 5 karakter.';
        if ($shortName === '') $errors[] = 'Singkatan jurusan wajib diisi (mis. RPL).';
        if (!isset($iconList[$icon])) $errors[] = 'Pilih ikon yang valid.';
        if ($akreditasi === '') $errors[] = 'Akreditasi wajib diisi.';
        if (mb_strlen($deskripsi) < 10) $errors[] = 'Deskripsi singkat minimal 10 karakter.';

        foreach (konten_jurusan() as $j) {
            if ((int)$j['id'] !== (int)$id && ($j['slug'] ?? '') === $slug) {
                $errors[] = 'Slug sudah dipakai jurusan lain — ubah sedikit, mis. tambahkan angka.';
                break;
            }
        }

        $image = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'jurusan');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $image = $up['path'];

        if (!$errors) {
            konten_jurusan_simpan([
                'name' => $name, 'short_name' => $shortName, 'slug' => $slug, 'icon' => $icon,
                'akreditasi' => $akreditasi, 'deskripsi' => $deskripsi, 'detail' => $detail,
                'prospek' => $prospek, 'image' => $image,
            ], $id);
            admin_flash_set('sukses', 'Jurusan berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = ['id' => $id, 'name' => $name, 'short_name' => $shortName, 'slug' => $slug, 'icon' => $icon,
                 'akreditasi' => $akreditasi, 'deskripsi' => $deskripsi, 'detail' => $detail, 'prospek' => $prospek, 'image' => $image];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'name' => '', 'short_name' => '', 'slug' => '', 'icon' => 'code',
                 'akreditasi' => 'A', 'deskripsi' => '', 'detail' => '', 'prospek' => '', 'image' => ''];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_jurusan() as $j) {
            if ((int)$j['id'] === $id) { $item = $j; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Jurusan tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/jurusan', get_defined_vars());
    }
}
