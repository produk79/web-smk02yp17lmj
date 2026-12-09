<?php

namespace App\Controllers;

class Pengumuman extends BaseController
{
    public function index()
    {

$pageTitle = 'Pengumuman';
$activeNav = 'pengumuman.php';

$pengumumanList = get_posts('pengumuman');



        return view('pages/pengumuman', get_defined_vars());
    }
}
