<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/users.php';
user_session_start();

$pageTitle = 'Cek Status Pendaftaran';
$activeNav = 'ppdb.php';

if (!isset($_SESSION['csrf_cek'])) {
    $_SESSION['csrf_cek'] = bin2hex(random_bytes(16));
}

$hasil = null;
$cari  = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_cek'], (string)($_POST['csrf'] ?? ''))) {
        $error = 'Sesi form kedaluwarsa. Silakan ulangi pencarian.';
    } else {
        $cari = strtoupper(trim((string)($_POST['kode'] ?? '')));
        if ($cari === '') {
            $error = 'Masukkan kode pendaftaran atau NISN terlebih dahulu.';
        } else {
            $hasil = pendaftar_by_no($cari);
            if (!$hasil) $hasil = pendaftar_cari_nisn($cari);
            if (!$hasil) {
                $error = 'Data tidak ditemukan. Periksa kembali kode pendaftaran atau NISN Anda.';
            }
        }
    }
}

$labelStatus = [
    'pending'      => 'Sedang Diproses',
    'lolos'        => 'Lolos Seleksi',
    'belum_lolos'  => 'Belum Lolos',
];
$labelBayar = [
    'lunas' => 'Lunas',
    'belum' => 'Belum Lunas',
];

include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <div class="container">
        <h1>Cek Status Pendaftaran</h1>
        <p>Masukkan <strong>kode pendaftaran</strong> (mis. PPDB-2027-0001) atau <strong>NISN</strong> Anda. Dapat dipindai langsung dari barcode pada bukti pendaftaran.</p>
    </div>
</div>

<section class="section">
    <div class="container container-narrow">
        <div class="login-card">
            <form method="post" action="" class="cek-form" autocomplete="off">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf_cek']) ?>">
                <label for="kode">Kode Pendaftaran atau NISN</label>
                <input type="text" id="kode" name="kode" value="<?= e($cari) ?>"
                       placeholder="PPDB-2027-0001 atau 0034567890"
                       autofocus autocomplete="off" style="text-transform:uppercase; letter-spacing:.5px;">
                <button type="submit" class="btn btn-primary btn-block">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M15.5 14h-.8l-.3-.3a6.5 6.5 0 1 0-.7.7l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14Z"/></svg>
                    Cek Status
                </button>
            </form>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($hasil): ?>
                <?php
                $st = $hasil['status'] ?? 'pending';
                $sb = $hasil['status_bayar'] ?? 'belum';
                ?>
                <div class="cek-hasil">
                    <div class="cek-hasil-kepala">
                        <?php if (!empty($hasil['foto'])): ?>
                            <img src="<?= e(img_url($hasil['foto'])) ?>" alt="Foto <?= e($hasil['nama_lengkap']) ?>" class="cek-foto">
                        <?php else: ?>
                            <div class="cek-foto cek-foto-kosong">
                                <svg viewBox="0 0 24 24" width="40" height="40" fill="currentColor"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.3 0-8 1.7-8 5v3h16v-3c0-3.3-4.7-5-8-5Z"/></svg>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h2><?= e($hasil['nama_lengkap']) ?></h2>
                            <p class="cek-no"><?= e($hasil['no_pendaftaran']) ?></p>
                        </div>
                    </div>

                    <div class="cek-status-baris">
                        <span class="badge-status badge-status-<?= e($st) ?>"><?= e($labelStatus[$st] ?? ucfirst($st)) ?></span>
                        <span class="badge-status badge-bayar-<?= e($sb) ?>"><?= e($labelBayar[$sb] ?? ucfirst($sb)) ?></span>
                    </div>

                    <table class="cek-tabel">
                        <tr><th>NISN</th><td><?= e($hasil['nisn'] ?: '-') ?></td></tr>
                        <tr><th>Asal Sekolah</th><td><?= e($hasil['asal_sekolah'] ?: '-') ?></td></tr>
                        <tr><th>Jalur</th><td><?= e($hasil['jalur'] ?: '-') ?></td></tr>
                        <tr><th>Pilihan Jurusan 1</th><td><?= e($hasil['jurusan_1'] ?: '-') ?></td></tr>
                        <tr><th>Pilihan Jurusan 2</th><td><?= e($hasil['jurusan_2'] ?: '-') ?></td></tr>
                        <tr><th>Tanggal Daftar</th><td><?= e(tanggal_pendek($hasil['created_at'] ?? '')) ?></td></tr>
                    </table>

                    <p class="cek-hint">Ingin melengkapi data atau mengubah kata sandi? <a href="<?= url_pages('login.php') ?>">Masuk ke Portal Calon Siswa</a>.</p>
                </div>
            <?php else: ?>
                <div class="cek-info">
                    <p><strong>Petunjuk:</strong></p>
                    <ul class="checklist">
                        <li>Kode pendaftaran tercetak pada bukti pendaftaran (contoh: PPDB-2027-0001).</li>
                        <li>Barcode pada bukti pendaftaran dapat dipindai langsung di kolom pencarian.</li>
                        <li>Hasil yang tampil: nama, NISN, asal sekolah, foto, status seleksi, dan status administrasi.</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php';
