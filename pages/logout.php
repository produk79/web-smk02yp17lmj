<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/users.php';
user_session_start();
user_logout();
header('Location: ' . base_path('/'));
exit;
