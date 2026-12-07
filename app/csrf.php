<?php
// Simple session-backed CSRF token, replacing Django's {% csrf_token %}.

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    $token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return "<input type=\"hidden\" name=\"csrf_token\" value=\"$token\">";
}

function csrf_verify(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';
    return is_string($submitted) && is_string($expected) && $expected !== ''
        && hash_equals($expected, $submitted);
}

function csrf_require(): void
{
    if (!csrf_verify()) {
        json_response(['detail' => 'CSRF token invalido ou ausente'], 403);
    }
}

/**
 * For fetch()-driven endpoints (downloads area): the page sets a
 * JS-readable "csrftoken" cookie via csrf_ensure_cookie(), and the client
 * echoes it back in the X-CSRFToken header on every mutating request.
 */
function csrf_verify_header(): bool
{
    $submitted = $_SERVER['HTTP_X_CSRFTOKEN'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';
    return is_string($submitted) && is_string($expected) && $expected !== ''
        && hash_equals($expected, $submitted);
}

function csrf_require_header(): void
{
    if (!csrf_verify_header()) {
        json_response(['detail' => 'CSRF token invalido ou ausente'], 403);
    }
}

/** Call once when rendering a page whose JS needs to read the CSRF token. */
function csrf_ensure_cookie(): void
{
    $token = csrf_token();
    setcookie('csrftoken', $token, [
        'expires' => 0, // same lifetime as the session cookie it pairs with
        'path' => '/',
        'secure' => request_is_https(),
        'httponly' => false,
        'samesite' => 'Lax',
    ]);
}
