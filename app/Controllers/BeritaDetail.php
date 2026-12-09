<?php

namespace App\Controllers;

class BeritaDetail extends BaseController
{
    public function index()
    {

$slug = qs('slug');
$post = get_post_by_slug($slug);

if (!$post || $post['category'] !== 'berita') {
    header('Location: ' . url_pages('berita.php'));
    exit;
}

$pageTitle = $post['title'];
$activeNav = 'berita.php';
$beritaLain = get_posts('berita', 3, $post['id']);



        return view('pages/berita-detail', get_defined_vars());
    }
}
