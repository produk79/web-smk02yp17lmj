<?php

namespace App\Controllers;

class Kontak extends BaseController
{
    public function index()
    {

$pageTitle = 'Kontak';
$activeNav = 'kontak.php';
$sekolah = sekolah_info();
$sosmedSekolah = $sekolah['sosmed'] ?? [];

$notif = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $isi    = trim($_POST['isi'] ?? '');
    $jebakan = $_POST['website'] ?? ''; // honeypot anti-spam

    if ($jebakan !== '') {
        $error = 'Pesan gagal terkirim. Silakan coba lagi.';
    } elseif ($nama === '' || $email === '' || $isi === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Mohon lengkapi semua kolom dengan benar (termasuk alamat email yang valid).';
    } elseif (mb_strlen($isi) < 10) {
        $error = 'Pesan terlalu pendek (minimal 10 karakter).';
    } else {
        try {
            simpan_pesan($nama, $email, $subjek, $isi);
            $notif = 'Terima kasih, ' . e($nama) . '! Pesan Anda telah kami terima dan akan dibalas maksimal 2×24 jam kerja.';
        } catch (Exception $ex) {
            $error = 'Pesan gagal disimpan: ' . $ex->getMessage();
        }
    }
}



        return view('pages/kontak', get_defined_vars());
    }
}
