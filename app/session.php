<?php
// Session bootstrap. Mirrors the Django session config this replaces:
// 8h lifetime, secure cookie in production, session-backed auth for the
// downloads area (see auth_downloads.php).

const SESSION_LIFETIME = 60 * 60 * 8; // 8h, same as the old bearer-token TTL

if (session_status() === PHP_SESSION_NONE) {
    // Reject session IDs the server never issued (blocks session fixation
    // via an attacker-chosen cookie) and never accept IDs from the URL.
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.gc_maxlifetime', (string) SESSION_LIFETIME);

    session_set_cookie_params([
        // Browser-session cookie: the server-side expiry below is what
        // actually bounds how long a login lasts.
        'lifetime' => 0,
        'path' => '/',
        'secure' => request_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('cecotein_session');
    session_start();

    // Enforce the 8h limit server-side: shared hosts often run their own
    // session GC with a different lifetime, so gc_maxlifetime alone is not
    // a reliable expiry.
    $loginAt = $_SESSION['download_login_at'] ?? null;
    if (isset($_SESSION['download_role']) && (!is_int($loginAt) || time() - $loginAt > SESSION_LIFETIME)) {
        unset($_SESSION['download_role'], $_SESSION['download_login_at']);
    }
}

function session_role_key(): string
{
    return 'download_role';
}

/** Marks the current session as logged in with $role (call after password check). */
function session_login(string $role): void
{
    session_regenerate_id(true);
    $_SESSION[session_role_key()] = $role;
    $_SESSION['download_login_at'] = time();
    // Fresh CSRF token for the authenticated session.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
