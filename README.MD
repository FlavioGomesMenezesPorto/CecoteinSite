# Cecotein Site (PHP)

Site institucional da Cecotein, reescrito em PHP puro (sem framework, sem
Composer) para rodar em hospedagem compartilhada (Locaweb). Serve as
páginas públicas (home, sustentabilidade, formulário de contato por
e-mail) e uma área de downloads protegida por senha (papéis `user`/
`admin`) que lê e grava na tabela legada `tb_downloads` de um MySQL
hospedado na Locaweb.

Esta é uma reescrita do projeto Django que vivia na raiz deste
repositório; a estrutura e o comportamento (rotas, sessão, CSRF, área de
downloads, e-mail de contato) foram replicados o mais fielmente possível.

## Estrutura

- `public_html/` — **document root**: é essa pasta que deve ser apontada
  pelo domínio no painel da Locaweb. Contém as páginas (`index.php`,
  `sustentabilidade.php`, `sistemas.php`, `downloads.php`), os endpoints de API
  (`api/*.php`), os assets estáticos (`assets/`) e o `.htaccess` com as
  rotas amigáveis (equivalentes às antigas URLs do Django).
- `app/` — código PHP que **não pode ficar acessível pela web**: config,
  sessão, CSRF, conexão PDO com o MySQL, autenticação da área de
  downloads, storage de arquivos e o envio de e-mail. Deve ficar **fora**
  de `public_html/` (nível acima). Um `.htaccess` com `Require all
  denied` está incluído como defesa extra, mas não substitui deixar a
  pasta fora do document root.
- `arquivos/` — armazenamento dos arquivos enviados pela área de
  downloads. Também deve ficar fora de `public_html/`; nunca é exposta
  por URL pública, só através de `public_html/api/file_download.php`,
  que exige sessão autenticada.
- `schema.sql` — schema de referência da tabela `tb_downloads`, só para
  configurar um MySQL local (em produção a tabela já existe).

Layout esperado no servidor (ex.: home da conta na Locaweb):

```
~/                      (fora da web)
  app/
  arquivos/
  .env
~/public_html/           (document root do domínio)
  index.php
  ...
```

## Requisitos

- PHP 8.0+ com as extensões `pdo_mysql`, `openssl` e `mbstring`
  (padrão em hospedagem Locaweb).
- Apache com `mod_rewrite` habilitado (padrão em hospedagem
  compartilhada; o `.htaccess` já cuida disso).
- MySQL com a tabela `tb_downloads` (ver `schema.sql` para
  desenvolvimento local).

Não há dependências via Composer — todo o código é PHP puro. O
formulário de contato (`app/mailer.php`) envia e-mail por **SMTP
autenticado com TLS** (cliente SMTP próprio, sem PHPMailer), usando a
caixa `EMAIL_REMETENTE` da Locaweb:

- `SMTP_SERVER=email-ssl.com.br`, `SMTP_SECURE=ssl`, `SMTP_PORT=465`
  (ou `SMTP_SECURE=tls` + `SMTP_PORT=587`).
- `EMAIL_SENHA` = senha da caixa `EMAIL_REMETENTE`.
- Com `MAIL_TRANSPORT=mail` (ou sem `SMTP_SERVER`) volta a usar o
  `mail()` nativo do servidor.

**Windows:** o PHP não traz certificados raiz, então o TLS falha sem um
bundle. Gere um a partir da store do Windows e aponte `SMTP_CAFILE` para
ele (`var/` fica fora do git):

```powershell
$c = Get-ChildItem Cert:\LocalMachine\Root, Cert:\LocalMachine\AuthRoot | Sort-Object Thumbprint -Unique
$c | ForEach-Object { "-----BEGIN CERTIFICATE-----`n" + [Convert]::ToBase64String($_.RawData, 'InsertLineBreaks') + "`n-----END CERTIFICATE-----" } | Set-Content -Encoding ascii var\cacert.pem
```

## Setup local

1. Copie `.env.example` para `.env` (um nível acima de `public_html/`) e
   preencha os valores (credenciais do MySQL local, senhas da área de
   downloads, e-mail de contato etc.). Com `DB_TARGET=local`, o projeto
   usa `MYSQL_*_LOCAL`; com `prod`, usa `MYSQL_*_PROD`.

2. Crie a tabela local (se ainda não existir):

   ```bash
   mysql -u root -p nome_do_banco < schema.sql
   ```

3. Suba o servidor embutido do PHP com o roteador de desenvolvimento
   `dev-router.php`, que replica as rotas do `.htaccess` (o servidor
   embutido não lê `.htaccess`):

   ```bash
   php -S 0.0.0.0:8000 -t public_html dev-router.php
   ```

   `0.0.0.0` deixa o site acessível para outras máquinas da rede em
   `http://<ip-da-maquina>:8000`; use `127.0.0.1` para só você ver.

## Deploy (Locaweb)

1. Envie `app/` e `arquivos/` para fora de `public_html/` (ex.: na raiz
   da conta) e o conteúdo de `public_html/` para o document root do
   domínio.
2. Crie o `.env` no mesmo nível de `app/` (fora do document root) com
   `APP_DEBUG=false`, `DB_TARGET=prod` e as credenciais reais.
3. Garanta que a extensão `pdo_mysql` esteja habilitada no painel PHP da
   Locaweb.
4. Confirme que `mod_rewrite` está ativo (é o padrão); sem ele, as URLs
   amigáveis do `.htaccess` não funcionam.
5. Selecione **PHP 8.0 ou superior** no painel da Locaweb (o código usa
   `str_starts_with`, argumentos nomeados etc. e quebra em PHP 7).
6. Confira o host do MySQL em `MYSQL_HOST_PROD`: use exatamente o
   endereço que o painel da Locaweb mostra para o banco (em hospedagem
   compartilhada normalmente **não** é `localhost`).
7. Os arquivos que a área de downloads serve precisam estar em
   `arquivos/`, com os mesmos nomes da coluna `arq_down` (hoje são os
   arquivos já cadastrados, como os executáveis do SIG-2000). Copie-os
   para lá, ou ajuste `ARQUIVOS_DIR` em
   `app/config.php` para a pasta onde eles já estão no servidor.
8. Depois de publicar, teste: home, formulário de contato (chega o
   e-mail?), login na área de downloads e download de um arquivo.

## Diferenças em relação à versão Django

- Sessão: usa sessão nativa do PHP (arquivo no servidor) em vez do
  `django.contrib.sessions`; sem tabela de sessão no banco.
- CSRF: implementação própria (`app/csrf.php`) — token de sessão +
  cookie legível por JS (`csrftoken`) para os fetches da área de
  downloads, e campo oculto para o formulário de contato. Mesmo padrão
  de nomes de cookie/header (`csrftoken` / `X-CSRFToken`) que o
  JavaScript original já usava, então o front-end não precisou mudar.
- Banco: acesso via PDO puro (sem ORM). Diferente do Django, o PDO não
  recusa versões antigas do MySQL, então não foi necessário nenhum
  "shim" equivalente ao `config/mysql_legacy` do projeto Django.
- E-mail: SMTP autenticado como no Django (mesmas variáveis
  `SMTP_SERVER`/`SMTP_PORT`/`EMAIL_SENHA`), via cliente próprio em
  `app/mailer.php`; `mail()` nativo continua disponível com
  `MAIL_TRANSPORT=mail`.
- Arquivos estáticos: servidos diretamente de `public_html/assets/`,
  sem pipeline de `collectstatic`/fingerprinting (não há build step).
