<?php
require_once __DIR__ . '/../../app/config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    role_required();

    $rows = db()->query('SELECT cd_down, nm_down, arq_down, data_down FROM tb_downloads ORDER BY data_down DESC')
        ->fetchAll();

    $files = array_map(static fn(array $row) => [
        'id' => (int) $row['cd_down'],
        'name' => $row['nm_down'],
        'filename' => $row['arq_down'],
        'created_at' => $row['data_down'],
    ], $rows);

    json_response(['files' => $files]);
}

if ($method === 'POST') {
    role_required('admin');
    csrf_require_header();

    $name = input_string($_POST, 'name');
    $uploaded = $_FILES['file'] ?? null;

    // is_string() on 'name' rejects "file[]" multi-uploads (arrays).
    if (!is_array($uploaded) || !is_string($uploaded['name'] ?? null)) {
        json_response(['detail' => 'name e file sao obrigatorios'], 400);
    }
    if (in_array($uploaded['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        json_response(['detail' => 'Arquivo muito grande'], 413);
    }
    if ($name === '' || $uploaded['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($uploaded['tmp_name'])) {
        json_response(['detail' => 'name e file sao obrigatorios'], 400);
    }
    if ($uploaded['size'] > UPLOAD_MAX_BYTES) {
        json_response(['detail' => 'Arquivo muito grande'], 413);
    }
    if (mb_strlen($name) > DOWNLOAD_NAME_MAX_LENGTH) {
        json_response(['detail' => 'name deve ter no maximo ' . DOWNLOAD_NAME_MAX_LENGTH . ' caracteres'], 400);
    }

    try {
        $filename = sanitize_filename($uploaded['name']);
        validate_upload_filename($filename);
    } catch (InvalidFilename $e) {
        json_response(['detail' => $e->getMessage()], 400);
    }

    // Leave room for the 33-char collision prefix save_uploaded_file() may add.
    if (strlen($filename) > DOWNLOAD_FILENAME_MAX_LENGTH - 33) {
        json_response(['detail' => 'Nome de arquivo muito longo'], 400);
    }

    $savedFilename = save_uploaded_file($uploaded['tmp_name'], $filename);

    try {
        $stmt = db()->prepare(
            'INSERT INTO tb_downloads (nm_down, arq_down, data_down) VALUES (:name, :filename, NOW())'
        );
        $stmt->execute(['name' => $name, 'filename' => $savedFilename]);
    } catch (Throwable $e) {
        // Don't leave an orphan file on disk if the row couldn't be written.
        delete_file($savedFilename);
        throw $e;
    }

    json_response(['status' => 'ok', 'filename' => $savedFilename]);
}

header('Allow: GET, POST');
json_response(['detail' => 'Method not allowed'], 405);
