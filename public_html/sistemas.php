<?php require_once __DIR__ . '/../app/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cecotein - Sistemas</title>
    <link rel="icon" href="/assets/cecotein_logo01.png" type="image/png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --amarelo: #FFD60A;
            --preto: #1a1a1a;
            --cinza-escuro: #2d3748;
            --cinza-claro: #f7f7f7;
            --branco: #ffffff;
            --azul-escuro: #0b1f3a;
            --azul-claro: #dfeaff;
            --verde: #1f8f5f;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fb;
        }

        a {
            text-decoration: none;
        }

        header {
            background-color: var(--branco);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .logo a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--preto);
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .logo-text {
            font-size: 24px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
            align-items: center;
        }

        nav a {
            color: var(--preto);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: var(--amarelo);
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-btn img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            display: block;
        }

        .hero {
            background: linear-gradient(135deg, #f4d77d 0%, #f3efe1 100%);
            padding: 80px 20px;
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(2.4rem, 4vw, 4rem);
            color: var(--preto);
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--cinza-escuro);
            margin-bottom: 28px;
            max-width: 620px;
        }

        .hero-buttons {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 26px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--preto);
            color: var(--branco);
        }

        .btn-primary:hover {
            background-color: var(--cinza-escuro);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--branco);
            color: var(--preto);
        }

        .btn-secondary:hover {
            background-color: var(--cinza-claro);
            transform: translateY(-2px);
        }

        .hero-visual {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        }

        .hero-box {
            display: grid;
            gap: 18px;
        }

        .mini-card {
            background: var(--branco);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 12px 25px rgba(15, 23, 42, 0.06);
        }

        .mini-card strong {
            display: block;
            color: var(--azul-escuro);
            margin-bottom: 4px;
            font-size: 1.05rem;
        }

        .mini-card span {
            color: var(--cinza-escuro);
            font-size: 0.95rem;
        }

        .section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-size: clamp(2rem, 3vw, 3rem);
            color: var(--preto);
            margin-bottom: 12px;
        }

        .section-header p {
            max-width: 700px;
            margin: 0 auto;
            color: var(--cinza-escuro);
            font-size: 1.05rem;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .card {
            background: var(--branco);
            border-radius: 18px;
            padding: 28px 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(15, 23, 42, 0.05);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: var(--azul-claro);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 16px;
        }

        .card h3 {
            font-size: 1.3rem;
            color: var(--preto);
            margin-bottom: 10px;
        }

        .card p {
            color: var(--cinza-escuro);
            font-size: 0.98rem;
        }

        .features {
            background: #eef3fa;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: center;
        }

        .feature-panel {
            background: var(--branco);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
        }

        .feature-panel h3 {
            color: var(--preto);
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .feature-list {
            list-style: none;
            display: grid;
            gap: 16px;
        }

        .feature-list li {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            color: var(--cinza-escuro);
        }

        .feature-check {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(31, 143, 95, 0.12);
            color: var(--verde);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .cta {
            text-align: center;
            background: linear-gradient(135deg, #0d213f 0%, #1c3f6b 100%);
            color: var(--branco);
            padding: 70px 20px;
        }

        .cta h2 {
            font-size: clamp(2rem, 3vw, 3rem);
            margin-bottom: 18px;
        }

        .cta p {
            max-width: 700px;
            margin: 0 auto 28px;
            color: rgba(255,255,255,0.85);
        }

        .cta .btn-primary {
            background: var(--amarelo);
            color: var(--preto);
        }

        .cta .btn-primary:hover {
            background: #f2d142;
        }

        footer {
            background: #111827;
            color: #e5e7eb;
            padding: 48px 20px 28px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 30px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .footer-logo img {
            width: 48px;
            height: 48px;
        }

        .footer-section p,
        .footer-section li,
        .footer-section a {
            color: #d1d5db;
            font-size: 0.96rem;
        }

        .footer-section h3 {
            margin-bottom: 14px;
            color: var(--branco);
        }

        .footer-section ul {
            list-style: none;
            display: grid;
            gap: 8px;
        }

        @media (max-width: 900px) {
            .hero-inner,
            .feature-grid,
            .cards,
            .footer-container {
                grid-template-columns: 1fr;
            }

            nav ul {
                gap: 14px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .header-container {
                flex-direction: column;
                gap: 14px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="/" aria-label="Ir para a página inicial">
                    <img src="/assets/cecotein_logo01.png" alt="Cecotein Logo">
                    <span class="logo-text">CECOTEIN</span>
                </a>
            </div>
            <nav>
                <ul>
                    <li><a href="/">Início</a></li>
                    <li><a href="/#sobre">Sobre</a></li>
                    <li><a href="/sistemas/">Sistemas</a></li>
                    <li><a href="/sustentabilidade/">Sustentabilidade</a></li>
                    <li><a href="/#contato">Contato</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <a class="icon-btn" href="/downloads/" aria-label="Acessar Downloads">
                    <img src="/assets/Simbolo_Downloads.png" alt="Ícone de downloads">
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-inner">
                <div>
                    <h1>Sistemas que impulsionam seu negócio.</h1>
                    <p>
                        A CECOTEIN oferece soluções integradas para gestão comercial, financeira, de estoque e operacional, com foco em eficiência, controle e segurança para empresas que desejam crescer com inteligência.
                    </p>
                    <div class="hero-buttons">
                        <a href="#solucoes" class="btn btn-primary">Conheça os sistemas</a>
                        <a href="/#contato" class="btn btn-secondary">Fale com a equipe</a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-box">
                        <div class="mini-card">
                            <strong>Gestão comercial</strong>
                            <span>Controle completo de clientes, vendas, atendimentos e faturamento.</span>
                        </div>
                        <div class="mini-card">
                            <strong>Automação inteligente</strong>
                            <span>Fluxos mais rápidos, menos retrabalho e decisões mais assertivas.</span>
                        </div>
                        <div class="mini-card">
                            <strong>Segurança e confiabilidade</strong>
                            <span>Proteção para dados, acessos e operações críticas do negócio.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="solucoes">
            <div class="section-header">
                <h2>O que o sistema oferece</h2>
                <p>
                    Ferramentas completas para controlar compras, estoque, faturamento, agenda, telemarketing e o crescimento do seu negócio com mais organização.
                </p>
            </div>

            <div class="cards">
                <article class="card">
                    <div class="card-icon">🔒</div>
                    <h3>Tabelas e Segurança</h3>
                    <p>Impressão de crachás em alta definição com fotos e símbolos da empresa a baixo custo, além de proteção contra perda de dados e acesso inviolável.</p>
                </article>

                <article class="card">
                    <div class="card-icon">👤</div>
                    <h3>Cadastro</h3>
                    <p>Cadastro completo de clientes e fornecedores, com foto, assinatura, mala direta, filtros por classe, etiquetas e consultas rápidas.</p>
                </article>

                <article class="card">
                    <div class="card-icon">📦</div>
                    <h3>Compras</h3>
                    <p>Controle de prazos, média de saídas, cotação de fornecedores, geração de planilhas, ordem de compra e acompanhamento de entregas.</p>
                </article>

                <article class="card">
                    <div class="card-icon">🧾</div>
                    <h3>Faturamento</h3>
                    <p>Emissão de NFe, cupom fiscal, TEF, orçamento, cheques, controle interno e integração com o ambiente fiscal e web.</p>
                </article>

                <article class="card">
                    <div class="card-icon">📊</div>
                    <h3>Estoque</h3>
                    <p>Gestão por setores, código de barras, controle de validade, inventário, transferências, etiquetas e acompanhamento de giro e margem.</p>
                </article>

                <article class="card">
                    <div class="card-icon">💰</div>
                    <h3>Financeiro</h3>
                    <p>Fluxo de caixa, previsões, contratos, boletos, cobranças, contas correntes, cheques e gráficos gerenciais inteligentes.</p>
                </article>
            </div>
        </section>

        <section class="section features">
            <div class="section-header">
                <h2>Recursos estratégicos</h2>
            </div>

            <div class="feature-grid">
                <div class="feature-panel">
                    <h3>Operação e controle</h3>
                    <ul class="feature-list">
                        <li><span class="feature-check">✓</span><span>Gestão de agenda, compromissos e blocos de anotações inteligentes.</span></li>
                        <li><span class="feature-check">✓</span><span>Controle de visitas, brindes entregues e registro de ocorrências.</span></li>
                        <li><span class="feature-check">✓</span><span>Integração com loja virtual e atualização instantânea de preços e pedidos.</span></li>
                        <li><span class="feature-check">✓</span><span>Terminal de almoxarifado com baixa por código de barras e localização de produtos.</span></li>
                    </ul>
                </div>

                <div class="feature-panel">
                    <h3>Venda e relacionamento</h3>
                    <ul class="feature-list">
                        <li><span class="feature-check">✓</span><span>Campanhas promocionais e telemarketing com scripts, estatísticas e controle de ligações.</span></li>
                        <li><span class="feature-check">✓</span><span>Envio de mala direta por e-mail com anexos e imagens completas.</span></li>
                        <li><span class="feature-check">✓</span><span>Comissões progressivas e controle de vendas antecipadas por cliente ou obra.</span></li>
                        <li><span class="feature-check">✓</span><span>Ferramentas para aumentar a produtividade, reduzir retrabalho e fortalecer o relacionamento com o cliente.</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <h2>Detalhes do sistema</h2>
                <p>Principais módulos e vantagens da solução CECOTEIN.</p>
            </div>

            <div class="cards">
                <article class="card">
                    <div class="card-icon">🧠</div>
                    <h3>Inteligência para compras</h3>
                    <p>O sistema analisa tempo de chegada da mercadoria, média de saídas, pedidos anteriores, embalagem mínima e compara fornecedores para indicar a melhor cotação.</p>
                </article>

                <article class="card">
                    <div class="card-icon">📲</div>
                    <h3>Loja virtual integrada</h3>
                    <p>Alterações de preço ou estoque refletem rapidamente no ambiente online, com pedidos enviados para a empresa sem intervenção manual.</p>
                </article>

                <article class="card">
                    <div class="card-icon">📈</div>
                    <h3>Relatórios e estatísticas</h3>
                    <p>Gráficos de compras, vendas, lucro, giro, margem de contribuição e indicadores para acompanhamento do desempenho do negócio.</p>
                </article>
            </div>
        </section>

        <section class="cta">
            <h2>Pronto para evoluir com tecnologia?</h2>
            <p>
                A CECOTEIN desenvolve soluções que ajudam sua empresa a operar com mais controle, rapidez e segurança em cada etapa do processo.
            </p>
            <a href="/#contato" class="btn btn-primary">Solicitar atendimento</a>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="/assets/cecotein_logo01.png" alt="Cecotein">
                    <span>CECOTEIN</span>
                </div>
                <p>Seu parceiro em tecnologia, gestão e soluções para negócios que querem crescer com inteligência.</p>
            </div>

            <div class="footer-section">
                <h3>Links rápidos</h3>
                <ul>
                    <li><a href="/">Início</a></li>
                    <li><a href="/#sobre">Sobre</a></li>
                    <li><a href="/sistemas/">Sistemas</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contato</h3>
                <ul>
                    <li><a href="/#contato">Fale conosco</a></li>
                    <li><a href="/downloads/">Downloads</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
