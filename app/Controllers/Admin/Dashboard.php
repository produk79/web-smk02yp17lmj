<?php

namespace App\Controllers\Admin;

class Dashboard extends BaseAdmin
{
    public function index()
    {
admin_require_login();

$u = user_sekarang();
$statistik = [
    ['label' => 'Berita', 'jumlah' => count(konten_posts('berita')), 'warna' => 'biru', 'link' => 'artikel.php?kategori=berita'],
    ['label' => 'Pengumuman', 'jumlah' => count(konten_posts('pengumuman')), 'warna' => 'amber', 'link' => 'artikel.php?kategori=pengumuman'],
    ['label' => 'Kegiatan', 'jumlah' => count(konten_kegiatan()), 'warna' => 'hijau', 'link' => 'kegiatan.php'],
    ['label' => 'Agenda', 'jumlah' => count(konten_agenda()), 'warna' => 'ungu', 'link' => 'agenda.php'],
    ['label' => 'Galeri', 'jumlah' => count(konten_galeri()), 'warna' => 'teal', 'link' => 'galeri.php'],
    ['label' => 'Prestasi', 'jumlah' => count(konten_prestasi()), 'warna' => 'biru', 'link' => 'prestasi.php'],
    ['label' => 'Karyawan', 'jumlah' => karyawan_jumlah(), 'warna' => 'teal', 'link' => admin_boleh([], 'karyawan') ? 'karyawan.php' : ''],
    ['label' => 'Sarana', 'jumlah' => count(konten_sarana()), 'warna' => 'hijau', 'link' => 'sarana.php'],
    ['label' => 'Jurusan', 'jumlah' => count(konten_jurusan()), 'warna' => 'amber', 'link' => admin_boleh([], 'jurusan') ? 'jurusan.php' : ''],
    ['label' => 'Pendaftar PPDB', 'jumlah' => jumlah_pendaftar(), 'warna' => 'merah', 'link' => admin_boleh([], 'pendaftar') ? 'pendaftar.php' : ''],
    ['label' => 'Pesan Kontak', 'jumlah' => jumlah_pesan(), 'warna' => 'teal', 'link' => admin_boleh([], 'pesan') ? 'pesan.php' : ''],
    ['label' => 'Pengunjung', 'jumlah' => lacak_ringkasan()['unik'], 'warna' => 'ungu', 'link' => admin_boleh([], 'pengunjung') ? 'pengunjung.php' : ''],
];

        return view('admin/index', get_defined_vars());
    }
}
