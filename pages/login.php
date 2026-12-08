<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/users.php';
user_session_start();

if (user_login_cek()) {
    $r = user_role();
    header('Location: ' . (in_array($r, ['administrator', 'tu', 'guru'], true) ? base_path('/admin/index.php') : url_pages('portal.php')));
    exit;
}

$errors = [];
$emailLama = '';

if (!isset($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] = bin2hex(random_bytes(16));
}
$terkunci = isset($_SESSION['login_kunci']) && time() < $_SESSION['login_kunci'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf']) || !hash_equals($_SESSION['csrf_login'], (string)$_POST['csrf'])) {
        $errors[] = 'Sesi form tidak valid. Silakan coba lagi.';
    } elseif ($terkunci) {
        $errors[] = 'Terlalu banyak percobaan gagal. Akun dikunci sementara, coba lagi nanti.';
    } else {
        $identitas = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $emailLama = $identitas;

        if ($identitas === '') $errors[] = 'Email atau username wajib diisi.';
        if ($password === '') $errors[] = 'Password wajib diisi.';

        if (!$errors) {
            if (user_login($identitas, $password)) {
                unset($_SESSION['login_gagal'], $_SESSION['login_kunci']);
                $r = user_role();
                header('Location: ' . (in_array($r, ['administrator', 'tu', 'guru'], true) ? base_path('/admin/index.php') : url_pages('portal.php')));
                exit;
            }
            $_SESSION['login_gagal'] = (int)($_SESSION['login_gagal'] ?? 0) + 1;
            if ($_SESSION['login_gagal'] >= 5) {
                $_SESSION['login_kunci'] = time() + 900;
                $errors[] = 'Terlalu banyak percobaan gagal. Login dikunci 15 menit.';
            } else {
                $errors[] = 'Email/username atau password salah.';
            }
        }
    }
}

$pageTitle = 'Login';
include __DIR__ . '/../includes/header.php';
?>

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

<?php include __DIR__ . '/../includes/footer.php';
