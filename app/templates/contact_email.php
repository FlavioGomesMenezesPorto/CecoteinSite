<?php
/**
 * Renders the HTML body of the contact-form notification email.
 * Expects $nome, $email, $telefone, $mensagem (already trimmed strings).
 */

function render_contact_email(string $nome, string $email, string $telefone, string $mensagem): string
{
    $esc = fn(string $value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $telefoneDisplay = $telefone !== '' ? $esc($telefone) : 'Nao informado';
    $mensagemHtml = nl2br($esc($mensagem));

    return <<<HTML
    <html>
      <body>
        <h2>Novo contato do site</h2>
        <p><strong>Nome:</strong> {$esc($nome)}</p>
        <p><strong>Email:</strong> {$esc($email)}</p>
        <p><strong>Telefone:</strong> {$telefoneDisplay}</p>
        <p><strong>Mensagem:</strong></p>
        <p>{$mensagemHtml}</p>
      </body>
    </html>
    HTML;
}

/**
 * Copy sent to the visitor, so they keep proof of what they sent and when.
 * Returns [htmlBody, textBody].
 */
function render_contact_confirmation(string $nome, string $email, string $telefone, string $mensagem, string $enviadoEm): array
{
    $esc = fn(string $value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $telefoneTexto = $telefone !== '' ? $telefone : 'Não informado';
    $mensagemHtml = nl2br($esc($mensagem));

    $html = <<<HTML
    <html>
      <body>
        <h2>Recebemos sua mensagem</h2>
        <p>Olá, {$esc($nome)}!</p>
        <p>Sua mensagem chegou à Cecotein em <strong>{$esc($enviadoEm)}</strong>.
           Em breve entraremos em contato. Guarde este e-mail como comprovante.</p>
        <hr>
        <p><strong>Nome:</strong> {$esc($nome)}</p>
        <p><strong>Email:</strong> {$esc($email)}</p>
        <p><strong>Telefone:</strong> {$esc($telefoneTexto)}</p>
        <p><strong>Mensagem:</strong></p>
        <p>{$mensagemHtml}</p>
        <hr>
        <p style="color:#666;font-size:12px">Esta é uma cópia automática enviada pelo formulário de contato do site da Cecotein.
           Para complementar sua mensagem, basta responder a este e-mail.
           Se você não enviou esta mensagem, pode ignorá-la.</p>
      </body>
    </html>
    HTML;

    $text = "Olá, $nome!\n\n"
        . "Sua mensagem chegou à Cecotein em $enviadoEm. Em breve entraremos em contato.\n"
        . "Guarde este e-mail como comprovante.\n\n"
        . "Nome: $nome\nEmail: $email\nTelefone: $telefoneTexto\n\nMensagem:\n$mensagem\n\n"
        . "--\nCópia automática do formulário de contato do site da Cecotein. "
        . "Para complementar sua mensagem, responda a este e-mail. "
        . "Se você não enviou esta mensagem, pode ignorá-la.\n";

    return [$html, $text];
}
