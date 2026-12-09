<?php

namespace App\Controllers\Admin;

class Pengguna extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator']);

$baseUrl = base_path('/admin/pengguna.php');
$errors = [];
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $errors[] = 'Sesi berakhir, silakan coba lagi.';
    } else {
        $mode = (string)($_POST['mode'] ?? '');

        if ($mode === 'tambah') {
            $nama = trim((string)($_POST['nama'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $username = strtolower(trim((string)($_POST['username'] ?? '')));
            $password = (string)($_POST['password'] ?? '');
            $role = (string)($_POST['role'] ?? '');

            if (mb_strlen($nama) < 3) $errors[] = 'Nama minimal 3 karakter.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
            if (users_cari_email($email)) $errors[] = 'Email sudah dipakai akun lain.';
            if ($username !== '') {
                if (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
                    $errors[] = 'Username hanya boleh huruf kecil, angka, garis bawah (4—20 karakter).';
                } elseif (users_cari_username($username)) {
                    $errors[] = 'Username sudah dipakai akun lain.';
                }
            }
            if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
            if (!in_array($role, ['tu', 'guru', 'siswa', 'calon'], true)) $errors[] = 'Pilih peran yang valid.';

            if (!$errors) {
                users_tambah($email, $password, $nama, $role, $username);
                $sukses = 'Akun ' . $email . ' (' . user_label_role($role) . ') berhasil dibuat.';
            }
        } elseif ($mode === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            $u = user_sekarang();
            $target = null;
            foreach (users_daftar() as $x) {
                if ((int)$x['id'] === $id) { $target = $x; break; }
            }
            if (!$target) {
                $errors[] = 'Akun tidak ditemukan.';
            } elseif ((int)$target['id'] === (int)$u['id']) {
                $errors[] = 'Tidak bisa menghapus akun sendiri.';
            } elseif ($target['role'] === 'administrator') {
                $errors[] = 'Akun administrator bawaan tidak bisa dihapus.';
            } else {
                users_hapus($id);
                $sukses = 'Akun ' . $target['email'] . ' dihapus.';
            }
        } elseif ($mode === 'reset') {
            $id = (int)($_POST['id'] ?? 0);
            $password = (string)($_POST['password'] ?? '');
            $target = null;
            foreach (users_daftar() as $x) {
                if ((int)$x['id'] === $id) { $target = $x; break; }
            }
            if (!$target) {
                $errors[] = 'Akun tidak ditemukan.';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password baru minimal 6 karakter.';
            } else {
                users_ubah_password($target['email'], $password);
                $sukses = 'Password ' . $target['email'] . ' berhasil direset.';
            }
        }
    }
}

$users = users_daftar();
$tampilForm = qs('aksi') === 'baru' || (!empty($errors) && ($_POST['mode'] ?? '') === 'tambah');

        return view('admin/pengguna', get_defined_vars());
    }
}
