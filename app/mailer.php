<?php
// Sends contact-form notifications.
//
// Two transports, chosen by MAIL_TRANSPORT in .env:
//   smtp - authenticated SMTP over TLS (Locaweb: email-ssl.com.br:465).
//          Works anywhere, including Windows dev machines. Default when
//          SMTP_SERVER is set.
//   mail - PHP's native mail(), using the host's local mail transport (no
//          login). Only works where the server has sendmail configured.
//
// The SMTP client below is intentionally tiny (no Composer on the shared
// host): EHLO, STARTTLS or implicit TLS, AUTH PLAIN/LOGIN, MAIL/RCPT/DATA.

class MailException extends Exception
{
}

/** Sends a multipart/alternative (text + HTML) email. */
function send_contact_email(
    string $to,
    string $from,
    string $subject,
    string $textBody,
    string $htmlBody,
    ?string $replyTo = null
): void {
    foreach ([$to, $from, (string) $replyTo] as $addr) {
        // Addresses end up in headers and SMTP commands: no CR/LF, no <>.
        if (preg_match('/[\r\n<>]/', $addr)) {
            throw new MailException('Endereco de e-mail invalido');
        }
    }

    $boundary = 'cecotein_' . bin2hex(random_bytes(12));
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $domain = substr(strrchr($from, '@') ?: '@localhost', 1);

    $headers = [
        'From: ' . $from,
        'Date: ' . date(DATE_RFC2822),
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $domain . '>',
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
    ];
    if ($replyTo) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }

    $body = "--$boundary\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($textBody))
        . "--$boundary\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($htmlBody))
        . "--$boundary--\r\n";

    if (MAIL_TRANSPORT === 'smtp') {
        $message = implode("\r\n", array_merge(
            ['To: ' . $to, 'Subject: ' . $encodedSubject],
            $headers
        )) . "\r\n\r\n" . $body;
        smtp_send($from, [$to], $message);
        return;
    }

    $ok = mail($to, $encodedSubject, $body, implode("\r\n", $headers));
    if (!$ok) {
        throw new MailException('Falha ao enviar e-mail via mail() do PHP');
    }
}

/**
 * Minimal authenticated SMTP client. Refuses to send credentials over an
 * unencrypted connection unless SMTP_SECURE=none (local catchers only).
 */
function smtp_send(string $from, array $recipients, string $message): void
{
    $host = SMTP_SERVER;
    $port = SMTP_PORT;
    $secure = SMTP_SECURE; // ssl | tls | none

    $ssl = ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host];
    if (SMTP_CAFILE !== '') {
        $ssl['cafile'] = SMTP_CAFILE;
    }
    $context = stream_context_create(['ssl' => $ssl]);

    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $sock = @stream_socket_client($remote, $errno, $errstr, 20, STREAM_CLIENT_CONNECT, $context);
    if (!$sock) {
        throw new MailException("SMTP: falha ao conectar em $host:$port ($errstr)");
    }
    stream_set_timeout($sock, 30);

    try {
        smtp_expect($sock, [220]);
        $ehlo = smtp_cmd($sock, 'EHLO ' . smtp_client_name(), [250]);

        if ($secure === 'tls') {
            smtp_cmd($sock, 'STARTTLS', [220]);
            if (!stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new MailException('SMTP: falha ao iniciar TLS');
            }
            $ehlo = smtp_cmd($sock, 'EHLO ' . smtp_client_name(), [250]);
        } elseif ($secure !== 'ssl' && SMTP_PASSWORD !== '') {
            throw new MailException('SMTP: recusando enviar senha sem criptografia (SMTP_SECURE=none)');
        }

        if (SMTP_PASSWORD !== '') {
            if (preg_match('/^250[ -]AUTH\b.*\bPLAIN\b/mi', $ehlo)) {
                smtp_cmd($sock, 'AUTH PLAIN ' . base64_encode("\0" . SMTP_USER . "\0" . SMTP_PASSWORD), [235], true);
            } else {
                smtp_cmd($sock, 'AUTH LOGIN', [334]);
                smtp_cmd($sock, base64_encode(SMTP_USER), [334], true);
                smtp_cmd($sock, base64_encode(SMTP_PASSWORD), [235], true);
            }
        }

        smtp_cmd($sock, 'MAIL FROM:<' . $from . '>', [250]);
        foreach ($recipients as $rcpt) {
            smtp_cmd($sock, 'RCPT TO:<' . $rcpt . '>', [250, 251]);
        }
        smtp_cmd($sock, 'DATA', [354]);

        // Normalize line endings and dot-stuff lines starting with ".".
        $data = preg_replace('/\r?\n/', "\r\n", $message);
        $data = preg_replace('/^\./m', '..', $data);
        fwrite($sock, rtrim($data, "\r\n") . "\r\n.\r\n");
        smtp_expect($sock, [250]);

        smtp_cmd($sock, 'QUIT', [221]);
    } finally {
        fclose($sock);
    }
}

function smtp_client_name(): string
{
    $name = gethostname() ?: 'localhost';
    return preg_match('/^[A-Za-z0-9.-]+$/', $name) ? $name : 'localhost';
}

/** Sends one command and checks the reply code. $secret hides it from errors. */
function smtp_cmd($sock, string $command, array $okCodes, bool $secret = false): string
{
    fwrite($sock, $command . "\r\n");
    return smtp_expect($sock, $okCodes, $secret ? '[credenciais]' : $command);
}

function smtp_expect($sock, array $okCodes, string $command = '(conexao)'): string
{
    $reply = '';
    while (($line = fgets($sock, 1024)) !== false) {
        $reply .= $line;
        // Multi-line replies use "250-"; the last line uses "250 ".
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }

    $code = (int) substr($reply, 0, 3);
    if (!in_array($code, $okCodes, true)) {
        $meta = stream_get_meta_data($sock);
        $why = $meta['timed_out'] ? 'timeout' : trim($reply);
        throw new MailException("SMTP: resposta inesperada a $command: $why");
    }
    return $reply;
}
