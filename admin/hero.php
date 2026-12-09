<?php
require_once __DIR__ . '/includes/auth.php';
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
admin_header('Slider Beranda','hero');
if($tampilForm): ?>
<div class="admin-modal-overlay" data-auto-open><div class="admin-modal" role="dialog" aria-modal="true"><div class="admin-modal-head"><h2><?= $item['id']?'Edit':'Tambah' ?> Slide Beranda</h2><a href="<?= e($baseUrl) ?>" class="admin-modal-close" data-modal-close>&times;</a></div><div class="admin-modal-body">
<?php if($formError): ?><ul class="admin-alert admin-alert-gagal admin-alert-list"><?php foreach($formError as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="admin-form" action="<?= e($baseUrl) ?>"><input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>"><input type="hidden" name="mode" value="simpan"><input type="hidden" name="id" value="<?= (int)($item['id']??0) ?>">
<div class="admin-field"><label>Judul Slide *</label><input type="text" name="title" required maxlength="150" value="<?= e($item['title']) ?>"></div>
<div class="admin-field"><label>Gambar Baru</label><input type="file" name="gambar_baru" accept="image/jpeg,image/png,image/webp,image/gif"><small>JPG/PNG/WebP/GIF, maksimal 3 MB.</small></div>
<div class="admin-field"><label>Gambar Saat Ini / Nama File</label><input type="text" name="gambar_lama" maxlength="200" value="<?= e($item['image']) ?>"><?php if(!empty($item['image'])):?><img src="<?= e(img_url($item['image'])) ?>" alt="" class="admin-thumb"><?php endif;?></div>
<div class="admin-form-grid"><div class="admin-field"><label>Urutan</label><input type="number" name="urutan" min="0" value="<?= (int)$item['urutan'] ?>"></div><div class="admin-field"><label>Caption</label><input type="text" name="caption" maxlength="220" value="<?= e($item['caption']) ?>"></div></div>
<label class="checkbox-line"><input type="checkbox" name="aktif" value="1" <?= !empty($item['aktif'])?'checked':'' ?>> Tampilkan slide ini di halaman utama</label>
<div class="admin-form-aksi"><button type="submit" class="admin-btn-primary">Simpan Slide</button><a href="<?= e($baseUrl) ?>" class="admin-btn-batal" data-modal-close>Batal</a></div></form></div></div></div>
<?php endif; ?>
<div class="admin-card"><div class="admin-card-head"><h2>Slide Beranda <span class="admin-count"><?= count(konten_hero_semua()) ?></span></h2><a href="<?= e(admin_url($baseUrl,['aksi'=>'baru'])) ?>" class="admin-btn-primary">+ Tambah Slide</a></div><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Pratinjau</th><th>Judul</th><th>Urutan</th><th>Status</th><th class="admin-table-aksi">Aksi</th></tr></thead><tbody><?php foreach(konten_hero_semua() as $s): ?><tr><td><img src="<?= e(img_url($s['image'])) ?>" class="admin-thumb-mini" alt=""></td><td><strong><?= e($s['title']) ?></strong><br><small><?= e($s['caption']??'') ?></small></td><td><?= (int)$s['urutan'] ?></td><td><?= !empty($s['aktif'])?'Aktif':'Nonaktif' ?></td><td class="admin-table-aksi"><a href="<?= e(admin_url($baseUrl,['aksi'=>'edit','id'=>(int)$s['id']])) ?>" class="admin-btn-kecil">Edit</a> <button type="button" class="admin-btn-kecil admin-btn-kecil-hapus" data-hapus data-url="<?= e($baseUrl) ?>" data-id="<?= (int)$s['id'] ?>" data-label="slide &quot;<?= e($s['title']) ?>&quot;">Hapus</button></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php admin_footer(); ?>
