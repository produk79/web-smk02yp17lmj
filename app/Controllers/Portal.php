<?php

namespace App\Controllers;

class Portal extends BaseController
{
    public function index()
    {
        user_session_start();

        if (! user_login_cek()) {
            return redirect()->to(url_pages('login.php'));
        }

        $u = user_sekarang();
        if (in_array($u['role'], ['administrator', 'tu', 'guru'], true)) {
            return redirect()->to(base_path('/admin/index.php'));
        }

        if (! user_portal_boleh('portal')) {
            return view('pages/portal-denied', ['pageTitle' => 'Akses Dibatasi']);
        }

        $errors = [];
        $sukses = '';

        // Ubah password
        if ($this->request->getMethod() === 'POST' && $this->request->getPost('mode') === 'password') {
            if (! user_portal_boleh('portal-password')) {
                $errors[] = 'Akun Anda tidak memiliki izin mengubah password.';
            } else {
                $lama = (string) $this->request->getPost('password_lama');
                $baru = (string) $this->request->getPost('password_baru');
                $akun = users_cari_email($u['email']);
                if (! $akun || ! password_verify($lama, (string) ($akun['password'] ?? ''))) {
                    $errors[] = 'Password lama salah.';
                } elseif (strlen($baru) < 6) {
                    $errors[] = 'Password baru minimal 6 karakter.';
                } else {
                    users_ubah_password($u['email'], $baru);
                    $sukses = 'Password berhasil diubah.';
                }
            }
        }

        $calon      = ($u['role'] === 'calon') ? pendaftar_cari_email($u['email']) : null;
        $pengumuman = get_posts('pengumuman', 5);
        $agenda     = get_agenda(4);

        $statusLabel = ['pending' => 'Menunggu Verifikasi', 'lolos' => 'Lolos Seleksi', 'belum_lolos' => 'Belum Lolos'];
        $statusKelas = ['pending' => 'badge-status-pending', 'lolos' => 'badge-status-lolos', 'belum_lolos' => 'badge-status-belum'];
        $bayarLabel  = ['lunas' => 'Administrasi: Lunas', 'belum' => 'Administrasi: Belum Lunas'];
        $bayarKelas  = ['lunas' => 'badge-bayar-lunas', 'belum' => 'badge-bayar-belum'];

        $pageTitle = 'Portal ' . user_label_role($u['role']);

        return view('pages/portal', get_defined_vars());
    }
}
