<?php
// Mengambil input string dari GET atau POST tanpa menerima array.
function ambil($data, $key) {
    return isset($data[$key]) && is_string($data[$key])
        ? trim($data[$key]) : '';
}

// Escape output agar HTML dari pengguna ditampilkan sebagai teks.
function aman($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function panjang($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : preg_match_all('/./us', $value);
}

function wajib($method, $target) {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Location: ' . $target);
        exit;
    }
}
