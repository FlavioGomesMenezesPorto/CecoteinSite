<?php
// DEV ONLY: router for PHP's built-in server (php -S), which ignores
// public_html/.htaccess. Mirrors its rewrite rules so the site works
// locally. Not used in production (Apache reads .htaccess there).
//
//   php -S 127.0.0.1:8000 -t public_html dev-router.php

$docRoot = __DIR__ . '/public_html';
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Same as the .htaccess dotfile block.
if (preg_match('#(^|/)\.#', $path)) {
    http_response_code(403);
    exit('Forbidden');
}

$routes = [
    '#^/$#' => 'index.php',
    '#^/sustentabilidade/?$#' => 'sustentabilidade.php',
    '#^/sistemas/?$#' => 'sistemas.php',
    '#^/downloads/?$#' => 'downloads.php',
    '#^/contato/enviar/?$#' => 'api/contato.php',
    '#^/api/auth/?$#' => 'api/auth.php',
    '#^/api/session/?$#' => 'api/session.php',
    '#^/api/logout/?$#' => 'api/logout.php',
    '#^/api/files/download/(.+)$#' => 'api/file_download.php?filename',
    '#^/api/files/([0-9]+)/?$#' => 'api/file_item.php?id',
    '#^/api/files/?$#' => 'api/files.php',
];

foreach ($routes as $pattern => $target) {
    if (preg_match($pattern, $path, $m)) {
        [$script, $param] = array_pad(explode('?', $target, 2), 2, null);
        if ($param !== null) {
            $_GET[$param] = $m[1];
        }
        $_SERVER['SCRIPT_NAME'] = '/' . $script;
        chdir(dirname($docRoot . '/' . $script));
        require $docRoot . '/' . $script;
        return true;
    }
}

// Static files (assets) and direct *.php requests: let the server handle them.
// Anything else is a 404, as on Apache (php -S would otherwise fall back to
// index.php and answer 200 for any unknown URL).
if (is_file($docRoot . $path)) {
    return false;
}
http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
exit('Not Found');
