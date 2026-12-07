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
