<?php
require_once __DIR__ . '/../../app/config.php';

require_method('POST');
csrf_require_header();

// Brute-force protection: the downloads area uses two shared passwords, so
// cap failed attempts per client IP (and globally, against distributed
// guessing) before checking the password at all.
const AUTH_FAIL_WINDOW = 15 * 60;
const AUTH_FAIL_MAX_PER_IP = 5;
const AUTH_FAIL_MAX_GLOBAL = 100;

ratelimit_block_if_exceeded('auth_fail', AUTH_FAIL_MAX_PER_IP, AUTH_FAIL_WINDOW);
ratelimit_block_if_exceeded('auth_fail_global', AUTH_FAIL_MAX_GLOBAL, AUTH_FAIL_WINDOW, 'global');

$password = input_string($_POST, 'password');
$role = role_for_password($password);

if (!$role) {
    ratelimit_hit('auth_fail', AUTH_FAIL_WINDOW);
    ratelimit_hit('auth_fail_global', AUTH_FAIL_WINDOW, 'global');
    json_response(['status' => 'invalido']);
}

ratelimit_reset('auth_fail');
session_login($role);
csrf_ensure_cookie(); // session_login() rotated the token; hand the new one to the JS

json_response(['status' => $role]);
