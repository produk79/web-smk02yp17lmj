<?php

namespace App\Controllers\Admin;

class Artikel extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$kategori = qs('kategori', 'berita');
if (!in_array($kategori, ['berita', 'pengumuman'], true)) $kategori = 'berita';
$label = $kategori === 'berita' ? 'Berita' : 'Pengumuman';
$baseUrl = base_path('/admin/artikel.php?kategori=' . $kategori);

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
        konten_post_hapus($kategori, (int)($_POST['id'] ?? 0));
        admin_flash_set('sukses', $label . ' berhasil dihapus.');
        header('Location: ' . $baseUrl);
        exit;
    }
    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $judul = trim((string)($_POST['judul'] ?? ''));
        $ringkasan = trim((string)($_POST['ringkasan'] ?? ''));
        $kontenIsi = trim((string)($_POST['konten'] ?? ''));
        $penulis = trim((string)($_POST['penulis'] ?? '')) ?: 'Humas ' . SITE_SHORT;
        $tanggal = str_replace('T', ' ', trim((string)($_POST['tanggal'] ?? '')));
        if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $tanggal)) $tanggal .= ':00';
        if (!strtotime($tanggal)) $tanggal = date('Y-m-d H:i:s');

        $errors = [];
        if (mb_strlen($judul) < 5) $errors[] = 'Judul minimal 5 karakter.';
        if ($ringkasan === '') $errors[] = 'Ringkasan wajib diisi.';
        if (mb_strlen(strip_tags($kontenIsi)) < 20) $errors[] = 'Isi konten minimal 20 karakter.';

        $gambar = trim((string)($_POST['gambar_lama'] ?? ''));
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'artikel');
        if (isset($up['error'])) $errors[] = $up['error'];
        elseif (isset($up['path'])) $gambar = $up['path'];

        if (!$errors) {
            konten_post_simpan($kategori, [
                'title' => $judul,
                'excerpt' => $ringkasan,
                'content' => $kontenIsi,
                'image' => $gambar,
                'author' => $penulis,
                'published_at' => $tanggal,
            ], $id);
            admin_flash_set('sukses', $label . ' berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = [
            'id' => $id, 'title' => $judul, 'excerpt' => $ringkasan, 'content' => $kontenIsi,
            'image' => $gambar, 'author' => $penulis, 'published_at' => $tanggal,
        ];
        $formError = $errors;
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = [
            'id' => null, 'title' => '', 'excerpt' => '', 'content' => '',
            'image' => '', 'author' => 'Humas ' . SITE_SHORT, 'published_at' => date('Y-m-d H:i:s'),
        ];
    } elseif ($aksi === 'edit') {
        $item = konten_post_by_id($kategori, (int)qs('id'));
        if (!$item) {
            admin_flash_set('gagal', $label . ' tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

        return view('admin/artikel', get_defined_vars());
    }
}
