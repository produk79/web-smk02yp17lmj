<?php

namespace App\Controllers;

class Ppdb extends BaseController
{
    public function index()
    {

$pageTitle = 'PPDB ' . ((int)explode('/', SITE_TAHUN_AJARAN)[0] + 1) . '/' . ((int)explode('/', SITE_TAHUN_AJARAN)[0] + 2);
$activeNav = 'ppdb.php';
$ppdb = konten_ppdb();
$jalurPpdb = konten_jenis_ppdb();
$jadwalPpdb = konten_jadwal_ppdb();
$sekolahPpdb = sekolah_info();



        return view('pages/ppdb', get_defined_vars());
    }
}
