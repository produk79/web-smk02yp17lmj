<?php

namespace App\Controllers\Admin;

class PpdbJalur extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/ppdb-jalur.php');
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
            admin_flash_set('gagal', 'Jalur PPDB tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        try {
            konten_jenis_ppdb_hapus($id);
            admin_flash_set('sukses', 'Jalur PPDB berhasil dihapus.');
        } catch (Throwable $e) {
            admin_flash_set('gagal', 'Gagal menghapus jalur PPDB: ' . $e->getMessage());
        }
        header('Location: ' . $baseUrl);
        exit;
    }

    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $nama = trim((string)($_POST['nama'] ?? ''));
        $ikon = trim((string)($_POST['ikon'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $syarat = trim((string)($_POST['syarat'] ?? ''));
        $biayaMode = ((string)($_POST['biaya_mode'] ?? 'gratis')) === 'nominal' ? 'nominal' : 'gratis';
        $biayaNominal = (int)($_POST['biaya_nominal'] ?? 0);
        $urutan = (int)($_POST['urutan'] ?? 0);

        $errors = [];
        if (mb_strlen($nama) < 3) $errors[] = 'Nama jalur minimal 3 karakter.';
        if ($deskripsi === '') $errors[] = 'Deskripsi jalur wajib diisi.';
        if ($biayaMode === 'nominal' && $biayaNominal < 0) $errors[] = 'Biaya tidak boleh negatif.';

        if (!$errors) {
            try {
                konten_jenis_ppdb_simpan([
                    'nama' => $nama,
                    'ikon' => $ikon,
                    'deskripsi' => $deskripsi,
                    'syarat' => $syarat,
                    'biaya_mode' => $biayaMode,
                    'biaya_nominal' => $biayaNominal,
                    'urutan' => $urutan,
                ], $id);
                admin_flash_set('sukses', 'Jalur PPDB berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
                header('Location: ' . $baseUrl);
                exit;
            } catch (Throwable $e) {
                $errors[] = 'Gagal menyimpan jalur PPDB: ' . $e->getMessage();
            }
        }

        $tampilForm = true;
        $item = [
            'id' => $id, 'nama' => $nama, 'ikon' => $ikon, 'deskripsi' => $deskripsi,
            'syarat' => $syarat, 'biaya_mode' => $biayaMode, 'biaya_nominal' => $biayaNominal,
            'urutan' => $urutan,
        ];
        $formError = $errors;
    }
}

if (!$tampilForm) {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = [
            'id' => null, 'nama' => '', 'ikon' => '📋', 'deskripsi' => '', 'syarat' => '',
            'biaya_mode' => 'gratis', 'biaya_nominal' => 0,
            'urutan' => count(konten_jenis_ppdb()) + 1,
        ];
    } elseif ($aksi === 'edit') {
        $id = (int)qs('id');
        foreach (konten_jenis_ppdb() as $j) {
            if ((int)$j['id'] === $id) { $item = $j; break; }
        }
        if (!$item) {
            admin_flash_set('gagal', 'Jalur PPDB tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

$daftar = konten_jenis_ppdb();

        return view('admin/ppdb-jalur', get_defined_vars());
    }
}
