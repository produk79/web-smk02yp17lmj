<?php
require_once __DIR__ . '/includes/auth.php';
admin_require_login(['administrator', 'tu']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !admin_csrf_cek()) {
    admin_flash_set('gagal', 'Permintaan tidak valid.');
    header('Location: ' . base_path('/admin/index.php'));
    exit;
}

konten_isi_acak();

admin_flash_set('sukses', 'Seluruh konten berhasil diisi ulang secara acak. Lihat hasilnya di beranda!');
header('Location: ' . base_path('/admin/index.php'));
exit;
