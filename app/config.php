<?php
// Central bootstrap: loads .env, exposes config constants, sets error reporting.
// Included by every entry point (public_html/*.php and public_html/api/*.php).

require_once __DIR__ . '/env.php';

define('APP_DIR', __DIR__);
define('BASE_DIR', dirname(__DIR__));

env_load(BASE_DIR . '/.env');

define('APP_DEBUG', strtolower(env('APP_DEBUG', 'false')) === 'true');

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

date_default_timezone_set('America/Sao_Paulo');

// Uploaded download files live outside public_html; served only through
// api/file_download.php, which requires an authenticated session.
define('ARQUIVOS_DIR', BASE_DIR . '/arquivos');

// DB target: "prod" uses MYSQL_*_PROD, anything else uses MYSQL_*_LOCAL.
$dbTarget = env('DB_TARGET', 'local');
$dbSuffix = $dbTarget === 'prod' ? 'PROD' : 'LOCAL';

define('DB_HOST', env_required("MYSQL_HOST_$dbSuffix"));
define('DB_USER', env_required("MYSQL_USER_$dbSuffix"));
define('DB_PASSWORD', env("MYSQL_PASSWORD_$dbSuffix", ''));
define('DB_NAME', env_required("MYSQL_DATABASE_$dbSuffix"));

define('DOWNLOAD_USER_PASSWORD', env_required('DOWNLOAD_USER_PASSWORD'));
define('DOWNLOAD_ADMIN_PASSWORD', env_required('DOWNLOAD_ADMIN_PASSWORD'));

// An empty or shared password would either lock everyone out or make both
// roles indistinguishable (everyone would log in as "user").
if (trim(DOWNLOAD_USER_PASSWORD) === '' || trim(DOWNLOAD_ADMIN_PASSWORD) === '') {
    throw new RuntimeException('DOWNLOAD_USER_PASSWORD e DOWNLOAD_ADMIN_PASSWORD nao podem ser vazias');
}
if (DOWNLOAD_USER_PASSWORD === DOWNLOAD_ADMIN_PASSWORD) {
    throw new RuntimeException('DOWNLOAD_USER_PASSWORD e DOWNLOAD_ADMIN_PASSWORD devem ser diferentes');
}

// Max size of an uploaded download file, in bytes (default 50 MB).
define('UPLOAD_MAX_BYTES', (int) env('UPLOAD_MAX_BYTES', (string) (50 * 1024 * 1024)));

define('EMAIL_REMETENTE', env_required('EMAIL_REMETENTE'));
define('EMAIL_DESTINATARIO', env('EMAIL_DESTINATARIO', EMAIL_REMETENTE));

// Contact-form transport (see app/mailer.php). Same variable names the old
// Django settings used: SMTP_SERVER, SMTP_PORT, EMAIL_SENHA.
define('SMTP_SERVER', trim(env('SMTP_SERVER', '') ?? ''));
define('MAIL_TRANSPORT', strtolower(env('MAIL_TRANSPORT', SMTP_SERVER !== '' ? 'smtp' : 'mail')));
define('SMTP_SECURE', strtolower(env('SMTP_SECURE', 'ssl'))); // ssl (465) | tls (587) | none
define('SMTP_PORT', (int) env('SMTP_PORT', SMTP_SECURE === 'tls' ? '587' : '465'));
define('SMTP_USER', env('SMTP_USER', EMAIL_REMETENTE));
define('SMTP_PASSWORD', env('EMAIL_SENHA', ''));
// CA bundle for TLS verification. Linux hosts already have one; PHP on
// Windows usually does not (see README for how to generate it).
define('SMTP_CAFILE', env('SMTP_CAFILE', ''));

if (MAIL_TRANSPORT === 'smtp' && SMTP_SERVER === '') {
    throw new RuntimeException('MAIL_TRANSPORT=smtp exige SMTP_SERVER no .env');
}

require_once APP_DIR . '/http.php';
send_security_headers();
install_error_handler();

require_once APP_DIR . '/session.php';
require_once APP_DIR . '/ratelimit.php';
require_once APP_DIR . '/csrf.php';
require_once APP_DIR . '/db.php';
require_once APP_DIR . '/storage.php';
require_once APP_DIR . '/auth_downloads.php';
require_once APP_DIR . '/mailer.php';
