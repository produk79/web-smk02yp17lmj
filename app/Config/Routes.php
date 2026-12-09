<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

// ---------------------------------------------------------------------
// Halaman publik
// ---------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('profil', 'Profil::index');
$routes->get('jurusan', 'Jurusan::index');
$routes->get('berita', 'Berita::index');
$routes->get('berita/detail', 'BeritaDetail::index');
$routes->get('pengumuman', 'Pengumuman::index');
$routes->get('pengumuman/detail', 'PengumumanDetail::index');
$routes->get('galeri', 'Galeri::index');
$routes->get('ppdb', 'Ppdb::index');
$routes->match(['get', 'post'], 'ppdb/daftar', 'DaftarPpdb::index');
$routes->match(['get', 'post'], 'ppdb/cek-status', 'CekStatus::index');
$routes->match(['get', 'post'], 'kontak', 'Kontak::index');

// Autentikasi & portal
$routes->match(['get', 'post'], 'login', 'Login::index');
$routes->get('logout', 'Logout::index');
$routes->get('portal', 'Portal::index');
$routes->match(['get', 'post'], 'portal/lengkapi', 'PortalLengkapi::index');

// Pelacak kunjungan (sendBeacon)
$routes->post('lacak-pengunjung', 'Pelacak::selesai');

// ---------------------------------------------------------------------
// Panel admin
// ---------------------------------------------------------------------
$routes->group('admin', ['filter' => 'staffauth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->match(['get', 'post'], 'acak', 'Admin\Acak::index');
    $routes->match(['get', 'post'], 'agenda', 'Admin\Agenda::index');
    $routes->match(['get', 'post'], 'api-eksternal', 'Admin\ApiEksternal::index');
    $routes->match(['get', 'post'], 'artikel', 'Admin\Artikel::index');
    $routes->get('backup', 'Admin\Backup::index');
    $routes->match(['get', 'post'], 'galeri', 'Admin\Galeri::index');
    $routes->match(['get', 'post'], 'hak-akses', 'Admin\HakAkses::index');
    $routes->match(['get', 'post'], 'hero', 'Admin\Hero::index');
    $routes->match(['get', 'post'], 'jurusan', 'Admin\Jurusan::index');
    $routes->match(['get', 'post'], 'karyawan', 'Admin\Karyawan::index');
    $routes->match(['get', 'post'], 'kegiatan', 'Admin\Kegiatan::index');
    $routes->match(['get', 'post'], 'mitra', 'Admin\Mitra::index');
    $routes->match(['get', 'post'], 'pendaftar', 'Admin\Pendaftar::index');
    $routes->match(['get', 'post'], 'pengguna', 'Admin\Pengguna::index');
    $routes->get('pengunjung', 'Admin\Pengunjung::index');
    $routes->match(['get', 'post'], 'pesan', 'Admin\Pesan::index');
    $routes->match(['get', 'post'], 'ppdb', 'Admin\Ppdb::index');
    $routes->match(['get', 'post'], 'ppdb-jadwal', 'Admin\PpdbJadwal::index');
    $routes->match(['get', 'post'], 'ppdb-jalur', 'Admin\PpdbJalur::index');
    $routes->get('ppdb-laporan', 'Admin\PpdbLaporan::index');
    $routes->match(['get', 'post'], 'prestasi', 'Admin\Prestasi::index');
    $routes->match(['get', 'post'], 'profil', 'Admin\Profil::index');
    $routes->match(['get', 'post'], 'sambutan', 'Admin\Sambutan::index');
    $routes->match(['get', 'post'], 'sarana', 'Admin\Sarana::index');
    $routes->match(['get', 'post'], 'sekolah', 'Admin\Sekolah::index');
    $routes->match(['get', 'post'], 'server', 'Admin\Server::index');
    $routes->match(['get', 'post'], 'visi-misi', 'Admin\VisiMisi::index');
});

// Alias lama (bookmark / tautan lama)
$routes->get('admin/login', 'Login::index');
$routes->get('admin/logout', 'Logout::index');

// ---------------------------------------------------------------------
// Kompatibilitas URL lama (.php) -> route CI4
// ---------------------------------------------------------------------
$routes->get('index.php', static fn () => redirect()->to(base_url('/')));
$routes->get('pages/(:segment)', 'Legacy::pages/$1');
$routes->get('admin/(:segment)', 'Legacy::admin/$1');
