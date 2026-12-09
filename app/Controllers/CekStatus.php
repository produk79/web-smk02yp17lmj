<?php

namespace App\Controllers;

class CekStatus extends BaseController
{
    public function index()
    {
user_session_start();

$pageTitle = 'Cek Status Pendaftaran';
$activeNav = 'ppdb.php';

if (!isset($_SESSION['csrf_cek'])) {
    $_SESSION['csrf_cek'] = bin2hex(random_bytes(16));
}

$hasil = null;
$cari  = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_cek'], (string)($_POST['csrf'] ?? ''))) {
        $error = 'Sesi form kedaluwarsa. Silakan ulangi pencarian.';
    } else {
        $cari = strtoupper(trim((string)($_POST['kode'] ?? '')));
        if ($cari === '') {
            $error = 'Masukkan kode pendaftaran atau NISN terlebih dahulu.';
        } else {
            $hasil = pendaftar_by_no($cari);
            if (!$hasil) $hasil = pendaftar_cari_nisn($cari);
            if (!$hasil) {
                $error = 'Data tidak ditemukan. Periksa kembali kode pendaftaran atau NISN Anda.';
            }
        }
    }
}

$labelStatus = [
    'pending'      => 'Sedang Diproses',
    'lolos'        => 'Lolos Seleksi',
    'belum_lolos'  => 'Belum Lolos',
];
$labelBayar = [
    'lunas' => 'Lunas',
    'belum' => 'Belum Lunas',
];



        return view('pages/cek-status', get_defined_vars());
    }
}
