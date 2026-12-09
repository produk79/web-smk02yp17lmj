<?php admin_header('Pendaftar PPDB', 'pendaftar');
?>

<div class="admin-card">
    <h2>Daftar Pendaftar (<?= count($daftar) ?>)</h2>
    <div class="admin-tabel-wrap">
        <table class="admin-tabel">
            <thead>
                <tr>
                    <th>No. Pendaftaran</th>
                    <th>Nama</th>
                    <th>Asal Sekolah</th>
                    <th>Pilihan 1</th>
                    <th>Jalur</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$daftar): ?>
                    <tr><td colspan="7" class="admin-tabel-kosong">Belum ada pendaftar.</td></tr>
                <?php endif; ?>
                <?php foreach ($daftar as $d): ?>
                    <tr>
                        <td><strong><?= e($d['no_pendaftaran'] ?? '-') ?></strong></td>
                        <td><?= e($d['nama_lengkap'] ?? '-') ?></td>
                        <td><?= e($d['asal_sekolah'] ?? '-') ?></td>
                        <td><?= e($d['jurusan_1'] ?? '-') ?></td>
                        <td><?= e($d['jalur'] ?? '-') ?></td>
                        <td>
                            <span class="badge-status <?= e($statusKelas[$d['status'] ?? 'pending'] ?? 'badge-status-pending') ?>">
                                <?= e($statusLabel[$d['status'] ?? 'pending'] ?? 'Menunggu Verifikasi') ?>
                            </span>
                            <span class="badge-status <?= e($bayarKelas[$d['status_bayar'] ?? 'belum'] ?? 'badge-bayar-belum') ?>">
                                <?= e($bayarLabel[$d['status_bayar'] ?? 'belum'] ?? 'Belum Lunas') ?>
                            </span>
                        </td>
                        <td><a href="?no=<?= e(rawurlencode($d['no_pendaftaran'] ?? '')) ?>" class="admin-btn-kecil">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
