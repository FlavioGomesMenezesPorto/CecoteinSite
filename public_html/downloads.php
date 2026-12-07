<?php
require_once __DIR__ . '/../app/config.php';
csrf_ensure_cookie(); // JS reads this cookie and echoes it back via X-CSRFToken
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Downloads | Cecotein</title>
    <link rel="icon" href="/assets/cecotein_logo01.png">
    <style>
        :root{--amarelo:#FFD60A;--preto:#1a1a1a;--branco:#fff}
        body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#FAE5B3;color:#222;margin:0}
        header{background:var(--branco);padding:14px 20px;box-shadow:0 2px 8px rgba(0,0,0,.06);position:sticky;top:0;z-index:1000}
        .header-inner{max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;padding:6px 0}
        .brand{display:flex;align-items:center;gap:10px}
        .brand-title{font-weight:800;font-size:20px;color:var(--preto)}
        .file-name{display:flex;align-items:center;gap:8px}
        .file-name img{width:22px;height:22px;object-fit:contain;flex-shrink:0}
        .page{max-width:1200px;margin:28px auto;padding:0 20px}
        .card{background:#ffffff;border-radius:12px;padding:28px;border:1px solid rgba(0,0,0,.06)}
        .login{max-width:680px;width:100%;margin:24px auto;padding:28px 32px}
        .login input{width:100%;padding:14px 12px;margin-top:8px;border-radius:8px;border:1px solid #ddd;font-size:15px}
        .btn{display:inline-block;padding:10px 18px;border-radius:8px;border:none;background:var(--preto);color:var(--branco);cursor:pointer}
        .btn.secondary{background:transparent;color:var(--preto);border:1px solid rgba(0,0,0,.12)}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}
        .file-card{padding:16px;border-radius:12px;background:#fff;border:1px solid rgba(0,0,0,.06);display:flex;flex-direction:column;gap:8px}
        .file-meta{display:flex;justify-content:space-between;color:#666;font-size:13px}
        .hidden{display:none!important}
        .message{padding:12px;border-radius:8px;margin-bottom:12px}
        .success{background:#e8f5e9;color:#176f3d}
        .error{background:#fdecea;color:#8f1d2d}
        form.upload{display:grid;gap:10px}
        @media(max-width:640px){.header-inner{flex-direction:column;align-items:flex-start}.btn{width:100%}}
        .login-wrapper{min-height:calc(100vh - 120px);display:flex;align-items:center;justify-content:center;padding:20px}
        .header-icons{display:flex;align-items:center;gap:16px}
        .icon-btn{background:none;border:none;cursor:pointer;display:block}
        .icon-btn img{width:36px;height:36px;object-fit:contain;display:block}
    </style>
</head>
<body>
<header>
    <div class="header-inner">
        <div class="brand">
            <a href="/"><img src="/assets/cecotein_logo01.png" alt="logo" style="height:50px;vertical-align:middle"></a>
            <span class="brand-title">Cecotein Downloads</span>
        </div>
        <div class="header-icons">
            <a class="icon-btn" href="/downloads/" aria-label="Área de Downloads">
                <img src="/assets/Simbolo_Downloads.png" alt="Ícone de download">
            </a>
            <nav>
                <a class="btn secondary" id="logoutBtn" href="#" style="display:none">Sair</a>
            </nav>
        </div>
    </div>
</header>

<main class="page">
    <div id="loginWrapper" class="login-wrapper">
    <section id="loginView" class="card login">
        <h2>Acesso à Área de Downloads</h2>
        <div id="loginMessage" class="message hidden"></div>
        <input id="passwordInput" type="password" placeholder="Sua senha">
        <div style="margin-top:12px">
            <button class="btn" id="loginBtn">Entrar</button>
        </div>
    </section>
    </div>

    <section id="downloadsView" class="hidden">
        <div class="card">
            <h2>Área de Downloads</h2>
            <p id="accessNote"></p>
            <div id="msgs"></div>
            <div id="adminPanel" class="hidden" style="margin-top:12px">
                <h3>Painel de Upload</h3>
                <form id="uploadForm" class="upload" enctype="multipart/form-data">
                    <input id="nm_down" name="name" type="text" placeholder="Nome visível do arquivo" required>
                    <input id="fileInput" name="file" type="file" required>
                    <div>
                        <button class="btn" type="submit">Enviar</button>
                        <button type="button" class="btn secondary" id="uploadReset">Limpar</button>
                    </div>
                </form>
            </div>
            <hr style="margin:16px 0">
            <div id="filesGrid" class="grid"></div>
        </div>
    </section>
</main>

<script>
function getCookie(name){
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if(parts.length === 2) return parts.pop().split(';').shift();
    return '';
}

function showMessage(el, text, type='success'){
    el.className = 'message ' + (type==='error'?'error':'success');
    el.textContent = text;
    el.classList.remove('hidden');
    setTimeout(()=>el.classList.add('hidden'), 6000);
}

let currentRole = null;

function setLoggedIn(role){
    currentRole = role;
    document.getElementById('loginWrapper').style.display = 'none';
    document.getElementById('downloadsView').classList.remove('hidden');
    document.getElementById('logoutBtn').style.display = 'inline-block';
    document.getElementById('accessNote').innerHTML = role==='admin'? 'Você está logado como <strong>Administrador</strong>.' : 'Você está logado como <strong>Usuário</strong>.';
    if(role==='admin') document.getElementById('adminPanel').classList.remove('hidden');
}

function showLoggedOut(){
    currentRole = null;
    document.getElementById('loginWrapper').style.display = 'flex';
    document.getElementById('downloadsView').classList.add('hidden');
    document.getElementById('logoutBtn').style.display = 'none';
    document.getElementById('adminPanel').classList.add('hidden');
}

async function doAuth(password){
    const fd = new FormData();
    fd.append('password', password);
    const res = await fetch('/api/auth', {method:'POST', body:fd, headers:{'X-CSRFToken': getCookie('csrftoken')}});
    if(res.status===429){
        return { status: 'bloqueado' };
    }
    if(!res.ok){
        throw new Error('Erro ao autenticar');
    }
    return res.json();
}

async function loadFiles(){
    const resp = await fetch('/api/files');
    if(resp.status===401){ showLoggedOut(); return; }
    const data = await resp.json();
    const grid = document.getElementById('filesGrid');
    grid.innerHTML = '';
    if(!data.files || data.files.length===0){ grid.innerHTML = '<div class="file-card">Nenhum arquivo disponível.</div>'; return; }
    // Built with DOM APIs + textContent (never innerHTML / inline onclick)
    // so a file name containing quotes or markup cannot inject script.
    const el = (tag, props = {}, children = []) => {
        const node = Object.assign(document.createElement(tag), props);
        children.forEach(c => node.append(c));
        return node;
    };
    data.files.forEach(f => {
        const name = String(f.name ?? '');
        const filename = String(f.filename ?? '');

        const logo = el('img', { src: '/assets/cecotein_logo01.png', alt: 'Cecotein' });
        const title = el('strong', { textContent: name });
        title.style.fontSize = '15px';

        const top = el('div', {}, [
            el('span', { className: 'file-name' }, [logo, title]),
            el('div', { className: 'file-meta', textContent: String(f.created_at ?? '') }),
        ]);
        top.style.cssText = 'display:flex;justify-content:space-between;align-items:center';

        const actions = el('span');
        const dl = el('button', { className: 'btn', textContent: 'Baixar' });
        dl.addEventListener('click', () => downloadFile(filename));
        actions.append(dl);
        if (currentRole === 'admin') {
            const edit = el('button', { className: 'btn secondary', textContent: 'Editar' });
            edit.addEventListener('click', () => editFile(f.id, name));
            const del = el('button', { className: 'btn secondary', textContent: 'Excluir' });
            del.addEventListener('click', () => deleteFile(f.id));
            actions.append(' ', edit, ' ', del);
        }

        const bottom = el('div', { className: 'file-meta' }, [el('span', { textContent: filename }), actions]);
        bottom.style.marginTop = '6px';

        grid.appendChild(el('div', { className: 'file-card' }, [top, bottom]));
    });
}

async function downloadFile(filename){
    const res = await fetch(`/api/files/download/${encodeURIComponent(filename)}`);
    if(res.status===401){ showLoggedOut(); return; }
    if(!res.ok){ alert('Erro ao baixar arquivo'); return; }
    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    window.URL.revokeObjectURL(url);
}

async function deleteFile(id){
    if(!confirm('Confirma exclusão deste arquivo?')) return;
    const res = await fetch(`/api/files/${Number(id)}`, { method:'DELETE', headers: { 'X-CSRFToken': getCookie('csrftoken') }});
    if(res.status===401){ showLoggedOut(); return; }
    if(!res.ok){ alert('Erro ao excluir'); return; }
    await loadFiles();
}

async function editFile(id, oldName){
    const newName = prompt('Informe o novo nome do arquivo:', oldName);
    if(!newName || newName === oldName) return;
    // PHP's parse_body() reads urlencoded bodies (FormData would be multipart).
    const body = new URLSearchParams({ name: newName });
    const res = await fetch(`/api/files/${Number(id)}`, { method:'PUT', body, headers: { 'X-CSRFToken': getCookie('csrftoken') }});
    if(res.status===401){ showLoggedOut(); return; }
    if(!res.ok){ alert('Erro ao alterar'); return; }
    await loadFiles();
}

// login handlers
async function doLogin(){
    const pass = document.getElementById('passwordInput').value.trim();
    const msg = document.getElementById('loginMessage');
    if(!pass){ showMessage(msg, 'Informe a senha', 'error'); return; }
    try{
        const result = await doAuth(pass);
        if(result.status==='bloqueado'){
            showMessage(msg, 'Muitas tentativas. Aguarde 15 minutos e tente novamente.', 'error');
            return;
        }
        if(result.status==='invalido'){
            showMessage(msg, 'Senha inválida', 'error');
            return;
        }
        setLoggedIn(result.status);
        await loadFiles();
    }catch(e){ showMessage(msg, 'Erro de conexão com a API', 'error'); }
}

document.getElementById('loginBtn').addEventListener('click', doLogin);
document.getElementById('passwordInput').addEventListener('keydown', (e)=>{
    if(e.key === 'Enter'){
        e.preventDefault();
        doLogin();
    }
});

// logout
document.getElementById('logoutBtn').addEventListener('click', async (e)=>{
    e.preventDefault();
    await fetch('/api/logout', { method:'POST', headers: { 'X-CSRFToken': getCookie('csrftoken') }});
    showLoggedOut();
});

// upload
const uploadForm = document.getElementById('uploadForm');
if(uploadForm){
    uploadForm.addEventListener('submit', async (ev)=>{
        ev.preventDefault();
        const name = document.getElementById('nm_down').value.trim();
        const fileInput = document.getElementById('fileInput');
        if(!name || fileInput.files.length===0){ alert('Preencha nome e selecione arquivo'); return; }
        const fd = new FormData();
        fd.append('name', name);
        fd.append('file', fileInput.files[0]);
        const res = await fetch('/api/files', { method:'POST', body: fd, headers: { 'X-CSRFToken': getCookie('csrftoken') }});
        if(res.status===401){ showLoggedOut(); return; }
        if(!res.ok){ alert('Erro ao enviar arquivo'); return; }
        document.getElementById('nm_down').value=''; fileInput.value='';
        await loadFiles();
        showMessage(document.getElementById('msgs'), 'Arquivo enviado com sucesso', 'success');
    });
}

// on load, restore session if it exists (session cookie is httponly, so ask the server)
window.addEventListener('load', async ()=>{
    try{
        const res = await fetch('/api/session');
        const data = await res.json();
        if(data.role){
            setLoggedIn(data.role);
            await loadFiles();
        }
    }catch(e){ /* stays on login view */ }
});
</script>
</body>
</html>
