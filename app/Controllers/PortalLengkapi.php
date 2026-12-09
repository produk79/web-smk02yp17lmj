<?php

namespace App\Controllers;

class PortalLengkapi extends BaseController
{
    public function index()
    {
user_session_start();

if (!user_login_cek() || user_role() !== 'calon') {
    header('Location: ' . url_pages('login.php'));
    exit;
}
if (!user_portal_boleh('portal-lengkapi')) {
    header('Location: ' . url_pages('portal.php'));
    exit;
}
$u = user_sekarang();
$calon = pendaftar_cari_email($u['email']);
if (!$calon) {
    header('Location: ' . url_pages('portal.php'));
    exit;
}

$provinsiList = daftar_provinsi();
$errors = [];
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nisn' => trim((string)($_POST['nisn'] ?? '')),
        'asal_sekolah' => trim((string)($_POST['asal_sekolah'] ?? '')),
        'tempat_lahir' => trim((string)($_POST['tempat_lahir'] ?? '')),
        'tanggal_lahir' => trim((string)($_POST['tanggal_lahir'] ?? '')),
        'provinsi' => trim((string)($_POST['provinsi'] ?? '')),
        'kab_kota' => trim((string)($_POST['kab_kota'] ?? '')),
        'kecamatan' => trim((string)($_POST['kecamatan'] ?? '')),
        'kelurahan' => trim((string)($_POST['kelurahan'] ?? '')),
        'rt_rw' => trim((string)($_POST['rt_rw'] ?? '')),
        'kode_pos' => trim((string)($_POST['kode_pos'] ?? '')),
        'alamat_lengkap' => trim((string)($_POST['alamat_lengkap'] ?? '')),
        'nama_ayah' => trim((string)($_POST['nama_ayah'] ?? '')),
        'pekerjaan_ayah' => trim((string)($_POST['pekerjaan_ayah'] ?? '')),
        'hp_ayah' => trim((string)($_POST['hp_ayah'] ?? '')),
        'nama_ibu' => trim((string)($_POST['nama_ibu'] ?? '')),
        'pekerjaan_ibu' => trim((string)($_POST['pekerjaan_ibu'] ?? '')),
        'hp_ibu' => trim((string)($_POST['hp_ibu'] ?? '')),
        'hobi' => trim((string)($_POST['hobi'] ?? '')),
        'minat_bakat' => trim((string)($_POST['minat_bakat'] ?? '')),
    ];

    if (!preg_match('/^\d{10}$/', $data['nisn'])) $errors[] = 'NISN harus 10 digit angka.';
    if ($data['asal_sekolah'] === '') $errors[] = 'Asal sekolah wajib diisi.';
    if ($data['tempat_lahir'] === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($data['tanggal_lahir'] === '' || strtotime($data['tanggal_lahir']) === false || strtotime($data['tanggal_lahir']) > time()) {
        $errors[] = 'Tanggal lahir tidak valid.';
    }
    if (!in_array($data['provinsi'], $provinsiList, true)) $errors[] = 'Pilih provinsi tempat tinggal.';
    if ($data['kab_kota'] === '' || $data['kecamatan'] === '' || $data['kelurahan'] === '') {
        $errors[] = 'Kabupaten/Kota, kecamatan, dan kelurahan wajib diisi.';
    }
    if ($data['rt_rw'] === '') $errors[] = 'RT/RW wajib diisi (contoh: 003/005).';
    if (!preg_match('/^\d{5}$/', $data['kode_pos'])) $errors[] = 'Kode pos harus 5 digit angka.';
    if (mb_strlen($data['alamat_lengkap']) < 10) $errors[] = 'Alamat lengkap wajib diisi (minimal 10 karakter).';
    if (mb_strlen($data['nama_ayah']) < 3 || mb_strlen($data['nama_ibu']) < 3) $errors[] = 'Nama ayah dan ibu wajib diisi.';
    if ($data['pekerjaan_ayah'] === '' || $data['pekerjaan_ibu'] === '') $errors[] = 'Pekerjaan ayah dan ibu wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $data['hp_ayah']))) $errors[] = 'No. HP ayah harus 10—14 digit.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $data['hp_ibu']))) $errors[] = 'No. HP ibu harus 10—14 digit.';

    // Unggah berkas (opsional — menggantikan berkas lama)
    if (!$errors) {
        $fotoHasil = proses_upload_file($_FILES['foto'] ?? null, false, 'Pas foto', $calon['no_pendaftaran'] ?? 'calon');
        $kkHasil = proses_upload_file($_FILES['kk'] ?? null, false, 'Kartu Keluarga', $calon['no_pendaftaran'] ?? 'calon');
        if (isset($fotoHasil['error'])) $errors[] = $fotoHasil['error'];
        if (isset($kkHasil['error'])) $errors[] = $kkHasil['error'];
        if (isset($fotoHasil['path'])) $data['foto'] = $fotoHasil['path'];
        if (isset($kkHasil['path'])) $data['kk'] = $kkHasil['path'];
    }

    if (!$errors) {
        try {
            pendaftar_update($u['email'], $data);
            $sukses = true;
            $calon = array_merge($calon, $data);
        } catch (Exception $ex) {
            $errors[] = 'Data gagal disimpan: ' . $ex->getMessage();
        }
    }
}

$v = fn($k) => $calon[$k] ?? ($_POST[$k] ?? '');

$pageTitle = 'Lengkapi Data';


        return view('pages/portal-lengkapi', get_defined_vars());
    }
}
