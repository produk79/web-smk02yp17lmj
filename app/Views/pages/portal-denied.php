<?= $this->include('layouts/header') ?>
<section class="section">
    <div class="container container-narrow">
        <div class="card" style="padding:32px;text-align:center">
            <h2>Akses Portal Dibatasi</h2>
            <p>Akun Anda belum diberi izin untuk membuka portal. Silakan hubungi administrator sekolah.</p>
            <a href="<?= e(url_pages('logout.php')) ?>" class="btn btn-accent">Keluar</a>
        </div>
    </div>
</section>
<?= $this->include('layouts/footer') ?>
