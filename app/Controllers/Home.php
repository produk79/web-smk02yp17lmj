<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {

$pageTitle = 'Beranda';
$activeNav = 'index.php';

$beritaTerbaru = get_posts('berita', 6);
$pengumumanTerbaru = get_posts('pengumuman', 4);
$agendaTerdekat = get_agenda(4);
$kegiatanList = get_kegiatan(6);
$jurusanList = get_jurusan();
$prestasiList = get_prestasi();
$mitraList = get_mitra();
$stats = get_stats();
$heroSlides = array_values(array_filter(array_map(function ($g) {
    $image = trim((string)($g['image'] ?? $g['gambar'] ?? ''));
    if ($image === '') return null;
    return [
        'image' => $image,
        'title' => trim((string)($g['title'] ?? $g['judul'] ?? 'Kegiatan sekolah')),
    ];
}, array_slice(get_galeri('semua'), 0, 8))));
$heroSlidesDb = konten_hero_slides();
if ($heroSlidesDb) $heroSlides = array_map(fn($s) => ['image' => $s['image'], 'title' => $s['title'], 'caption' => $s['caption'] ?? ''], $heroSlidesDb);
if (!$heroSlides) {
    $heroSlides = [
        ['image' => 'hero-campus.jpg', 'title' => 'Kampus SMK Cendekia Nusantara', 'caption' => 'Lingkungan belajar yang nyaman dan modern.'],
        ['image' => 'gedung.jpg', 'title' => 'Gedung sekolah', 'caption' => 'Fasilitas pendidikan untuk masa depan siswa.'],
        ['image' => 'lab-komputer.jpg', 'title' => 'Laboratorium berstandar industri', 'caption' => 'Belajar melalui praktik dan teknologi.'],
    ];
}
$profilSekolah = konten_profil();
$ppdbInfo = konten_ppdb();
$ppdbTutup = strtotime($ppdbInfo['tanggal_tutup'] . ' ' . $ppdbInfo['jam_tutup']);
$ppdbJumlah = jumlah_pendaftar();
$ppdbSisa = max(0, (int)$ppdbInfo['kuota'] - (int)$ppdbJumlah);



        return view('pages/home', get_defined_vars());
    }
}
