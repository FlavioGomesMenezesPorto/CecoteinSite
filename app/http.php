<?php
// Small HTTP helpers shared by the api/*.php endpoints.

function json_response(array $data, int $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_method(string ...$methods): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'], $methods, true)) {
        header('Allow: ' . implode(', ', $methods));
        json_response(['detail' => 'Method not allowed'], 405);
    }
}

/** Reads PUT/DELETE form-encoded bodies (PHP only populates $_POST for POST). */
function parse_body(): array
{
    parse_str(file_get_contents('php://input'), $data);
    return $data;
}

/**
 * Returns $source[$key] as a trimmed string, or '' when missing or not a
 * scalar string. Guards against "field[]=x" arrays, which would otherwise
 * make trim()/hash_equals() throw a TypeError (500 + noisy logs).
 */
function input_string(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/**
 * True when the browser reached us over HTTPS (directly, or through the
 * host's TLS-terminating proxy). Decides the cookies' "secure" flag: a
 * secure cookie on plain HTTP is silently dropped by the browser, which
 * breaks login and CSRF. In production .htaccess forces HTTPS, so cookies
 * are always secure there.
 */
function request_is_https(): bool
{
    $https = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    if ($https !== '' && $https !== 'off') {
        return true;
    }
    if (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
        return true;
    }
    return (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

/**
 * Baseline security headers, sent by PHP as well as .htaccess so they still
 * apply if mod_headers is unavailable on the host.
 */
function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header_remove('X-Powered-By');
}

/**
 * In production, never leak stack traces, file paths or SQL errors: log
 * the details and answer with a generic message instead.
 */
function install_error_handler(): void
{
    if (APP_DEBUG) {
        return; // keep PHP's default, detailed output while developing
    }

    set_exception_handler(static function (Throwable $e): void {
        error_log('Unhandled ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

        if (!headers_sent()) {
            http_response_code(500);
        }

        $isApi = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/');
        if ($isApi) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode(['detail' => 'Erro interno do servidor']);
        } else {
            echo 'Erro interno do servidor. Tente novamente mais tarde.';
        }
    });
}
