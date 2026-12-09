<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
user_session_start();

if (user_login_cek()) {
    $r = user_role();
    header('Location: ' . (in_array($r, ['administrator', 'tu', 'guru'], true) ? base_path('/admin/index.php') : url_pages('portal.php')));
    exit;
}

$errors = [];
$emailLama = '';

if (!isset($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] = bin2hex(random_bytes(16));
}
$terkunci = isset($_SESSION['login_kunci']) && time() < $_SESSION['login_kunci'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf']) || !hash_equals($_SESSION['csrf_login'], (string)$_POST['csrf'])) {
        $errors[] = 'Sesi form tidak valid. Silakan coba lagi.';
    } elseif ($terkunci) {
        $errors[] = 'Terlalu banyak percobaan gagal. Akun dikunci sementara, coba lagi nanti.';
    } else {
        $identitas = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $emailLama = $identitas;

        if ($identitas === '') $errors[] = 'Email atau username wajib diisi.';
        if ($password === '') $errors[] = 'Password wajib diisi.';

        if (!$errors) {
            if (user_login($identitas, $password)) {
                unset($_SESSION['login_gagal'], $_SESSION['login_kunci']);
                $r = user_role();
                header('Location: ' . (in_array($r, ['administrator', 'tu', 'guru'], true) ? base_path('/admin/index.php') : url_pages('portal.php')));
                exit;
            }
            $_SESSION['login_gagal'] = (int)($_SESSION['login_gagal'] ?? 0) + 1;
            if ($_SESSION['login_gagal'] >= 5) {
                $_SESSION['login_kunci'] = time() + 900;
                $errors[] = 'Terlalu banyak percobaan gagal. Login dikunci 15 menit.';
            } else {
                $errors[] = 'Email/username atau password salah.';
            }
        }
    }
}

$pageTitle = 'Login';


        return view('pages/login', get_defined_vars());
    }
}
