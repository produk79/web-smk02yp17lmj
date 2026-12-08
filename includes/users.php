<?php
/**
 * Akun pengguna & peran (administrator, TU, guru, siswa, calon siswa).
 * - Mode Turso : tabel users
 * - Mode demo  : file data/users.json (akun administrator bawaan disemai otomatis)
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/turso.php';

// ====================== PENYIMPANAN JSON (MODE DEMO) ======================

function users_file() {
    return __DIR__ . '/../data/users.json';
}

function &users_muat() {
    static $data = null;
    if ($data !== null) return $data;

    $file = users_file();
    if (file_exists($file)) {
        $data = json_decode((string)file_get_contents($file), true);
        if (is_array($data)) {
            users_seed_admin($data);
            return $data;
        }
    }
    $data = ['users' => []];
    users_seed_admin($data);
    users_simpan($data);
    return $data;
}

function users_simpan($data) {
    if (turso_enabled()) return;
    $dir = dirname(users_file());
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    @file_put_contents(users_file(), json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), LOCK_EX);
}

/** Pastikan minimal ada satu akun administrator. */
function users_seed_admin(&$data) {
    foreach ($data['users'] as $u) {
        if (($u['role'] ?? '') === 'administrator') return;
    }
    $id = 1;
    foreach ($data['users'] as $u) $id = max($id, (int)$u['id'] + 1);
    $data['users'][] = [
        'id' => $id,
        'email' => 'haris.ys01@gmail.com',
        'username' => 'admin',
        'password' => password_hash('123456789', PASSWORD_DEFAULT),
        'nama' => 'Administrator',
        'role' => 'administrator',
        'created_at' => date('Y-m-d H:i:s'),
    ];
}

// ====================== OPERASI PENGGUNA ======================

function users_daftar() {
    if (turso_enabled()) {
        users_pastikan_admin_turso();
        return turso_query('SELECT id, email, username, password, nama, role, created_at FROM users ORDER BY id');
    }
    return users_muat()['users'];
}

function users_cari_email($email) {
    if (turso_enabled()) {
        users_pastikan_admin_turso();
        $rows = turso_query('SELECT * FROM users WHERE email = ?', [$email]);
        return $rows[0] ?? null;
    }
    foreach (users_muat()['users'] as $u) {
        if ($u['email'] === $email) return $u;
    }
    return null;
}

function users_cari_username($username) {
    if ((string)$username === '') return null;
    if (turso_enabled()) {
        users_pastikan_admin_turso();
        $rows = turso_query('SELECT * FROM users WHERE username = ?', [$username]);
        return $rows[0] ?? null;
    }
    foreach (users_muat()['users'] as $u) {
        if (($u['username'] ?? '') === $username) return $u;
    }
    return null;
}

function users_tambah($email, $password, $nama, $role, $username = '') {
    $hash = password_hash((string)$password, PASSWORD_DEFAULT);
    if (turso_enabled()) {
        if ((string)$username !== '') {
            return turso_exec(
                'INSERT INTO users (email, username, password, nama, role, created_at) VALUES (?, ?, ?, ?, ?, ?)',
                [$email, $username, $hash, $nama, $role, date('Y-m-d H:i:s')]
            );
        }
        return turso_exec(
            'INSERT INTO users (email, password, nama, role, created_at) VALUES (?, ?, ?, ?, ?)',
            [$email, $hash, $nama, $role, date('Y-m-d H:i:s')]
        );
    }
    $d = &users_muat();
    $id = 1;
    foreach ($d['users'] as $u) $id = max($id, (int)$u['id'] + 1);
    $d['users'][] = [
        'id' => $id, 'email' => $email, 'username' => (string)$username,
        'password' => $hash, 'nama' => $nama, 'role' => $role, 'created_at' => date('Y-m-d H:i:s'),
    ];
    users_simpan($d);
    return ['last_id' => $id];
}

function users_hapus($id) {
    if (turso_enabled()) {
        return turso_exec('DELETE FROM users WHERE id = ?', [(int)$id]);
    }
    $d = &users_muat();
    $d['users'] = array_values(array_filter($d['users'], fn($u) => (int)$u['id'] !== (int)$id));
    users_simpan($d);
    return ['affected' => 1];
}

function users_ubah_password($email, $passwordBaru) {
    $hash = password_hash((string)$passwordBaru, PASSWORD_DEFAULT);
    if (turso_enabled()) {
        return turso_exec('UPDATE users SET password = ? WHERE email = ?', [$hash, $email]);
    }
    $d = &users_muat();
    foreach ($d['users'] as $i => $u) {
        if ($u['email'] === $email) { $d['users'][$i]['password'] = $hash; break; }
    }
    users_simpan($d);
    return ['affected' => 1];
}

function users_pastikan_admin_turso() {
    if (!turso_enabled()) return;
    $rows = turso_query("SELECT COUNT(*) AS jml FROM users WHERE role = 'administrator'");
    if ((int)($rows[0]['jml'] ?? 0) === 0) {
        users_tambah('haris.ys01@gmail.com', '123456789', 'Administrator', 'administrator');
    }
}

// ====================== SESI & LOGIN ======================

function user_session_start() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function user_login_cek() {
    return !empty($_SESSION['user']);
}

function user_sekarang() {
    return $_SESSION['user'] ?? null;
}

function user_role() {
    return $_SESSION['user']['role'] ?? null;
}

function user_label_role($role) {
    $label = [
        'administrator' => 'Administrator',
        'tu' => 'Tata Usaha (TU)',
        'guru' => 'Guru',
        'siswa' => 'Siswa',
        'calon' => 'Calon Siswa',
    ];
    return $label[$role] ?? ucfirst((string)$role);
}

/** Login dengan email ATAU username + password. Kembalian: true bila berhasil. */
function user_login($identitas, $password) {
    $u = users_cari_email($identitas);
    if (!$u) $u = users_cari_username($identitas);
    if (!$u || !password_verify((string)$password, (string)($u['password'] ?? ''))) {
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$u['id'],
        'email' => $u['email'],
        'nama' => $u['nama'] ?? '',
        'role' => $u['role'] ?? 'calon',
    ];
    return true;
}

function user_logout() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
