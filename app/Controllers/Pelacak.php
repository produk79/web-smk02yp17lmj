<?php

namespace App\Controllers;

class Pelacak extends BaseController
{
    /** Titik akhir pelaporan durasi kunjungan (dipanggil JS via sendBeacon). */
    public function selesai()
    {
        $id     = (int) $this->request->getPost('id');
        $durasi = (int) $this->request->getPost('durasi');

        if ($id > 0 && $durasi > 0) {
            lacak_selesai($id, $durasi);
        }

        return $this->response->setStatusCode(204);
    }
}
