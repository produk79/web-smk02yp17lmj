<?php

namespace App\Controllers\Admin;

class HakAkses extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator'], 'hak-akses');

$baseUrl = base_path('/admin/hak-akses.php');
$features = admin_permission_features();
$permissions = admin_permission_all();
$portalFeatures = portal_permission_features();
$portalPermissions = portal_permission_all();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        $errors[] = 'Sesi berakhir, silakan muat ulang halaman.';
    } else {
        try {
            $mode = (string)($_POST['mode'] ?? '');
            if ($mode === 'portal') {
                $portalPermissions = portal_permission_save($_POST['izin_portal'] ?? []);
                admin_flash_set('sukses', 'Hak akses portal siswa dan calon siswa berhasil diperbarui.');
            } else {
                $permissions = admin_permission_save($_POST['izin'] ?? []);
                admin_flash_set('sukses', 'Hak akses TU dan Guru berhasil diperbarui.');
            }
            header('Location: ' . $baseUrl); exit;
        } catch (Throwable $e) {
            $errors[] = 'Gagal menyimpan hak akses: ' . $e->getMessage();
        }
    }
}

        return view('admin/hak-akses', get_defined_vars());
    }
}
