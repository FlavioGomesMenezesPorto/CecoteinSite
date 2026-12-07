<?php
require_once __DIR__ . '/../../app/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$fileId = (int) input_string($_GET, 'id');

if ($method === 'PUT') {
    role_required('admin');
    csrf_require_header();

    $data = parse_body();
    $name = input_string($data, 'name');
    if ($name === '') {
        json_response(['detail' => 'name e obrigatorio'], 400);
    }
    if (mb_strlen($name) > DOWNLOAD_NAME_MAX_LENGTH) {
        json_response(['detail' => 'name deve ter no maximo ' . DOWNLOAD_NAME_MAX_LENGTH . ' caracteres'], 400);
    }

    $exists = db()->prepare('SELECT 1 FROM tb_downloads WHERE cd_down = :id');
    $exists->execute(['id' => $fileId]);
    if (!$exists->fetchColumn()) {
        json_response(['detail' => 'Arquivo nao encontrado'], 404);
    }

    $stmt = db()->prepare('UPDATE tb_downloads SET nm_down = :name WHERE cd_down = :id');
    $stmt->execute(['name' => $name, 'id' => $fileId]);

    json_response(['status' => 'updated']);
}

if ($method === 'DELETE') {
    role_required('admin');
    csrf_require_header();

    $stmt = db()->prepare('SELECT arq_down FROM tb_downloads WHERE cd_down = :id');
    $stmt->execute(['id' => $fileId]);
    $filename = $stmt->fetchColumn();

    if ($filename === false) {
        json_response(['detail' => 'Arquivo nao encontrado'], 404);
    }

    $del = db()->prepare('DELETE FROM tb_downloads WHERE cd_down = :id');
    $del->execute(['id' => $fileId]);

    // The legacy table has no unique key on arq_down and some rows share a
    // file, so only remove it from disk once nothing references it anymore.
    $refs = db()->prepare('SELECT 1 FROM tb_downloads WHERE arq_down = :filename LIMIT 1');
    $refs->execute(['filename' => $filename]);
    if (!$refs->fetchColumn()) {
        delete_file($filename);
    }

    json_response(['status' => 'deleted']);
}

header('Allow: PUT, DELETE');
json_response(['detail' => 'Method not allowed'], 405);
