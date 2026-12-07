<?php
// Small file-based rate limiter (no Redis/APCu on shared hosting).
// State lives in BASE_DIR/var/ratelimit, outside public_html.
// Keys are hashed, so no raw IP addresses are written to disk.

const RATELIMIT_DIR_NAME = 'var/ratelimit';

function ratelimit_client_ip(): string
{
    // Only REMOTE_ADDR: X-Forwarded-For is client-controlled and would let
    // an attacker pick a fresh "IP" for every request.
    return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function ratelimit_file(string $bucket, string $key): string
{
    $dir = BASE_DIR . '/' . RATELIMIT_DIR_NAME;
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    return $dir . '/' . $bucket . '_' . hash('sha256', $key) . '.json';
}

/**
 * Reads the timestamps of recent hits for $bucket/$key inside $window
 * seconds, optionally appending a new hit. Returns the hit count.
 */
function ratelimit_touch(string $bucket, string $key, int $window, bool $record): int
{
    $path = ratelimit_file($bucket, $key);
    $fh = @fopen($path, 'c+');
    if ($fh === false) {
        // Fail open rather than locking everyone out if the dir is unwritable.
        error_log("ratelimit: cannot open $path");
        return 0;
    }

    try {
        flock($fh, LOCK_EX);
        $raw = stream_get_contents($fh);
        $hits = json_decode($raw ?: '[]', true);
        if (!is_array($hits)) {
            $hits = [];
        }

        $now = time();
        $hits = array_values(array_filter($hits, static fn($t) => is_int($t) && $t > $now - $window));
        if ($record) {
            $hits[] = $now;
        }

        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($hits));
        fflush($fh);
        flock($fh, LOCK_UN);

        return count($hits);
    } finally {
        fclose($fh);
    }
}

/** Exits with HTTP 429 if $bucket already has $max hits for this client in $window seconds. */
function ratelimit_block_if_exceeded(string $bucket, int $max, int $window, ?string $key = null): void
{
    $key ??= ratelimit_client_ip();
    if (ratelimit_touch($bucket, $key, $window, false) >= $max) {
        header('Retry-After: ' . $window);
        json_response(['detail' => 'Muitas tentativas. Tente novamente mais tarde.'], 429);
    }
}

function ratelimit_hit(string $bucket, int $window, ?string $key = null): void
{
    ratelimit_touch($bucket, $key ?? ratelimit_client_ip(), $window, true);
}

function ratelimit_reset(string $bucket, ?string $key = null): void
{
    $path = ratelimit_file($bucket, $key ?? ratelimit_client_ip());
    if (is_file($path)) {
        @unlink($path);
    }
}
