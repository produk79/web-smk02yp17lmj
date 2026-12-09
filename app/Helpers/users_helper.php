<?php
/**
 * Akun pengguna & peran (administrator, TU, guru, siswa, calon siswa).
 * - Mode Turso : tabel users
 * - Mode demo  : file data/users.json (akun administrator bawaan disemai otomatis)
 */


// ====================== PENYIMPANAN JSON (MODE DEMO) ======================

function users_file() {
    return WRITEPATH . 'data/users.json';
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

// ====================== HAK AKSES PORTAL (SISWA & CALON SISWA) ======================

/** Fitur portal yang dapat diatur untuk siswa dan calon siswa. */
function portal_permission_features() {
    return [
        'portal'          => 'Portal Siswa (Dashboard)',
        'portal-lengkapi' => 'Lengkapi Data Pendaftaran',
        'portal-status'   => 'Lihat Status PPDB',
        'portal-password' => 'Ubah Password',
    ];
}

function portal_permission_roles() {
    return ['siswa', 'calon'];
}

function portal_permission_file() {
    return WRITEPATH . 'data/portal_permissions.json';
}

function portal_permission_defaults() {
    return ['siswa' => true, 'calon' => true];
}

/** Semua izin portal; nilai null berarti belum diatur dan memakai default. */
function portal_permission_all() {
    static $all = null;
    if ($all !== null) return $all;

    $features = array_keys(portal_permission_features());
    $all = [];
    foreach (portal_permission_roles() as $role) {
        foreach ($features as $feature) $all[$role][$feature] = null;
    }

    if (turso_enabled()) {
        try {
            $rows = turso_query("SELECT role, feature, allowed FROM role_permissions WHERE role IN ('siswa','calon')");
            foreach ($rows as $row) {
                $role = (string)($row['role'] ?? '');
                $feature = (string)($row['feature'] ?? '');
                if (isset($all[$role]) && array_key_exists($feature, $all[$role])) {
                    $all[$role][$feature] = (int)$row['allowed'] === 1;
                }
            }
        } catch (Throwable $e) { /* tabel akan dibuat saat hak akses disimpan */ }
    } else {
        $file = portal_permission_file();
        $json = is_file($file) ? json_decode((string)file_get_contents($file), true) : [];
        if (is_array($json)) {
            foreach ($json as $role => $items) {
                if (!isset($all[$role]) || !is_array($items)) continue;
                foreach ($items as $feature => $allowed) {
                    if (array_key_exists($feature, $all[$role])) $all[$role][$feature] = (bool)$allowed;
                }
            }
        }
    }

    $defaults = portal_permission_defaults();
    foreach ($all as $role => &$items) {
        foreach ($items as $feature => $value) {
            if ($value === null) $items[$feature] = !empty($defaults[$role]);
        }
    }
    unset($items);
    return $all;
}

function portal_permission_save($permissions) {
    $features = array_keys(portal_permission_features());
    $clean = [];
    foreach (portal_permission_roles() as $role) {
        $clean[$role] = [];
        foreach ($features as $feature) {
            $clean[$role][$feature] = !empty($permissions[$role][$feature]);
        }
    }

    if (turso_enabled()) {
        turso_exec('CREATE TABLE IF NOT EXISTS role_permissions (id INTEGER PRIMARY KEY AUTOINCREMENT, role TEXT NOT NULL, feature TEXT NOT NULL, allowed INTEGER NOT NULL DEFAULT 0, UNIQUE(role, feature))');
        foreach ($clean as $role => $items) {
            foreach ($items as $feature => $allowed) {
                turso_exec('INSERT OR REPLACE INTO role_permissions (role, feature, allowed) VALUES (?, ?, ?)', [$role, $feature, $allowed ? 1 : 0]);
            }
        }
    } else {
        $dir = dirname(portal_permission_file());
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        @file_put_contents(portal_permission_file(), json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    }
    return $clean;
}

/** Cek apakah pengguna (siswa/calon) boleh membuka fitur portal tertentu. */
function user_portal_boleh($feature) {
    if (!user_login_cek()) return false;
    if (user_role() === 'administrator') return true;
    if (!in_array(user_role(), portal_permission_roles(), true)) return false;
    $all = portal_permission_all();
    return !empty($all[user_role()][$feature]);
}

/** Ekstrak nomor fitur portal dari nama file (mis. portal-lengkapi.php). */
function portal_feature_key($page = null) {
    if ($page === null) $page = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $map = [
        'portal.php'           => 'portal',
        'portal-lengkapi.php'  => 'portal-lengkapi',
        'cek-status.php'       => 'portal-status',
    ];
    if (isset($map[$page])) return $map[$page];
    return 'portal';
}

// ====================== SESI & LOGIN ======================

function user_session_start() {
    if (is_cli()) return;

    // Sudah ada session aktif (mis. dimulai lebih awal oleh kode lama).
    if (session_status() === PHP_SESSION_ACTIVE) return;

    // Gunakan session CI4 agar tidak bentrok dengan session handler framework.
    if (class_exists('\Config\Services')) {
        $session = \Config\Services::session();
        $session->start();
        return;
    }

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
    if (function_exists('session')) {
        session()->regenerate(true);
    } else {
        session_regenerate_id(true);
    }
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

    if (function_exists('session')) {
        session()->destroy();
        return;
    }

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
