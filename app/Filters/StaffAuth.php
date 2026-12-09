<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi seluruh route /admin agar hanya bisa diakses staf yang login.
 * Pemeriksaan izin per-fitur tetap dilakukan di masing-masing controller.
 */
class StaffAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('admin');

        if (! admin_login_cek()) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
