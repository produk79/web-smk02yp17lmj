<?php

namespace App\Controllers\Admin;

class Sekolah extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);

$baseUrl = base_path('/admin/sekolah.php');
$info = sekolah_info();
$errors = [];

$ikonList = [
    'instagram' => 'Instagram',
    'youtube'   => 'YouTube',
    'facebook'  => 'Facebook',
    'tiktok'    => 'TikTok',
    'whatsapp'  => 'WhatsApp',
    'twitter'   => 'Twitter / X',
    'linkedin'  => 'LinkedIn',
    'telegram'  => 'Telegram',
    'website'   => 'Website / Lainnya',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) {
        admin_flash_set('gagal', 'Sesi berakhir, silakan ulangi.');
        header('Location: ' . $baseUrl);
        exit;
    }

    $nama      = trim((string)($_POST['nama'] ?? ''));
    $alamat    = trim((string)($_POST['alamat'] ?? ''));
    $provinsi  = trim((string)($_POST['provinsi'] ?? ''));
    $kotaKab   = trim((string)($_POST['kota_kab'] ?? ''));
    $kecamatan = trim((string)($_POST['kecamatan'] ?? ''));
    $kelurahan = trim((string)($_POST['kelurahan'] ?? ''));
    $telepon   = trim((string)($_POST['telepon'] ?? ''));
    $email     = trim((string)($_POST['email'] ?? ''));
    $latitude  = trim((string)($_POST['latitude'] ?? ''));
    $longitude = trim((string)($_POST['longitude'] ?? ''));
    $mapsUrl   = trim((string)($_POST['maps_url'] ?? ''));
    $mapsEmbed = trim((string)($_POST['maps_embed'] ?? ''));
    $logo = trim((string)($_POST['logo_lama'] ?? ($info['logo'] ?? '')));
    $favicon = trim((string)($_POST['favicon_lama'] ?? ($info['favicon'] ?? '')));

    if (mb_strlen($nama) < 3) $errors[] = 'Nama sekolah minimal 3 karakter.';
    if ($alamat === '') $errors[] = 'Alamat sekolah wajib diisi.';
    if ($provinsi === '') $errors[] = 'Provinsi sekolah wajib diisi.';
    if ($kotaKab === '') $errors[] = 'Kota/Kabupaten sekolah wajib diisi.';
    if ($kecamatan === '') $errors[] = 'Kecamatan sekolah wajib diisi.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email sekolah tidak valid.';
    if ($latitude !== '' && !is_numeric($latitude)) $errors[] = 'Koordinat lintang (latitude) harus berupa angka, mis. -7.9666.';
    if ($longitude !== '' && !is_numeric($longitude)) $errors[] = 'Koordinat bujur (longitude) harus berupa angka, mis. 112.6326.';
    if ($mapsUrl !== '' && !preg_match('#^https?://#i', $mapsUrl)) $errors[] = 'URL Google Maps harus diawali http:// atau https://.';
    if ($mapsEmbed !== '' && !preg_match('#^https?://#i', $mapsEmbed)) $errors[] = 'URL embed peta harus diawali http:// atau https://.';
    $logoUpload = admin_upload_brand_asset($_FILES['logo_baru'] ?? null, 'logo-sekolah');
    $faviconUpload = admin_upload_brand_asset($_FILES['favicon_baru'] ?? null, 'favicon-sekolah');
    if (isset($logoUpload['error'])) $errors[] = $logoUpload['error']; elseif (isset($logoUpload['path'])) $logo = $logoUpload['path'];
    if (isset($faviconUpload['error'])) $errors[] = $faviconUpload['error']; elseif (isset($faviconUpload['path'])) $favicon = $faviconUpload['path'];

    $sosmed = [];
    $namaSosmed = (array)($_POST['sosmed_nama'] ?? []);
    $urlSosmed  = (array)($_POST['sosmed_url'] ?? []);
    $ikonSosmed = (array)($_POST['sosmed_ikon'] ?? []);
    foreach ($namaSosmed as $i => $sn) {
        $sn = trim((string)$sn);
        $su = trim((string)($urlSosmed[$i] ?? ''));
        $si = trim((string)($ikonSosmed[$i] ?? 'website'));
        if ($sn === '' && $su === '') continue;
        if ($sn === '') $errors[] = 'Nama media sosial baris ' . ($i + 1) . ' wajib diisi.';
        if ($su === '') {
            $errors[] = 'URL media sosial ' . ($sn !== '' ? $sn : ('baris ' . ($i + 1))) . ' wajib diisi.';
        } elseif (!preg_match('#^(https?://|mailto:)#i', $su)) {
            $errors[] = 'URL media sosial ' . ($sn !== '' ? $sn : ('baris ' . ($i + 1))) . ' harus diawali http://, https://, atau mailto:.';
        }
        if (!isset($ikonList[$si])) $si = 'website';
        $sosmed[] = ['nama' => $sn ?: $su, 'url' => $su, 'ikon' => $si];
    }

    $info = [
        'nama' => $nama, 'alamat' => $alamat, 'provinsi' => $provinsi, 'kota_kab' => $kotaKab, 'kecamatan' => $kecamatan, 'kelurahan' => $kelurahan, 'telepon' => $telepon, 'email' => $email,
        'latitude' => $latitude, 'longitude' => $longitude,
        'maps_url' => $mapsUrl, 'maps_embed' => $mapsEmbed, 'logo' => $logo, 'favicon' => $favicon, 'sosmed' => $sosmed,
    ];

    if (!$errors) {
        try {
            sekolah_simpan($info);
            admin_flash_set('sukses', 'Data sekolah berhasil disimpan.');
            header('Location: ' . $baseUrl);
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Gagal menyimpan data sekolah: ' . $e->getMessage();
        }
    }
}

$sosmedTampil = $info['sosmed'] ?? [];
if (!is_array($sosmedTampil)) $sosmedTampil = [];
$previewEmbed = sekolah_maps_embed($info);

        return view('admin/sekolah', get_defined_vars());
    }
}
