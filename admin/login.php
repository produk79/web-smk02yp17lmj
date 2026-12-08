<?php
require_once __DIR__ . '/includes/auth.php';

// Login terpusat untuk semua peran kini ada di /pages/login.php
if (admin_login_cek()) {
    header('Location: ' . base_path('/admin/index.php'));
} else {
    header('Location: ' . base_path('/pages/login.php'));
}
exit;
