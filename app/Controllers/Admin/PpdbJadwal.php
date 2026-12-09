<?php

namespace App\Controllers\Admin;

class PpdbJadwal extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/ppdb-jadwal.php');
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
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            admin_flash_set('gagal', 'Jadwal PPDB tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        try {
            konten_jadwal_ppdb_hapus($id);
            admin_flash_set('sukses', 'Jadwal PPDB berhasil dihapus.');
        } catch (Throwable $e) {
            admin_flash_set('gagal', 'Gagal menghapus jadwal PPDB: ' . $e->getMessage());
        }
        header('Location: ' . $baseUrl);
        exit;
    }

    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $tahapan = trim((string)($_POST['tahapan'] ?? ''));
        $mulai = trim((string)($_POST['mulai'] ?? ''));
        $selesai = trim((string)($_POST['selesai'] ?? ''));
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($tahapan) < 3) $errors[] = 'Nama tahapan minimal 3 karakter.';
        if ($mulai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $mulai)) $errors[] = 'Tanggal mulai tidak valid.';
        if ($selesai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $selesai)) $errors[] = 'Tanggal selesai tidak valid.';
        if ($mulai !== '' && $selesai !== '' && $selesai < $mulai) $errors[] = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';

        if (!$errors) {
            try {
                konten_jadwal_ppdb_simpan([
                    'tahapan' => $tahapan,
                    'mulai' => $mulai,
                    'selesai' => $selesai,
                    'urutan' => $urutan,
                ], $id);
                admin_flash_set('sukses', 'Jadwal PPDB berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
                header('Location: ' . $baseUrl);
                exit;
            } catch (Throwable $e) {
                $errors[] = 'Gagal menyimpan jadwal PPDB: ' . $e->getMessage();
            }
        }

        $tampilForm = true;
        $item = [
            'id' => $id, 'tahapan' => $tahapan, 'mulai' => $mulai,
            'selesai' => $selesai, 'urutan' => $urutan,
        ];
        $formError = $errors;
    }
}

if (!$tampilForm) {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = ['id' => null, 'tahapan' => '', 'mulai' => '', 'selesai' => '', 'urutan' => count(konten_jadwal_ppdb()) + 1];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_jadwal_ppdb() as $j) {
            if ((int)$j['id'] === $id) { $item = $j; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Jadwal PPDB tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

$daftar = konten_jadwal_ppdb();

        return view('admin/ppdb-jadwal', get_defined_vars());
    }
}
