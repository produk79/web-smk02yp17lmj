<?= $this->include('layouts/header') ?>
<section class="page-hero page-hero-mini" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Login</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Login</span>
        </nav>
    </div>
</section>

<section class="section login-section">
    <div class="container container-narrow">
        <div class="login-card">
            <h2>Masuk ke Akun</h2>
            <p class="login-sub">Satu akun untuk semua: Admin, TU &amp; Guru menuju panel admin; Siswa &amp; Calon Siswa menuju portal siswa.</p>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="" novalidate>
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf_login']) ?>">
                <div class="form-group">
                    <label for="email">Email atau Username</label>
                    <input type="text" id="email" name="email" class="form-control" value="<?= e($emailLama) ?>" placeholder="nama@email.com atau username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-accent btn-block">Masuk</button>
            </form>

            <p class="login-note">Belum punya akun? <a href="<?= url_pages('daftar-ppdb.php') ?>">Daftar PPDB</a> — akun calon siswa dibuat otomatis saat mendaftar.</p>
        </div>
    </div>
</section>

<?= $this->include('layouts/footer') ?>
