<?php

namespace App\Controllers\Admin;

class Karyawan extends BaseAdmin
{
    public function index()
    {
admin_require_login([], 'karyawan');

$baseUrl = base_path('/admin/karyawan.php');
$tampilForm = false;
$item = null;
$formError = [];

function karyawan_tanggal_valid($tanggal) {
    if (!is_string($tanggal) || $tanggal === '') return false;
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d instanceof DateTime && $d->format('Y-m-d') === $tanggal;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }
    $mode = (string)($_POST['mode'] ?? '');

    if ($mode === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $target = karyawan_cari($id);
        if (!$target) {
            admin_flash_set('gagal', 'Data karyawan tidak ditemukan.');
        } else {
            karyawan_hapus($id);
            admin_flash_set('sukses', 'Data karyawan "' . $target['nama'] . '" berhasil dihapus.');
        }
        header('Location: ' . $baseUrl);
        exit;
    }

    if ($mode === 'simpan') {
        $id = (int)($_POST['id'] ?? 0) ?: null;
        $data = [
            'no_induk' => trim((string)($_POST['no_induk'] ?? '')),
            'nama' => trim((string)($_POST['nama'] ?? '')),
            'jabatan' => trim((string)($_POST['jabatan'] ?? '')),
            'tgl_masuk' => trim((string)($_POST['tgl_masuk'] ?? '')),
            'tgl_berhenti' => trim((string)($_POST['tgl_berhenti'] ?? '')),
            'no_hp' => trim((string)($_POST['no_hp'] ?? '')),
            'email' => trim((string)($_POST['email'] ?? '')),
            'alamat' => trim((string)($_POST['alamat'] ?? '')),
            'status' => trim((string)($_POST['status'] ?? 'aktif')),
            'catatan' => trim((string)($_POST['catatan'] ?? '')),
        ];

        if ($data['no_induk'] === '') {
            $formError[] = 'Nomor induk wajib diisi.';
        } elseif (!preg_match('/^[A-Za-z0-9._\/-]{2,30}$/', $data['no_induk'])) {
            $formError[] = 'Nomor induk hanya boleh huruf, angka, titik, garis bawah, garis miring, dan strip (2—30 karakter).';
        } elseif (karyawan_cari_no_induk($data['no_induk'], (int)$id)) {
            $formError[] = 'Nomor induk sudah dipakai karyawan lain.';
        }
        if (mb_strlen($data['nama']) < 3) $formError[] = 'Nama karyawan minimal 3 karakter.';
        if (mb_strlen($data['jabatan']) < 2) $formError[] = 'Jabatan/posisi wajib diisi.';
        if (!karyawan_tanggal_valid($data['tgl_masuk'])) $formError[] = 'Tanggal masuk tidak valid (format YYYY-MM-DD).';
        if ($data['tgl_berhenti'] !== '') {
            if (!karyawan_tanggal_valid($data['tgl_berhenti'])) {
                $formError[] = 'Tanggal berhenti tidak valid (format YYYY-MM-DD).';
            } elseif (karyawan_tanggal_valid($data['tgl_masuk']) && $data['tgl_berhenti'] < $data['tgl_masuk']) {
                $formError[] = 'Tanggal berhenti tidak boleh lebih awal dari tanggal masuk.';
            }
        }
        if ($data['no_hp'] === '') {
            $formError[] = 'Nomor HP wajib diisi.';
        } elseif (!preg_match('/^[0-9+()\s-]{8,25}$/', $data['no_hp'])) {
            $formError[] = 'Nomor HP tidak valid (8—25 karakter, boleh angka, spasi, +, -, dan tanda kurung).';
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $formError[] = 'Alamat email tidak valid.';
        }
        if (!in_array($data['status'], ['aktif', 'nonaktif'], true)) {
            $formError[] = 'Status karyawan tidak valid.';
        }
        if ($data['tgl_berhenti'] !== '') $data['status'] = 'nonaktif';

        if (!$formError) {
            karyawan_simpan($data, $id);
            admin_flash_set('sukses', 'Data karyawan "' . $data['nama'] . '" berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
            header('Location: ' . $baseUrl);
            exit;
        }

        $tampilForm = true;
        $item = array_merge($data, ['id' => $id]);
    }
} else {
    $aksi = qs('aksi');
    if ($aksi === 'baru') {
        $tampilForm = true;
        $item = [
            'id' => null, 'no_induk' => '', 'nama' => '', 'jabatan' => '',
            'tgl_masuk' => date('Y-m-d'), 'tgl_berhenti' => '', 'no_hp' => '',
            'email' => '', 'alamat' => '', 'status' => 'aktif', 'catatan' => '',
        ];
    } elseif ($aksi === 'edit') {
        $item = karyawan_cari((int)qs('id'));
        if (!$item) {
            admin_flash_set('gagal', 'Data karyawan tidak ditemukan.');
            header('Location: ' . $baseUrl);
            exit;
        }
        $tampilForm = true;
    }
}

$filter = [
    'q' => trim((string)($_GET['q'] ?? '')),
    'status' => trim((string)($_GET['status'] ?? '')),
];
$daftar = karyawan_daftar($filter);
$total = karyawan_jumlah();
$totalAktif = karyawan_jumlah('aktif');
$totalNonaktif = karyawan_jumlah('nonaktif');

        return view('admin/karyawan', get_defined_vars());
    }
}
