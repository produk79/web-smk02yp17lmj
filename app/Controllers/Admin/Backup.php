<?php

namespace App\Controllers\Admin;

class Backup extends BaseAdmin
{
    public function index()
    {
        admin_require_login(['administrator']);

        // Kumpulkan seluruh data website sebagai snapshot JSON
        $backup = [
            'dibuat' => date('Y-m-d H:i:s'),
            'situs'  => SITE_NAME,
            'sumber' => DEMO_MODE ? 'demo (file lokal)' : 'turso',
        ];

        if (turso_enabled()) {
            $tabel = ['posts', 'agenda', 'kegiatan', 'galeri', 'hero_slides', 'prestasi', 'partners', 'stats', 'jurusan', 'pengaturan', 'users', 'pendaftar', 'pesan', 'pengunjung', 'kunjungan', 'ip_cache', 'jenis_ppdb', 'jadwal_ppdb', 'sekolah'];
            foreach ($tabel as $t) {
                try {
                    $backup['tabel'][$t] = turso_query('SELECT * FROM ' . $t);
                } catch (\Throwable $e) {
                    $backup['tabel'][$t] = ['error' => $e->getMessage()];
                }
            }
        } else {
            $backup['konten']   = konten_muat();
            $backup['users']    = users_daftar();
            $backup['pendaftar'] = pendaftar_daftar();
            $pesanLog = WRITEPATH . 'data/pesan.log';
            if (file_exists($pesanLog)) {
                $backup['pesan'] = array_map('json_decode', array_filter(file($pesanLog, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)));
            }
        }

        $namaFile = 'backup-' . preg_replace('/[^a-z0-9-]/i', '-', SITE_SHORT) . '-' . date('Ymd-His') . '.json';

        return $this->response
            ->setHeader('Content-Type', 'application/json; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $namaFile . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(json_encode($backup, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    }
}
