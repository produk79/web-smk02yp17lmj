<?php

namespace App\Controllers\Admin;

class Pengunjung extends BaseAdmin
{
    public function index()
    {
admin_require_login(['administrator']);

$ringkas   = lacak_ringkasan();
$topKota   = lacak_top_kota(5);
$topNegara = lacak_top_negara(5);
$perangkat = lacak_perangkat_list(50);
$harian    = lacak_harian(7);

$kotaTeras  = $topKota[0]['kota'] ?? '—';
$kotaJml    = $topKota[0]['jml'] ?? 0;
$negaraTeras = $topNegara[0]['negara'] ?? '—';
$negaraJml  = $topNegara[0]['jml'] ?? 0;

        return view('admin/pengunjung', get_defined_vars());
    }
}
