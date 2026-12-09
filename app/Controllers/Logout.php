<?php

namespace App\Controllers;

class Logout extends BaseController
{
    public function index()
    {
        user_session_start();
        user_logout();

        return redirect()->to(base_url('/'));
    }
}
