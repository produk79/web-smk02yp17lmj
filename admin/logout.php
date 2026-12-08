<?php
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/data.php';
user_logout();
header('Location: ' . base_path('/'));
exit;
