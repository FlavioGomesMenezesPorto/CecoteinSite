<?php
require_once __DIR__ . '/../../app/config.php';

require_method('GET');
role_required();

$filename = input_string($_GET, 'filename');
if ($filename === '') {
    json_response(['detail' => 'Arquivo nao encontrado'], 404);
}

$stmt = db()->prepare('SELECT 1 FROM tb_downloads WHERE arq_down = :filename');
$stmt->execute(['filename' => $filename]);
if (!$stmt->fetchColumn()) {
    json_response(['detail' => 'Arquivo nao encontrado'], 404);
}

try {
    $path = file_path($filename);
} catch (InvalidFilename $e) {
    json_response(['detail' => 'Nome de arquivo invalido'], 400);
}

if (!is_file($path)) {
    json_response(['detail' => 'Arquivo nao encontrado no servidor'], 404);
}

// basename() of a sanitized name is [A-Za-z0-9._-] only, so it is safe
// inside the quoted header value.
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($path) . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Cache-Control: private, no-store');
readfile($path);
