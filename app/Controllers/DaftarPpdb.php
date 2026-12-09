<?php

namespace App\Controllers;

class DaftarPpdb extends BaseController
{
    public function index()
    {

user_session_start();

$pageTitle = 'Formulir PPDB';
$activeNav = 'ppdb.php';

$jurusanList = get_jurusan();
$provinsiList = daftar_provinsi();
$jalurPpdb = konten_jenis_ppdb();
if (!$jalurPpdb) {
    $jalurPpdb = [
        ['nama' => 'Reguler', 'ikon' => '📋'],
        ['nama' => 'Prestasi', 'ikon' => '🏆'],
        ['nama' => 'Afirmasi', 'ikon' => '🤝'],
    ];
}
$namaJalur = array_values(array_filter(array_map(fn($j) => (string)($j['nama'] ?? ''), $jalurPpdb)));

$errors = [];
$notif = null;
$sukses = null;
$old = [];

// Token CSRF
if (empty($_SESSION['csrf_ppdb'])) {
    $_SESSION['csrf_ppdb'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_ppdb'];

function ambil($key, $default = '') {
    return trim((string)($_POST[$key] ?? $default));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    // --- Keamanan dasar ---
    if (($_POST['website'] ?? '') !== '') {
        $errors[] = 'Pendaftaran ditolak (spam terdeteksi).';
    }
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        $errors[] = 'Sesi form kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
    }

    // --- Data Calon Siswa ---
    $nama = ambil('nama_lengkap');
    $nisn = ambil('nisn');
    $jk   = ambil('jenis_kelamin');
    $tempatLahir = ambil('tempat_lahir');
    $tanggalLahir = ambil('tanggal_lahir');
    $asalSekolah = ambil('asal_sekolah');
    $noHp = ambil('no_hp');
    $email = ambil('email');
    $username = strtolower(ambil('username'));
    $password = ambil('password');

    if (mb_strlen($nama) < 3) $errors[] = 'Nama lengkap wajib diisi (minimal 3 huruf).';
    if (!preg_match('/^\d{10}$/', $nisn)) $errors[] = 'NISN harus 10 digit angka.';
    if (!in_array($jk, ['L', 'P'], true)) $errors[] = 'Pilih jenis kelamin.';
    if ($tempatLahir === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($tanggalLahir === '' || strtotime($tanggalLahir) === false) {
        $errors[] = 'Tanggal lahir wajib diisi dengan format yang benar.';
    } elseif (strtotime($tanggalLahir) > time()) {
        $errors[] = 'Tanggal lahir tidak boleh di masa depan.';
    }
    if ($asalSekolah === '') $errors[] = 'Asal sekolah wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $noHp))) $errors[] = 'No. HP siswa harus 10—14 digit angka.';
    if ($email === '') {
        $errors[] = 'Email wajib diisi — dipakai untuk login ke portal calon siswa.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    } elseif (users_cari_email($email)) {
        $errors[] = 'Email sudah terdaftar. Silakan login dengan email tersebut.';
    }
    if ($username === '') {
        $errors[] = 'Buat username untuk login ke portal (4—20 karakter).';
    } elseif (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
        $errors[] = 'Username hanya boleh huruf kecil, angka, dan garis bawah (4—20 karakter).';
    } elseif (users_cari_username($username)) {
        $errors[] = 'Username sudah dipakai. Silakan pilih username lain.';
    }
    if ($password === '' || strlen($password) < 6) {
        $errors[] = 'Buat password untuk akun Anda (minimal 6 karakter).';
    }

    // --- Alamat Lengkap ---
    $provinsi = ambil('provinsi');
    $kabKota = ambil('kab_kota');
    $kecamatan = ambil('kecamatan');
    $kelurahan = ambil('kelurahan');
    $rtRw = ambil('rt_rw');
    $kodePos = ambil('kode_pos');
    $alamatLengkap = ambil('alamat_lengkap');

    if (!in_array($provinsi, $provinsiList, true)) $errors[] = 'Pilih provinsi tempat tinggal.';
    if ($kabKota === '') $errors[] = 'Kabupaten/Kota wajib diisi.';
    if ($kecamatan === '') $errors[] = 'Kecamatan wajib diisi.';
    if ($kelurahan === '') $errors[] = 'Kelurahan/Desa wajib diisi.';
    if ($rtRw === '') $errors[] = 'RT/RW wajib diisi (contoh: 003/005).';
    if (!preg_match('/^\d{5}$/', $kodePos)) $errors[] = 'Kode pos harus 5 digit angka.';
    if (mb_strlen($alamatLengkap) < 10) $errors[] = 'Alamat lengkap wajib diisi (minimal 10 karakter).';

    // --- Orang Tua ---
    $namaAyah = ambil('nama_ayah');
    $pekerjaanAyah = ambil('pekerjaan_ayah');
    $hpAyah = ambil('hp_ayah');
    $namaIbu = ambil('nama_ibu');
    $pekerjaanIbu = ambil('pekerjaan_ibu');
    $hpIbu = ambil('hp_ibu');

    if (mb_strlen($namaAyah) < 3) $errors[] = 'Nama ayah/wali wajib diisi.';
    if ($pekerjaanAyah === '') $errors[] = 'Pekerjaan ayah wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $hpAyah))) $errors[] = 'No. HP ayah harus 10—14 digit angka.';
    if (mb_strlen($namaIbu) < 3) $errors[] = 'Nama ibu/wali wajib diisi.';
    if ($pekerjaanIbu === '') $errors[] = 'Pekerjaan ibu wajib diisi.';
    if (!preg_match('/^[0-9]{10,14}$/', preg_replace('/[^0-9]/', '', $hpIbu))) $errors[] = 'No. HP ibu harus 10—14 digit angka.';

    // --- Minat & Bakat, Jurusan ---
    $hobi = ambil('hobi');
    $minatBakat = ambil('minat_bakat');
    $jalur = ambil('jalur');
    $jurusan1 = ambil('jurusan_1');
    $jurusan2 = ambil('jurusan_2');

    $slugJurusan = array_column($jurusanList, 'slug');
    if ($hobi === '') $errors[] = 'Hobi wajib diisi.';
    if (mb_strlen($minatBakat) < 3) $errors[] = 'Minat & bakat wajib diisi.';
    if (!in_array($jalur, $namaJalur, true)) $errors[] = 'Pilih jalur pendaftaran.';
    if (!in_array($jurusan1, $slugJurusan, true)) $errors[] = 'Pilih kompetensi keahlian pilihan pertama.';
    if ($jurusan2 !== '' && !in_array($jurusan2, $slugJurusan, true)) $errors[] = 'Pilihan jurusan kedua tidak valid.';
    if ($jurusan2 === $jurusan1) $errors[] = 'Pilihan jurusan pertama dan kedua tidak boleh sama.';
    if (empty($_POST['pernyataan'])) $errors[] = 'Anda harus menyetujui pernyataan kebenaran data.';

    // --- Berkas ---
    $fotoHasil = ['kosong' => true];
    $kkHasil = ['kosong' => true];
    if (!$errors) {
        $noBaru = nomor_pendaftaran_baru();
        $fotoHasil = proses_upload_file($_FILES['foto'] ?? null, true, 'Pas foto', $noBaru);
        $kkHasil = proses_upload_file($_FILES['kk'] ?? null, false, 'Kartu Keluarga', $noBaru);
        if (isset($fotoHasil['error'])) $errors[] = $fotoHasil['error'];
        if (isset($kkHasil['error'])) $errors[] = $kkHasil['error'];
    }

    // --- Simpan ---
    if (!$errors) {
        try {
            $data = [
                'no_pendaftaran' => $noBaru,
                'nama_lengkap' => $nama, 'nisn' => $nisn, 'jenis_kelamin' => $jk,
                'tempat_lahir' => $tempatLahir, 'tanggal_lahir' => $tanggalLahir,
                'asal_sekolah' => $asalSekolah, 'provinsi' => $provinsi, 'kab_kota' => $kabKota,
                'kecamatan' => $kecamatan, 'kelurahan' => $kelurahan, 'rt_rw' => $rtRw,
                'kode_pos' => $kodePos, 'alamat_lengkap' => $alamatLengkap,
                'no_hp' => $noHp, 'email' => $email, 'username' => $username, 'jalur' => $jalur,
                'jurusan_1' => $jurusan1, 'jurusan_2' => $jurusan2,
                'nama_ayah' => $namaAyah, 'pekerjaan_ayah' => $pekerjaanAyah, 'hp_ayah' => $hpAyah,
                'nama_ibu' => $namaIbu, 'pekerjaan_ibu' => $pekerjaanIbu, 'hp_ibu' => $hpIbu,
                'hobi' => $hobi, 'minat_bakat' => $minatBakat,
                'foto' => $fotoHasil['path'] ?? '', 'kk' => $kkHasil['path'] ?? '',
            ];
            $hasil = simpan_pendaftar($data);
            users_tambah($email, $password, $nama, 'calon', $username);
            $sukses = [
                'no' => $noBaru,
                'nama' => $nama,
                'jurusan' => $jurusan1,
            ];
        } catch (Exception $ex) {
            $errors[] = 'Data gagal disimpan: ' . $ex->getMessage();
        }
    }
}



        return view('pages/daftar-ppdb', get_defined_vars());
    }
}
