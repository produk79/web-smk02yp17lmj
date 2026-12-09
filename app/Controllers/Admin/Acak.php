<?php

namespace App\Controllers\Admin;

class Acak extends BaseAdmin
{
    public function index()
    {
        admin_require_login(['administrator', 'tu']);

        if ($this->request->getMethod() !== 'POST' || ! admin_csrf_cek()) {
            admin_flash_set('gagal', 'Permintaan tidak valid.');

            return redirect()->to(base_path('/admin/index.php'));
        }

        konten_isi_acak();
        admin_flash_set('sukses', 'Seluruh konten berhasil diisi ulang secara acak. Lihat hasilnya di beranda!');

        return redirect()->to(base_path('/admin/index.php'));
    }
}
