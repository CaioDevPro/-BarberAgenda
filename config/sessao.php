<?php

session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

function tokenValido(): bool {
    $token = $_POST['token'] ?? null;
    return is_string($token) && isset($_SESSION['token'])
        && hash_equals($_SESSION['token'], $token);
}
