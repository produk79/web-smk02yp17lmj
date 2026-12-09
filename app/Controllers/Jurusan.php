<?php

namespace App\Controllers;

class Jurusan extends BaseController
{
    public function index()
    {

$pageTitle = 'Kompetensi Keahlian';
$activeNav = 'jurusan.php';

$jurusanList = get_jurusan();



        return view('pages/jurusan', get_defined_vars());
    }
}
