<?php
/**
 * Klien Turso (SQLite over HTTP) untuk PHP.
 * Menggunakan endpoint /v2/pipeline (protokol Hrana) dengan curl.
 * Dokumentasi: https://docs.turso.tech/sdk/http/reference
 */

function turso_enabled() {
    return defined('TURSO_URL') && TURSO_URL !== '' && defined('TURSO_TOKEN') && TURSO_TOKEN !== '';
}

/** Normalisasi URL Turso: libsql://host → https://host (endpoint HTTP memakai https). */
function turso_url_normal($url) {
    $url = rtrim(trim((string)$url), '/');
    if (stripos($url, 'libsql://') === 0) {
        $url = 'https://' . substr($url, strlen('libsql://'));
    }
    return $url;
}

function turso_request($sql, $args = []) {
    $url = turso_url_normal(TURSO_URL) . '/v2/pipeline';

    $stmt = ['sql' => $sql];
    if (count($args)) {
        $stmt['args'] = [];
        foreach ($args as $a) {
            if (is_int($a))         { $type = 'integer'; $value = (string)$a; }
            elseif (is_float($a))   { $type = 'float';   $value = (string)$a; }
            elseif ($a === null)    { $type = 'null';    $value = null; }
            else                    { $type = 'text';    $value = (string)$a; }

            $item = ['type' => $type];
            if ($type === 'null') $item['value'] = null;
            else $item['value'] = $value;
            $stmt['args'][] = $item;
        }
    }

    $body = json_encode(['requests' => [
        ['type' => 'execute', 'stmt' => $stmt],
        ['type' => 'close'],
    ]]);

    $headers = [
        'Authorization: Bearer ' . TURSO_TOKEN,
        'Content-Type: application/json',
    ];

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $res = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($res === false) {
            throw new RuntimeException('Gagal terhubung ke Turso: ' . $err);
        }
    } else {
        $ctx = stream_context_create(['http' => [
            'method'        => 'POST',
            'header'        => implode("\r\n", $headers),
            'content'       => $body,
            'timeout'       => 15,
            'ignore_errors' => true,
        ]]);
        $res = file_get_contents($url, false, $ctx);
        if ($res === false) {
            throw new RuntimeException('Gagal terhubung ke Turso (curl tidak tersedia).');
        }
    }

    $json = json_decode($res, true);
    if (!is_array($json) || !isset($json['results'][0])) {
        throw new RuntimeException('Respons Turso tidak valid.');
    }
    $r = $json['results'][0];
    if (($r['type'] ?? '') !== 'ok') {
        $msg = $r['error']['message'] ?? json_encode($r);
        throw new RuntimeException('Error Turso: ' . $msg);
    }
    return $r['response']['result'] ?? null;
}

/** SELECT — mengembalikan array asosiatif */
function turso_query($sql, $args = []) {
    if (!turso_enabled()) return [];
    $result = turso_request($sql, $args);
    $cols = array_column($result['cols'] ?? [], 'name');
    $rows = [];
    foreach ($result['rows'] ?? [] as $row) {
        $assoc = [];
        foreach ($row as $i => $cell) {
            $type = $cell['type'] ?? 'text';
            $v    = $cell['value'] ?? null;
            if ($type === 'integer') $v = ($v === null) ? null : (int)$v;
            elseif ($type === 'float') $v = ($v === null) ? null : (float)$v;
            elseif ($type === 'null') $v = null;
            $assoc[$cols[$i] ?? $i] = $v;
        }
        $rows[] = $assoc;
    }
    return $rows;
}

/** INSERT / UPDATE / DELETE — mengembalikan info last_id & affected */
function turso_exec($sql, $args = []) {
    if (!turso_enabled()) return null;
    $result = turso_request($sql, $args);
    return [
        'last_id'  => isset($result['last_insert_rowid']) ? (int)$result['last_insert_rowid'] : null,
        'affected' => (int)($result['affected_row_count'] ?? 0),
    ];
}
