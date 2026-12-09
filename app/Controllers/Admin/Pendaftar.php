<?php

namespace App\Controllers\Admin;

class Pendaftar extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$no = trim((string)($_GET['no'] ?? ''));

// Ubah status seleksi & verifikasi administrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'status') {
    $noStatus = trim((string)($_POST['no'] ?? ''));
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan coba lagi.');
    } else {
        $status = (string)($_POST['status'] ?? '');
        $bayar  = (string)($_POST['status_bayar'] ?? '');
        $nominal = (int)($_POST['payment_nominal'] ?? 0);
        $paymentDate = trim((string)($_POST['payment_date'] ?? ''));
        $paymentNote = trim((string)($_POST['payment_note'] ?? ''));
        if ($noStatus !== '') {
            if (in_array($status, ['pending', 'lolos', 'belum_lolos'], true)) {
                pendaftar_set_status($noStatus, $status);
            }
            if (in_array($bayar, ['lunas', 'belum'], true)) {
                pendaftar_set_pembayaran($noStatus, $bayar, $nominal, $paymentDate, $paymentNote);
            }
            admin_flash_set('sukses', 'Status pendaftar ' . $noStatus . ' berhasil diperbarui.');
        }
    }
    header('Location: ' . base_path('/admin/pendaftar.php') . ($noStatus !== '' ? '?no=' . rawurlencode($noStatus) : ''));
    exit;
}

$statusLabel = ['pending' => 'Menunggu Verifikasi', 'lolos' => 'Lolos Seleksi', 'belum_lolos' => 'Belum Lolos'];
$statusKelas = ['pending' => 'badge-status-pending', 'lolos' => 'badge-status-lolos', 'belum_lolos' => 'badge-status-belum'];
$bayarLabel  = ['lunas' => 'Lunas', 'belum' => 'Belum Lunas'];
$bayarKelas  = ['lunas' => 'badge-bayar-lunas', 'belum' => 'badge-bayar-belum'];

if ($no !== '') {
    $detail = pendaftar_by_no($no);
    if (!$detail) {
        admin_flash_set('gagal', 'Pendaftar dengan nomor "' . $no . '" tidak ditemukan.');
        header('Location: ' . base_path('/admin/pendaftar.php'));
        exit;
    }

        return view('admin/pendaftar-detail', get_defined_vars());
    }

    $daftar = pendaftar_daftar();

        return view('admin/pendaftar', get_defined_vars());
    }
}
