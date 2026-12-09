<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index()
    {

$pageTitle = 'Profil Sekolah';
$activeNav = 'profil.php';

$sambutan = konten_sambutan();
$profil = konten_profil();
$visiMisi = konten_visi_misi();



        return view('pages/profil', get_defined_vars());
    }
}
