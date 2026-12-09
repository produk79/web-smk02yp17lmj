<?php

namespace App\Controllers;

class Galeri extends BaseController
{
    public function index()
    {

$pageTitle = 'Galeri';
$activeNav = 'galeri.php';

$kategoriAktif = qs('kategori', 'semua');
$galeriList = get_galeri($kategoriAktif);
$kategoriList = ['semua', 'kegiatan', 'lomba', 'fasilitas'];



        return view('pages/galeri', get_defined_vars());
    }
}
