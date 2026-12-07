<?php
// Downloads-area auth: shared-secret passwords mapped to roles (not
// per-account logins). Mirrors the old downloads/auth.py.

function role_for_password(string $password): ?string
{
    $submitted = trim($password);
    if ($submitted === '') {
        return null;
    }

    $passwords = [
        'user' => DOWNLOAD_USER_PASSWORD,
        'admin' => DOWNLOAD_ADMIN_PASSWORD,
    ];

    // Compare fixed-length digests so the comparison time does not reveal
    // the length of the real password, and check every role (no early
    // return) so timing does not reveal which role matched.
    $submittedHash = hash('sha256', $submitted, true);
    $match = null;
    foreach ($passwords as $role => $expected) {
        if (hash_equals(hash('sha256', $expected, true), $submittedHash)) {
            $match ??= $role;
        }
    }

    return $match;
}

/** Call at the top of a protected endpoint; exits with 401/403 if unauthorized. */
function role_required(?string $minRole = null): string
{
    $role = $_SESSION[session_role_key()] ?? null;
    if (!in_array($role, ['user', 'admin'], true)) {
        json_response(['detail' => 'Missing session'], 401);
    }
    if ($minRole === 'admin' && $role !== 'admin') {
        json_response(['detail' => 'Permissao negada'], 403);
    }
    return $role;
}
