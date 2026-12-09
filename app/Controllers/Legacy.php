<?php

namespace App\Controllers;

/**
 * Mengalihkan URL lama (pages/*.php, admin/*.php) ke route CI4 yang baru.
 */
class Legacy extends BaseController
{
    public function pages($file = null)
    {
        return $this->redirectLegacy('pages/' . $file);
    }

    public function admin($file = null)
    {
        return $this->redirectLegacy('admin/' . $file);
    }

    private function redirectLegacy(string $path)
    {
        $path = str_replace('\\', '/', $path);
        $map  = legacy_route_map();

        if (! array_key_exists($path, $map)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $route = $map[$path];

        return redirect()->to($route === '' ? base_url('/') : base_url($route));
    }
}
