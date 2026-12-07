<?php
// Uploaded-file storage for the downloads area. Mirrors downloads/storage.py.

class InvalidFilename extends Exception
{
}

// Column sizes of the legacy tb_downloads table (nm_down VARCHAR(100),
// arq_down VARCHAR(150)). The server runs with an empty sql_mode, so longer
// values would be silently truncated instead of rejected.
const DOWNLOAD_NAME_MAX_LENGTH = 100;
const DOWNLOAD_FILENAME_MAX_LENGTH = 150;

function storage_dir(): string
{
    if (!is_dir(ARQUIVOS_DIR)) {
        mkdir(ARQUIVOS_DIR, 0750, true);
    }
    return ARQUIVOS_DIR;
}

function sanitize_filename(string $filename): string
{
    $clean = trim(basename($filename));
    $clean = preg_replace('/[^A-Za-z0-9.\-_]/', '_', $clean);

    if ($clean === '' || $clean === '.' || $clean === '..') {
        throw new InvalidFilename('Nome de arquivo invalido');
    }

    return $clean;
}

// Server-executable / server-config file types. arquivos/ is outside the
// web root and denied by .htaccess, so these could not run today; refusing
// them keeps a future misconfiguration (e.g. arquivos/ moved into
// public_html) from turning an upload into remote code execution.
const BLOCKED_UPLOAD_EXTENSIONS = [
    'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'pht', 'phps', 'phar',
    'cgi', 'pl', 'py', 'asp', 'aspx', 'jsp', 'shtml', 'htaccess', 'htpasswd', 'ini', 'user.ini',
];

/** Extra checks for a new upload's (already sanitized) filename. */
function validate_upload_filename(string $filename): void
{
    if (str_starts_with($filename, '.')) {
        throw new InvalidFilename('Nome de arquivo invalido');
    }

    // Check every extension, not just the last one: Apache may execute
    // "x.php.pdf" as PHP when AddHandler is used.
    $parts = array_map('strtolower', array_slice(explode('.', $filename), 1));
    foreach ($parts as $ext) {
        if (in_array($ext, BLOCKED_UPLOAD_EXTENSIONS, true)) {
            throw new InvalidFilename('Tipo de arquivo nao permitido');
        }
    }
}

/** Saves an uploaded file (from $_FILES), avoiding collisions. Returns the stored filename. */
function save_uploaded_file(string $tmpPath, string $filename): string
{
    $dir = storage_dir();
    $dest = $dir . '/' . $filename;

    if (file_exists($dest)) {
        $filename = bin2hex(random_bytes(16)) . '_' . $filename;
        $dest = $dir . '/' . $filename;
    }

    if (!move_uploaded_file($tmpPath, $dest)) {
        throw new RuntimeException('Falha ao salvar o arquivo enviado');
    }

    return $filename;
}

function delete_file(string $filename): void
{
    $path = storage_dir() . '/' . sanitize_filename($filename);
    if (file_exists($path)) {
        unlink($path);
    }
}

function file_path(string $filename): string
{
    return storage_dir() . '/' . sanitize_filename($filename);
}
