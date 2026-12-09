<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
require_once dirname(__DIR__) . '/includes/karyawan.php';
require_once dirname(__DIR__) . '/includes/lacak.php';
admin_require_login();

$u = user_sekarang();
$statistik = [
    ['label' => 'Berita', 'jumlah' => count(konten_posts('berita')), 'warna' => 'biru', 'link' => 'artikel.php?kategori=berita'],
    ['label' => 'Pengumuman', 'jumlah' => count(konten_posts('pengumuman')), 'warna' => 'amber', 'link' => 'artikel.php?kategori=pengumuman'],
    ['label' => 'Kegiatan', 'jumlah' => count(konten_kegiatan()), 'warna' => 'hijau', 'link' => 'kegiatan.php'],
    ['label' => 'Agenda', 'jumlah' => count(konten_agenda()), 'warna' => 'ungu', 'link' => 'agenda.php'],
    ['label' => 'Galeri', 'jumlah' => count(konten_galeri()), 'warna' => 'teal', 'link' => 'galeri.php'],
    ['label' => 'Prestasi', 'jumlah' => count(konten_prestasi()), 'warna' => 'biru', 'link' => 'prestasi.php'],
    ['label' => 'Karyawan', 'jumlah' => karyawan_jumlah(), 'warna' => 'teal', 'link' => admin_boleh([], 'karyawan') ? 'karyawan.php' : ''],
    ['label' => 'Sarana', 'jumlah' => count(konten_sarana()), 'warna' => 'hijau', 'link' => 'sarana.php'],
    ['label' => 'Jurusan', 'jumlah' => count(konten_jurusan()), 'warna' => 'amber', 'link' => admin_boleh([], 'jurusan') ? 'jurusan.php' : ''],
    ['label' => 'Pendaftar PPDB', 'jumlah' => jumlah_pendaftar(), 'warna' => 'merah', 'link' => admin_boleh([], 'pendaftar') ? 'pendaftar.php' : ''],
    ['label' => 'Pesan Kontak', 'jumlah' => jumlah_pesan(), 'warna' => 'teal', 'link' => admin_boleh([], 'pesan') ? 'pesan.php' : ''],
    ['label' => 'Pengunjung', 'jumlah' => lacak_ringkasan()['unik'], 'warna' => 'ungu', 'link' => admin_boleh([], 'pengunjung') ? 'pengunjung.php' : ''],
];

admin_header('Dashboard', 'dashboard');
?>

<?php if (user_role() === 'administrator'): ?>
<div class="admin-card admin-card-acak">
    <div>
        <h2>Isi Semua Konten Secara Acak</h2>
        <p>Berita, pengumuman, kegiatan, agenda, prestasi, sarana, visi misi, profil, dan sambutan kepala sekolah akan <strong>diganti seluruhnya</strong> dengan konten acak baru. Berguna untuk mengisi beranda dengan cepat.</p>
    </div>
    <form method="post" action="<?= e(base_path('/admin/acak.php')) ?>"
          onsubmit="return confirm('Seluruh konten akan DIGANTI dengan data acak baru. Lanjutkan?');">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>">
        <button type="submit" class="admin-btn-acak">&#127922; Isi Data Acak</button>
    </form>
</div>
<?php endif; ?>

<div class="admin-card admin-card-selamat">
    <p>Halo, <strong><?= e($u['nama']) ?></strong> — kamu login sebagai <strong><?= e(user_label_role($u['role'])) ?></strong>.</p>
</div>

<div class="admin-stat-grid">
    <?php foreach ($statistik as $s): ?>
        <div class="admin-stat admin-stat-<?= e($s['warna']) ?>">
            <span class="admin-stat-angka"><?= number_format($s['jumlah'], 0, ',', '.') ?></span>
            <span class="admin-stat-label"><?= e($s['label']) ?></span>
            <?php if ($s['link']): ?>
                <a href="<?= e(base_path('/admin/' . $s['link'])) ?>" class="admin-stat-link">Kelola &rarr;</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="admin-card">
    <h2>Menu Kelola Konten</h2>
    <div class="admin-menu-grid">
        <?php
        $menuKelola = [
            ['Berita', 'Tulis dan kelola berita sekolah', 'artikel.php?kategori=berita', []],
            ['Pengumuman', 'Kelola pengumuman resmi sekolah', 'artikel.php?kategori=pengumuman', []],
            ['Kegiatan', 'Dokumentasi kegiatan siswa', 'kegiatan.php', []],
            ['Agenda', 'Jadwal agenda mendatang', 'agenda.php', []],
            ['Galeri', 'Kelola foto fasilitas dan lomba', 'galeri.php', []],
            ['Prestasi', 'Daftar prestasi siswa & tim', 'prestasi.php', []],
            ['Data Karyawan', 'Kelola data karyawan, jabatan, dan status kepegawaian', 'karyawan.php', []],
            ['Sarana & Prasarana', 'Fasilitas yang tampil di halaman profil', 'sarana.php', []],
            ['Jurusan', 'Kelola kompetensi keahlian', 'jurusan.php', ['administrator', 'tu']],
            ['Pengaturan PPDB', 'Batas waktu, kuota, dan info pendaftaran', 'ppdb.php', ['administrator', 'tu']],
            ['Pesan Kontak', 'Baca & hapus pesan dari form kontak', 'pesan.php', ['administrator', 'tu']],
            ['Mitra Industri', 'Upload logo & data mitra industri', 'mitra.php', ['administrator', 'tu']],
            ['Pendaftar PPDB', 'Verifikasi & ubah status pendaftar', 'pendaftar.php', ['administrator', 'tu']],
            ['Pengunjung', 'Statistik pengunjung: kota, negara, durasi', 'pengunjung.php', ['administrator']],
            ['Visi & Misi', 'Ubah visi dan daftar misi sekolah', 'visi-misi.php', ['administrator', 'tu']],
            ['Profil Sekolah', 'Tentang sekolah dan riwayat sejarah', 'profil.php', ['administrator', 'tu']],
            ['Sambutan Kepsek', 'Foto dan kata sambutan kepala sekolah', 'sambutan.php', ['administrator', 'tu']],
            ['Pengguna', 'Kelola akun TU, guru, dan siswa', 'pengguna.php', ['administrator']],
            ['Pengaturan Server', 'Koneksi database & backup website', 'server.php', ['administrator']],
            ['API Eksternal', 'Konfigurasi API key sumber eksternal', 'api-eksternal.php', ['administrator']],
        ];
        foreach ($menuKelola as $m):
            $fiturKartu = preg_replace('/\.php.*$/', '', $m[2]);
            if ($fiturKartu === 'artikel') $fiturKartu = (strpos($m[2], 'pengumuman') !== false ? 'pengumuman' : 'berita');
            if (!admin_boleh($m[3], $fiturKartu)) continue;
        ?>
            <a href="<?= e(base_path('/admin/' . $m[2])) ?>" class="admin-menu-item">
                <strong><?= e($m[0]) ?></strong>
                <span><?= e($m[1]) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php admin_footer(); ?>
