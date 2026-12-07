<?php
require_once __DIR__ . '/../../app/config.php';
require_once APP_DIR . '/templates/contact_email.php';

require_method('POST');
csrf_require();

// Anti-spam: the form sends e-mail on every submit, so without a cap a
// script could flood the company inbox (and get the domain blacklisted).
const CONTACT_WINDOW = 60 * 60;
const CONTACT_MAX_PER_IP = 5;
const CONTACT_MAX_GLOBAL = 100;

ratelimit_block_if_exceeded('contact', CONTACT_MAX_PER_IP, CONTACT_WINDOW);
ratelimit_block_if_exceeded('contact_global', CONTACT_MAX_GLOBAL, CONTACT_WINDOW, 'global');

// Honeypot: a field hidden from humans; bots that fill every input get a
// fake success and no e-mail is sent.
if (input_string($_POST, 'website') !== '') {
    json_response(['success' => true, 'message' => 'E-mail enviado com sucesso!']);
}

$nome = input_string($_POST, 'nome');
$email = input_string($_POST, 'email');
$telefone = input_string($_POST, 'telefone');
$mensagem = input_string($_POST, 'mensagem');

if ($nome === '' || $email === '' || $mensagem === '') {
    json_response(['success' => false, 'message' => 'Nome, email e mensagem sao obrigatorios.']);
}

if (mb_strlen($nome) > 100 || mb_strlen($email) > 254 || mb_strlen($telefone) > 30 || mb_strlen($mensagem) > 5000) {
    json_response(['success' => false, 'message' => 'Um dos campos excede o tamanho maximo permitido.']);
}

// The name goes into the Subject header (base64-encoded, but strip control
// characters anyway so it can never break the header).
$nome = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $nome) ?? '';

// $email goes into the Reply-To header: validating it also rules out CR/LF
// header injection.
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    json_response(['success' => false, 'message' => 'Informe um e-mail valido.']);
}

$htmlBody = render_contact_email($nome, $email, $telefone, $mensagem);
$textBody = "Nome: $nome\nEmail: $email\nTelefone: " . ($telefone !== '' ? $telefone : 'Nao informado')
    . "\n\n$mensagem";

ratelimit_hit('contact', CONTACT_WINDOW);
ratelimit_hit('contact_global', CONTACT_WINDOW, 'global');

try {
    send_contact_email(
        to: EMAIL_DESTINATARIO,
        from: EMAIL_REMETENTE,
        subject: "Contato pelo site: $nome",
        textBody: $textBody,
        htmlBody: $htmlBody,
        replyTo: $email,
    );
    json_response(['success' => true, 'message' => 'E-mail enviado com sucesso!']);
} catch (Throwable $exc) {
    error_log('Contato: falha no envio de e-mail: ' . $exc->getMessage());
    json_response(['success' => false, 'message' => 'Nao foi possivel enviar sua mensagem. Tente novamente mais tarde.']);
}
