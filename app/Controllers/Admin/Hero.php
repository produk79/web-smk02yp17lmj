<?php

namespace App\Controllers\Admin;

class Hero extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator', 'tu']);
$baseUrl = base_path('/admin/hero.php'); $tampilForm = false; $item = null; $formError = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_cek()) { admin_flash_set('gagal','Sesi berakhir, silakan ulangi.'); header('Location: '.$baseUrl); exit; }
    $mode = (string)($_POST['mode'] ?? ''); $id = (int)($_POST['id'] ?? 0) ?: null;
    if ($mode === 'hapus') { konten_hero_hapus((int)($_POST['id'] ?? 0)); admin_flash_set('sukses','Slide berhasil dihapus.'); header('Location: '.$baseUrl); exit; }
    if ($mode === 'simpan') {
        $title = trim((string)($_POST['title'] ?? '')); $image = trim((string)($_POST['gambar_lama'] ?? '')); $caption = trim((string)($_POST['caption'] ?? '')); $urutan = (int)($_POST['urutan'] ?? 0); $aktif = !empty($_POST['aktif']); $errors=[];
        if (mb_strlen($title) < 3) $errors[]='Judul slide minimal 3 karakter.';
        $up = admin_upload_gambar($_FILES['gambar_baru'] ?? null, 'hero'); if(isset($up['error']))$errors[]=$up['error']; elseif(isset($up['path']))$image=$up['path'];
        if ($image === '') $errors[]='Gambar slide wajib dipilih atau diisi.';
        if (!$errors) { konten_hero_simpan(['title'=>$title,'image'=>$image,'caption'=>$caption,'urutan'=>$urutan,'aktif'=>$aktif], $id); admin_flash_set('sukses','Slide berhasil '.($id?'diperbarui.':'ditambahkan.')); header('Location: '.$baseUrl); exit; }
        $tampilForm=true; $item=['id'=>$id,'title'=>$title,'image'=>$image,'caption'=>$caption,'urutan'=>$urutan,'aktif'=>$aktif]; $formError=$errors;
    }
} else {
    $aksi=qs('aksi'); if($aksi==='baru'){ $tampilForm=true; $item=['id'=>null,'title'=>'','image'=>'','caption'=>'','urutan'=>0,'aktif'=>true]; }
    elseif($aksi==='edit'){ foreach(konten_hero_semua() as $s)if((int)$s['id']===(int)qs('id'))$item=$s; if(!$item){admin_flash_set('gagal','Slide tidak ditemukan.');header('Location: '.$baseUrl);exit;} $tampilForm=true; }
}

        return view('admin/hero', get_defined_vars());
    }
}
