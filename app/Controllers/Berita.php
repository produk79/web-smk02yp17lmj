<?php

namespace App\Controllers;

class Berita extends BaseController
{
    public function index()
    {

$pageTitle = 'Berita';
$activeNav = 'berita.php';

$perHalaman = 6;
$semuaBerita = get_posts('berita');
$total = count($semuaBerita);
$halaman = max(1, (int)qs('hal', 1));
$totalHalaman = max(1, (int)ceil($total / $perHalaman));
if ($halaman > $totalHalaman) $halaman = $totalHalaman;
$beritaList = array_slice($semuaBerita, ($halaman - 1) * $perHalaman, $perHalaman);



        return view('pages/berita', get_defined_vars());
    }
}
