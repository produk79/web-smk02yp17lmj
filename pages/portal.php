<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/users.php';
user_session_start();

if (!user_login_cek()) {
    header('Location: ' . url_pages('login.php'));
    exit;
}
$u = user_sekarang();
if (in_array($u['role'], ['administrator', 'tu', 'guru'], true)) {
    header('Location: ' . base_path('/admin/index.php'));
    exit;
}

if (!user_portal_boleh('portal')) {
    $pageTitle = 'Akses Dibatasi';
    include __DIR__ . '/../includes/header.php';
    ?>
    <section class="section">
        <div class="container container-narrow">
            <div class="card" style="padding:32px;text-align:center">
                <h2>Akses Portal Dibatasi</h2>
                <p>Akun Anda belum diberi izin untuk membuka portal. Silakan hubungi administrator sekolah.</p>
                <a href="<?= e(url_pages('logout.php')) ?>" class="btn btn-accent">Keluar</a>
            </div>
        </div>
    </section>
    <?php
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$errors = [];
$sukses = '';

// Ubah password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'password') {
    if (!user_portal_boleh('portal-password')) {
        $errors[] = 'Akun Anda tidak memiliki izin mengubah password.';
    } else {
        $lama = (string)($_POST['password_lama'] ?? '');
        $baru = (string)($_POST['password_baru'] ?? '');
        $akun = users_cari_email($u['email']);
        if (!$akun || !password_verify($lama, (string)($akun['password'] ?? ''))) {
            $errors[] = 'Password lama salah.';
        } elseif (strlen($baru) < 6) {
            $errors[] = 'Password baru minimal 6 karakter.';
        } else {
            users_ubah_password($u['email'], $baru);
            $sukses = 'Password berhasil diubah.';
        }
    }
}

$calon = ($u['role'] === 'calon') ? pendaftar_cari_email($u['email']) : null;
$pengumuman = get_posts('pengumuman', 5);
$agenda = get_agenda(4);

$statusLabel = ['pending' => 'Menunggu Verifikasi', 'lolos' => 'Lolos Seleksi', 'belum_lolos' => 'Belum Lolos'];
$statusKelas = ['pending' => 'badge-status-pending', 'lolos' => 'badge-status-lolos', 'belum_lolos' => 'badge-status-belum'];
$bayarLabel = ['lunas' => 'Administrasi: Lunas', 'belum' => 'Administrasi: Belum Lunas'];
$bayarKelas = ['lunas' => 'badge-bayar-lunas', 'belum' => 'badge-bayar-belum'];

$pageTitle = 'Portal ' . user_label_role($u['role']);
include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero page-hero-mini" style="background-image:url('<?= asset('img/hero-campus.jpg') ?>')">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <h1>Portal <?= e(user_label_role($u['role'])) ?></h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_path('/') ?>">Beranda</a> <span>/</span> <span>Portal</span>
        </nav>
    </div>
</section>

<section class="section portal-section">
    <div class="container portal-layout">

        <aside class="portal-side">
            <div class="portal-profil">
                <div class="portal-avatar"><?= e(strtoupper(mb_substr((string)$u['nama'], 0, 1))) ?></div>
                <h3><?= e($u['nama']) ?></h3>
                <p class="portal-email"><?= e($u['email']) ?></p>
                <span class="badge-role"><?= e(user_label_role($u['role'])) ?></span>
                <a href="<?= url_pages('logout.php') ?>" class="btn btn-outline btn-sm btn-block">Keluar</a>
            </div>

            <?php if ($calon && user_portal_boleh('portal-status')): ?>
                <div class="portal-status-card">
                    <h4>Status Pendaftaran</h4>
                    <p>No. Pendaftaran: <strong><?= e($calon['no_pendaftaran'] ?? '-') ?></strong></p>
                    <span class="badge-status <?= e($statusKelas[$calon['status'] ?? 'pending'] ?? 'badge-status-pending') ?>">
                        <?= e($statusLabel[$calon['status'] ?? 'pending'] ?? 'Menunggu Verifikasi') ?>
                    </span>
                    <span class="badge-status <?= e($bayarKelas[$calon['status_bayar'] ?? 'belum'] ?? 'badge-bayar-belum') ?>">
                        <?= e($bayarLabel[$calon['status_bayar'] ?? 'belum'] ?? 'Administrasi: Belum Lunas') ?>
                    </span>
                    <p class="portal-status-ket">
                        <?php if (($calon['status'] ?? 'pending') === 'pending'): ?>
                            Berkas kamu sedang diverifikasi panitia. Pantau terus statusnya di sini.
                        <?php elseif (($calon['status'] ?? '') === 'lolos'): ?>
                            Selamat! Kamu dinyatakan <strong>LOLOS</strong> seleksi. Segera selesaikan administrasi dan ikuti petunjuk daftar ulang dari panitia.
                        <?php else: ?>
                            Mohon maaf, kamu <strong>BELUM LOLOS</strong> seleksi <?= e(SITE_NAME) ?>. Tetap semangat!
                        <?php endif; ?>
                    </p>
                    <?php if (user_portal_boleh('portal-lengkapi')): ?>
                        <a href="<?= url_pages('portal-lengkapi.php') ?>" class="btn btn-accent btn-sm btn-block">Lengkapi Data</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </aside>

        <div class="portal-main">
            <?php if ($errors): ?>
                <div class="alert alert-error"><?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?></div>
            <?php endif; ?>
            <?php if ($sukses): ?>
                <div class="alert alert-sukses"><p><?= e($sukses) ?></p></div>
            <?php endif; ?>

            <?php if ($calon): ?>
                <div class="card portal-card">
                    <h2>Data Pendaftaran Kamu</h2>
                    <div class="portal-data-grid">
                        <div><small>Nama Lengkap</small><p><?= e($calon['nama_lengkap'] ?? '-') ?></p></div>
                        <div><small>Jenis Kelamin</small><p><?= e(($calon['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-laki') ?></p></div>
                        <div><small>Asal Sekolah</small><p><?= e($calon['asal_sekolah'] ?? '-') ?></p></div>
                        <div><small>Jalur</small><p><?= e(strtoupper($calon['jalur'] ?? '-')) ?></p></div>
                        <div><small>Pilihan 1</small><p><?= e($calon['jurusan_1'] ?? '-') ?></p></div>
                        <div><small>Pilihan 2</small><p><?= e($calon['jurusan_2'] ?? '-') ?></p></div>
                        <div><small>No. HP</small><p><?= e($calon['no_hp'] ?? '-') ?></p></div>
                        <div><small>Tanggal Daftar</small><p><?= e($calon['created_at'] ?? '-') ?></p></div>
                    </div>
                    <?php if (!empty($calon['foto'])): ?>
                        <img src="<?= e(img_url($calon['foto'])) ?>" alt="Foto" class="portal-foto">
                    <?php endif; ?>
                    <p class="portal-hint">Data alamat, orang tua, NISN, dan hobi bisa dilengkapi lewat tombol <strong>Lengkapi Data</strong>.</p>
                </div>
            <?php else: ?>
                <div class="card portal-card">
                    <h2>Halo, <?= e($u['nama']) ?>! 👋</h2>
                    <p>Selamat datang di portal siswa <?= e(SITE_NAME) ?>. Lihat pengumuman dan agenda terbaru di bawah.</p>
                </div>
            <?php endif; ?>

            <div class="portal-dua-kolom">
                <div class="card portal-card">
                    <h2>Pengumuman</h2>
                    <ul class="portal-list">
                        <?php if (!$pengumuman): ?><li>Tidak ada pengumuman.</li><?php endif; ?>
                        <?php foreach ($pengumuman as $p): ?>
                            <li>
                                <a href="<?= url_pages('pengumuman-detail.php') ?>?slug=<?= e($p['slug']) ?>"><?= e(cuplikan($p['title'], 55)) ?></a>
                                <small><?= e(tanggal_pendek($p['published_at'])) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= url_pages('pengumuman.php') ?>" class="portal-link">Semua pengumuman &rarr;</a>
                </div>
                <div class="card portal-card">
                    <h2>Agenda Mendatang</h2>
                    <ul class="portal-list">
                        <?php if (!$agenda): ?><li>Tidak ada agenda.</li><?php endif; ?>
                        <?php foreach ($agenda as $a): ?>
                            <li>
                                <strong><?= e($a['title']) ?></strong>
                                <small><?= e(hari_tanggal($a['date'])) ?><?= !empty($a['time']) ? ' — ' . e($a['time']) : '' ?><?= !empty($a['location']) ? ' @ ' . e($a['location']) : '' ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <?php if (user_portal_boleh('portal-password')): ?>
            <div class="card portal-card">
                <h2>Ubah Password</h2>
                <form method="post" action="" class="portal-password-form">
                    <input type="hidden" name="mode" value="password">
                    <div class="form-group">
                        <label for="password_lama">Password Lama</label>
                        <input type="password" id="password_lama" name="password_lama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password_baru">Password Baru (min. 6 karakter)</label>
                        <input type="password" id="password_baru" name="password_baru" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-accent btn-sm">Simpan Password</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
