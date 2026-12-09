<?php
// Helper umum: URL, tanggal Indonesia, cuplikan teks


function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/**
 * Peta URL lama (pages/*.php dan admin/*.php) ke route CI4 yang baru.
 * Dipakai agar seluruh tautan lama di view tetap berfungsi tanpa ditulis ulang.
 */
function legacy_route_map() {
    return [
        'pages/index.php'              => '',
        'pages/profil.php'             => 'profil',
        'pages/jurusan.php'            => 'jurusan',
        'pages/berita.php'             => 'berita',
        'pages/berita-detail.php'      => 'berita/detail',
        'pages/pengumuman.php'         => 'pengumuman',
        'pages/pengumuman-detail.php'  => 'pengumuman/detail',
        'pages/galeri.php'             => 'galeri',
        'pages/ppdb.php'               => 'ppdb',
        'pages/daftar-ppdb.php'        => 'ppdb/daftar',
        'pages/cek-status.php'         => 'ppdb/cek-status',
        'pages/kontak.php'             => 'kontak',
        'pages/login.php'              => 'login',
        'pages/logout.php'             => 'logout',
        'pages/portal.php'             => 'portal',
        'pages/portal-lengkapi.php'    => 'portal/lengkapi',
        'lacak-pengunjung.php'         => 'lacak-pengunjung',
        'admin/index.php'              => 'admin',
        'admin/acak.php'               => 'admin/acak',
        'admin/agenda.php'             => 'admin/agenda',
        'admin/api-eksternal.php'      => 'admin/api-eksternal',
        'admin/artikel.php'            => 'admin/artikel',
        'admin/backup.php'             => 'admin/backup',
        'admin/galeri.php'             => 'admin/galeri',
        'admin/hak-akses.php'          => 'admin/hak-akses',
        'admin/hero.php'               => 'admin/hero',
        'admin/jurusan.php'            => 'admin/jurusan',
        'admin/karyawan.php'           => 'admin/karyawan',
        'admin/kegiatan.php'           => 'admin/kegiatan',
        'admin/login.php'              => 'login',
        'admin/logout.php'             => 'logout',
        'admin/mitra.php'              => 'admin/mitra',
        'admin/pendaftar.php'          => 'admin/pendaftar',
        'admin/pengguna.php'           => 'admin/pengguna',
        'admin/pengunjung.php'         => 'admin/pengunjung',
        'admin/pesan.php'              => 'admin/pesan',
        'admin/ppdb-jadwal.php'        => 'admin/ppdb-jadwal',
        'admin/ppdb-jalur.php'         => 'admin/ppdb-jalur',
        'admin/ppdb-laporan.php'       => 'admin/ppdb-laporan',
        'admin/ppdb.php'               => 'admin/ppdb',
        'admin/prestasi.php'           => 'admin/prestasi',
        'admin/profil.php'             => 'admin/profil',
        'admin/sambutan.php'           => 'admin/sambutan',
        'admin/sarana.php'             => 'admin/sarana',
        'admin/sekolah.php'            => 'admin/sekolah',
        'admin/server.php'             => 'admin/server',
        'admin/visi-misi.php'          => 'admin/visi-misi',
    ];
}

/** Ubah path lama menjadi URL route CI4. */
function legacy_url($path) {
    $path = ltrim(str_replace('\\', '/', (string)$path), '/');
    $query = '';
    $qpos = strpos($path, '?');
    if ($qpos !== false) {
        $query = substr($path, $qpos);
        $path  = substr($path, 0, $qpos);
    }

    $map = legacy_route_map();
    if (array_key_exists($path, $map)) {
        $route = $map[$path];
        return $route === '' ? base_url('/') : base_url($route) . $query;
    }

    return base_url($path) . $query;
}

/** URL absolut di dalam public/ (aset, unggahan, route lama). */
function base_path($path = '') {
    $path = (string)$path;
    if ($path === '' || $path === '/') {
        return base_url('/');
    }

    $clean = ltrim(str_replace('\\', '/', $path), '/');
    if (strpos($clean, 'pages/') === 0 || strpos($clean, 'admin/') === 0 || $clean === 'lacak-pengunjung.php') {
        return legacy_url($clean);
    }

    return base_url($clean);
}

function asset($p)      { return base_url('assets/' . ltrim((string)$p, '/')); }
function url_pages($p)  { return legacy_url('pages/' . ltrim((string)$p, '/')); }

/**
 * Path cookie yang aman untuk setcookie().
 * PHP menolak path yang mengandung spasi, koma, titik koma, kutip, atau karakter
 * kontrol — misalnya folder proyek "web smk". Setiap segmen di-encode agar tetap
 * cocok dengan URL yang dipakai browser.
 */
function cookie_path($path = '/') {
    $path = (string)$path;
    if ($path === '') $path = '/';
    if ($path[0] !== '/') $path = '/' . $path;
    $segments = explode('/', $path);
    foreach ($segments as $i => $seg) {
        // Normalisasi dulu agar '%20' tidak berubah menjadi '%2520'.
        $segments[$i] = rawurlencode(rawurldecode($seg));
    }
    $hasil = implode('/', $segments);
    return $hasil === '' ? '/' : $hasil;
}

// URL gambar konten: mendukung nama file di assets/img, file unggahan di uploads/, dan URL penuh
function img_url($img) {
    $img = (string)$img;
    if ($img === '') return asset('img/gedung.jpg');
    if (preg_match('#^(https?:)?//#i', $img)) return $img;
    if (strpos($img, 'assets/') === 0) return base_path('/' . ltrim($img, '/'));
    if (strpos($img, 'img/') === 0) return asset($img);
    if ($img[0] === '/' || strpos($img, 'uploads/') === 0) return base_path('/' . ltrim($img, '/'));
    return asset('img/' . $img);
}

function is_active($menu) {
    $page = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return $page === $menu ? 'active' : '';
}

function tanggal_id($t) {
    $ts = strtotime((string)$t);
    if (!$ts) return (string)$t;
    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli',
              'Agustus','September','Oktober','November','Desember'];
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function tanggal_pendek($t) {
    $ts = strtotime((string)$t);
    if (!$ts) return (string)$t;
    $bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function hari_tanggal($t) {
    $ts = strtotime((string)$t);
    if (!$ts) return (string)$t;
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    return $hari[(int)date('w', $ts)] . ', ' . tanggal_id($t);
}

function cuplikan($text, $len = 130) {
    $text = trim(strip_tags((string)$text));
    $text = preg_replace('/\s+/', ' ', $text);
    if (mb_strlen($text) <= $len) return $text;
    return mb_substr($text, 0, $len) . '…';
}

// Ambil nilai query string dengan aman
function qs($key, $default = '') {
    return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}

// Nomor telepon untuk atribut href="tel:"
function tel_link($no) {
    return 'tel:' . preg_replace('/[^0-9+]/', '', (string)$no);
}

// Daftar 38 provinsi Indonesia untuk pilihan alamat
function daftar_provinsi() {
    return [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi',
        'Sumatera Selatan', 'Bangka Belitung', 'Bengkulu', 'Lampung',
        'DKI Jakarta', 'Banten', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur',
        'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara',
        'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Barat Daya',
        'Papua Pegunungan', 'Papua Tengah', 'Papua Selatan',
    ];
}

/** Data wilayah ringan untuk input pencarian berantai. Nilai dapat diperluas tanpa mengubah tabel sekolah/PPDB. */
function daftar_wilayah() {
    return [
        'Aceh' => ['Kota Banda Aceh' => ['Baiturrahman','Kuta Alam','Syiah Kuala']],
        'Sumatera Utara' => ['Kota Medan' => ['Medan Baru','Medan Kota','Medan Selayang']],
        'Sumatera Barat' => ['Kota Padang' => ['Koto Tangah','Padang Barat','Padang Timur']],
        'Riau' => ['Kota Pekanbaru' => ['Bukit Raya','Tampan','Marpoyan Damai']],
        'Kepulauan Riau' => ['Kota Batam' => ['Batam Kota','Lubuk Baja','Sekupang']],
        'Jambi' => ['Kota Jambi' => ['Kota Baru','Jambi Selatan','Telanaipura']],
        'Sumatera Selatan' => ['Kota Palembang' => ['Ilir Barat I','Ilir Timur I','Sukarami']],
        'Bangka Belitung' => ['Kota Pangkalpinang' => ['Bukit Intan','Gerunggang','Taman Sari']],
        'Bengkulu' => ['Kota Bengkulu' => ['Gading Cempaka','Ratu Agung','Selebar']],
        'Lampung' => ['Kota Bandar Lampung' => ['Kedaton','Rajabasa','Tanjung Karang Barat']],
        'DKI Jakarta' => ['Kota Jakarta Selatan' => ['Kebayoran Baru','Pancoran','Tebet'], 'Kota Jakarta Timur' => ['Cakung','Duren Sawit','Jatinegara']],
        'Banten' => ['Kota Tangerang' => ['Cibodas','Karawaci','Tangerang'], 'Kota Serang' => ['Cipocok Jaya','Kasemen','Serang']],
        'Jawa Barat' => ['Kota Bandung' => ['Coblong','Sukajadi','Cicendo'], 'Kota Bekasi' => ['Bekasi Barat','Bekasi Timur','Jatiasih'], 'Kabupaten Bogor' => ['Cibinong','Cileungsi','Gunung Putri']],
        'Jawa Tengah' => ['Kota Semarang' => ['Banyumanik','Candisari','Tembalang'], 'Kota Surakarta' => ['Banjarsari','Jebres','Laweyan'], 'Kabupaten Banyumas' => ['Banyumas','Cilongok','Purwokerto Utara']],
        'DI Yogyakarta' => ['Kota Yogyakarta' => ['Gondokusuman','Jetis','Umbulharjo'], 'Kabupaten Sleman' => ['Depok','Gamping','Sleman']],
        'Jawa Timur' => ['Kota Malang' => ['Blimbing' => ['Arjosari','Blimbing','Bunulrejo','Jodipan','Kesatrian','Pandanwangi','Polehan','Purwantoro'], 'Kedungkandang' => ['Arjowinangun','Bumiayu','Kedungkandang','Madyopuro','Sawojajar'], 'Klojen' => ['Bareng','Gading Kasri','Kasin','Kauman','Klojen','Oro-oro Dowo'], 'Lowokwaru' => ['Dinoyo','Jatimulyo','Ketawanggede','Lowokwaru','Merjosari','Mojolangu','Tlogomas'], 'Sukun' => ['Bandungrejosari','Ciptomulyo','Gadang','Karangbesuki','Sukun']], 'Kota Surabaya' => ['Gubeng','Rungkut','Sukolilo','Tegalsari'], 'Kabupaten Sidoarjo' => ['Candi','Sidoarjo','Taman'], 'Kabupaten Kediri' => ['Kandat','Pare','Plosoklaten']],
        'Bali' => ['Kota Denpasar' => ['Denpasar Barat','Denpasar Selatan','Denpasar Timur']],
        'Nusa Tenggara Barat' => ['Kota Mataram' => ['Ampenan','Cakranegara','Mataram']],
        'Nusa Tenggara Timur' => ['Kota Kupang' => ['Alak','Kelapa Lima','Oebobo']],
        'Kalimantan Barat' => ['Kota Pontianak' => ['Pontianak Barat','Pontianak Kota','Pontianak Selatan']],
        'Kalimantan Tengah' => ['Kota Palangka Raya' => ['Jekan Raya','Pahandut','Sebangau']],
        'Kalimantan Selatan' => ['Kota Banjarmasin' => ['Banjarmasin Barat','Banjarmasin Selatan','Banjarmasin Timur']],
        'Kalimantan Timur' => ['Kota Samarinda' => ['Samarinda Ilir','Samarinda Ulu','Sungai Kunjang']],
        'Kalimantan Utara' => ['Kota Tarakan' => ['Tarakan Barat','Tarakan Tengah','Tarakan Timur']],
        'Sulawesi Utara' => ['Kota Manado' => ['Malalayang','Sario','Wanea']],
        'Gorontalo' => ['Kota Gorontalo' => ['Dungingi','Kota Selatan','Kota Tengah']],
        'Sulawesi Tengah' => ['Kota Palu' => ['Mantikulore','Palu Barat','Palu Timur']],
        'Sulawesi Selatan' => ['Kota Makassar' => ['Biringkanaya','Panakkukang','Rappocini']],
        'Sulawesi Barat' => ['Kabupaten Mamuju' => ['Mamuju','Simboro','Tapalang']],
        'Sulawesi Tenggara' => ['Kota Kendari' => ['Baruga','Kadia','Mandonga']],
        'Maluku' => ['Kota Ambon' => ['Baguala','Nusaniwe','Sirimau']],
        'Maluku Utara' => ['Kota Ternate' => ['Ternate Selatan','Ternate Tengah','Ternate Utara']],
        'Papua' => ['Kota Jayapura' => ['Abepura','Jayapura Selatan','Jayapura Utara']],
        'Papua Barat' => ['Kabupaten Manokwari' => ['Manokwari Barat','Manokwari Timur','Prafi']],
        'Papua Barat Daya' => ['Kota Sorong' => ['Klaurung','Sorong','Sorong Timur']],
        'Papua Pegunungan' => ['Kabupaten Jayawijaya' => ['Wamena','Asolokobal','Hubikosi']],
        'Papua Tengah' => ['Kabupaten Mimika' => ['Mimika Baru','Kuala Kencana','Kwamki Narama']],
        'Papua Selatan' => ['Kabupaten Merauke' => ['Merauke','Semangga','Tanah Miring']],
    ];
}

// Ikon inline SVG untuk media sosial (dipakai header, footer, & halaman kontak)
function sosmed_icon_svg($jenis, $size = 16) {
    $jenis = strtolower(trim((string)$jenis));
    $paths = [
        'instagram' => 'M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2a3.8 3.8 0 0 1-.9 1.4 3.8 3.8 0 0 1-1.4.9c-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4a3.8 3.8 0 0 1-1.4-.9 3.8 3.8 0 0 1-.9-1.4c-.2-.4-.4-1-.4-2.2-.1-1.3-.1-1.7-.1-4.9s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2Zm0 3a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 1.8a3.2 3.2 0 1 1 0 6.4 3.2 3.2 0 0 1 0-6.4Zm5.2-3.1a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4Z',
        'youtube'   => 'M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.5 15.6V8.4L15.8 12l-6.3 3.6Z',
        'facebook'  => 'M24 12a12 12 0 1 0-13.9 11.9v-8.4h-3V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.3l-.5 3.5h-2.8v8.4A12 12 0 0 0 24 12Z',
        'tiktok'    => 'M19.6 5.8a4.9 4.9 0 0 1-3.5-1.5 4.9 4.9 0 0 1-1.4-3.3h-3.2v13.3a2.7 2.7 0 1 1-2.7-2.7c.3 0 .6 0 .8.1V8.4a6 6 0 0 0-.8 0 5.9 5.9 0 1 0 5.9 5.9V9.9a8.1 8.1 0 0 0 4.9 1.6V8.3a5 5 0 0 1-2.5-.7 5 5 0 0 1-1.5-1.8Z',
        'whatsapp'  => 'M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.4 14.2c-.2.7-1.4 1.4-2 1.4-.5.1-1.2.1-3.5-.8-2.9-1.2-4.7-4.2-4.9-4.4-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.4.4c-.1.2-.3.3-.1.6.1.3.6 1.1 1.3 1.7.9.8 1.6 1 1.9 1.2.2.1.4.1.6-.1l.8-1c.2-.2.4-.2.6-.1l2 .9c.2.1.4.2.4.3.1.2.1.7-.1 1.4Z',
        'twitter'   => 'M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.4 22H3.3l7.3-8.4L1.6 2h6.4l4.4 5.8L18.9 2Zm-1.1 18h1.7L7.2 3.9H5.4L17.8 20Z',
        'x'         => 'M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.4 22H3.3l7.3-8.4L1.6 2h6.4l4.4 5.8L18.9 2Zm-1.1 18h1.7L7.2 3.9H5.4L17.8 20Z',
        'linkedin'  => 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm6 0h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.3c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8V21H9V9Z',
        'telegram'  => 'M22 3 2 11l6 2 2 6 3.5-4 5.5 4 3-16Zm-3 3.3L8.5 14.5l-.3 4 2.4-2.8 4.8 3.5 3.6-12.9Z',
        'website'   => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm6.9 6h-2.8a15.6 15.6 0 0 0-1.3-3.6A8 8 0 0 1 18.9 8ZM12 4c.7 1 1.3 2.3 1.7 4h-3.4C10.7 6.3 11.3 5 12 4ZM4.3 14a8.2 8.2 0 0 1 0-4h3.2a17 17 0 0 0 0 4H4.3Zm.8 2h2.8c.3 1.3.7 2.5 1.3 3.6A8 8 0 0 1 5.1 16Zm2.8-8H5.1a8 8 0 0 1 4.1-3.6A15.6 15.6 0 0 0 7.9 8Zm4.1 12c-.7-1-1.3-2.3-1.7-4h3.4c-.4 1.7-1 3-1.7 4Zm2.1-6H9.9a15 15 0 0 1 0-4h4.2a15 15 0 0 1 0 4Zm.6 5.6c.6-1.1 1-2.3 1.3-3.6h2.8a8 8 0 0 1-4.1 3.6ZM16.5 14a17 17 0 0 0 0-4h3.2a8.2 8.2 0 0 1 0 4h-3.2Z',
        'phone'     => 'M6.6 10.8a15.6 15.6 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .57 3.6 1 1 0 0 1-.25 1L6.6 10.8Z',
        'email'     => 'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z',
        'location'  => 'M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z',
    ];
    $d = $paths[$jenis] ?? $paths['website'];
    return '<svg viewBox="0 0 24 24" width="' . (int)$size . '" height="' . (int)$size . '" fill="currentColor" aria-hidden="true"><path d="' . $d . '"/></svg>';
}

// Ikon inline SVG untuk kompetensi keahlian
function jurusan_icon($name) {
    $icons = [
        'code' => '<path d="M8.7 15.9 4.8 12l3.9-3.9-1.4-1.4L2 12l5.3 5.3 1.4-1.4Zm6.6 0 3.9-3.9-3.9-3.9 1.4-1.4L22 12l-5.3 5.3-1.4-1.4Z"/>',
        'network' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 3a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 14c-2.8 0-6-1.5-7.8-4.2.2-2.3 5.3-3.6 7.8-3.6s7.6 1.3 7.8 3.6C18 17.5 14.8 19 12 19Z"/>',
        'design' => '<path d="M12 3a9 9 0 0 0 0 18h9v-9a9 9 0 0 0-9-9Zm-4 6.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm8 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm-4 5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Z"/>',
        'car' => '<path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11v7a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-1H8v1a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-7Zm2.5 5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm9 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM6 13h12l-1.3-3.8a.5.5 0 0 0-.5-.2H7.8a.5.5 0 0 0-.5.2L6 13Z"/>',
        'motor' => '<path d="M19.4 6c.6 0 1.2.1 1.8.3L19 10l-2.3-1.5-1.6-2.5H19.4ZM5.5 13a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Zm13 0a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7ZM11 6h3l2.5 4-3.2 2.1c-.7.5-1.7.5-2.4 0L8 10H5V8h4l1.3 1.9L11 6Z"/>',
        'calc' => '<path d="M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm0 2v4h10V4H7Zm2 6v2h2v-2H9Zm4 0v2h2v-2h-2Zm-4 4v2h2v-2H9Zm4 0v2h2v-2h-2Zm-4 4v2h2v-2H9Zm4 0v2h2v-2h-2Z"/>',
    ];
    $d = $icons[$name] ?? $icons['code'];
    return '<svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor">' . $d . '</svg>';
}

/**
 * Upload gambar (JPG/PNG/WebP, maks 2 MB) ke folder uploads/.
 * Kembalian: ['kosong'=>true] | ['path'=>'uploads/...'] | ['error'=>'pesan']
 */
function proses_upload_file($file, $wajib, $label, $prefix) {
    if (!is_array($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $wajib ? ['error' => $label . ' wajib diunggah.'] : ['kosong' => true];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Gagal mengunggah ' . $label . ' (kode error ' . $file['error'] . ').'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['error' => $label . ' maksimal 2 MB.'];
    }
    $info = @getimagesize($file['tmp_name']);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($info === false || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return ['error' => $label . ' harus berupa gambar (JPG, PNG, atau WebP).'];
    }
    $dir = FCPATH . 'uploads';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $bersih = preg_replace('/[^A-Za-z0-9-]/', '', $prefix);
    $namaFile = $bersih . '-' . $ext . '-' . substr(bin2hex(random_bytes(4)), 0, 6) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $namaFile)) {
        return ['error' => 'Gagal menyimpan ' . $label . '. Silakan coba lagi.'];
    }
    return ['path' => 'uploads/' . $namaFile];
}
