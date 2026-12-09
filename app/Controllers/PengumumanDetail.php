<?php

namespace App\Controllers;

class PengumumanDetail extends BaseController
{
    public function index()
    {

$slug = qs('slug');
$post = get_post_by_slug($slug);

if (!$post || $post['category'] !== 'pengumuman') {
    header('Location: ' . url_pages('pengumuman.php'));
    exit;
}

$pageTitle = $post['title'];
$activeNav = 'pengumuman.php';
$pengumumanLain = get_posts('pengumuman', 5, $post['id']);



        return view('pages/pengumuman-detail', get_defined_vars());
    }
}
