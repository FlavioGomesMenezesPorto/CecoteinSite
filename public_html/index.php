<?php require_once __DIR__ . '/../app/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cecotein - Seu Shopping de Informática</title>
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
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* HEADER & NAVEGAÇÃO */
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

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: var(--preto);
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 40px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--preto);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: var(--amarelo);
        }

        .header-icons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .icon-btn:hover {
            transform: scale(1.1);
        }

        .icon-btn img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            display: block;
        }

        .cart-badge {
            background-color: var(--amarelo);
            color: var(--preto);
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        /* HERO SECTION */
        .hero {
            background-color: #f3d596;
            padding: 80px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero-content {
            flex: 1;
        }

        .hero h1 {
            font-size: 48px;
            color: var(--preto);
            margin-bottom: 20px;
            font-weight: 900;
        }

        .hero p {
            font-size: 18px;
            color: var(--preto);
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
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

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 300px;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
        }

        /* SOBRE */
        .sobre {
            padding: 80px 20px;
            background-color: var(--branco);
            max-width: 1200px;
            margin: 0 auto;
        }

        .sobre-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }

        .sobre-content h2 {
            font-size: 36px;
            color: var(--preto);
            margin-bottom: 20px;
            font-weight: 900;
        }

        .sobre-content p {
            font-size: 16px;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .stats-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 40px;
        }

        .stat-box {
            background: linear-gradient(135deg, #fff9e6 0%, #ffeccc 100%);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 900;
            color: var(--amarelo);
        }

        .stat-label {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
        }

        .beneficios {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .beneficio-item {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .beneficio-icon {
            font-size: 40px;
            background-color: var(--amarelo);
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .beneficio-content h3 {
            font-size: 18px;
            color: var(--preto);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .beneficio-content p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        /* CONTATO */
        .contato {
            padding: 80px 20px;
            background-color: var(--cinza-escuro);
            color: var(--branco);
        }

        .contato-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        .contato h2 {
            text-align: center;
            grid-column: 1 / -1;
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 900;
        }

        .contato-subtitle {
            text-align: center;
            grid-column: 1 / -1;
            color: #bbb;
            margin-bottom: 50px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--branco);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 214, 10, 0.3);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contato form {
            background: var(--branco);
            padding: 40px;
            border-radius: 10px;
        }

        .contato form .form-group label {
            color: var(--preto);
        }

        .contato form .btn {
            width: 100%;
            margin-top: 10px;
        }

        .info-item a {
            color: inherit;
            text-decoration: none;
        }

        .info-item a:hover {
            text-decoration: underline;
        }

        .info-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .info-icon {
            font-size: 32px;
            background-color: var(--amarelo);
            color: var(--preto);
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .info-content h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: var(--amarelo);
            font-weight: 700;
        }

        .info-content p {
            font-size: 14px;
            color: #ddd;
            margin: 5px 0;
        }

        /* FOOTER */
        footer {
            background-color: var(--preto);
            color: var(--branco);
            padding: 40px 20px 20px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--amarelo);
            font-weight: 700;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section ul a:hover {
            color: var(--amarelo);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .footer-logo img {
            height: 40px;
        }

        .footer-logo-text {
            font-size: 18px;
            font-weight: bold;
        }

        .footer-bottom {
            border-top: 1px solid #444;
            padding-top: 20px;
            text-align: center;
            color: #999;
            font-size: 14px;
        }

        /* RESPONSIVO */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }

            nav ul {
                gap: 12px 20px;
                font-size: 14px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                flex-direction: column;
                padding: 40px 20px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-image {
                margin-top: 40px;
            }

            .sobre-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .contato-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="/" aria-label="Ir para a página inicial">
                    <img src="/assets/cecotein_logo01.png" alt="Cecotein Logo">
                    <span class="logo-text">Cecotein</span>
                </a>
            </div>
            <nav>
                <ul>
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="/sistemas/">Sistemas</a></li>
                    <li><a href="/sustentabilidade/">Sustentabilidade</a></li>
                    <li><a href="#contato">Contato</a></li>
                    <li><a href="https://cecotein.com.br/cprofissionais/principais/">Cprofissionais</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <a class="icon-btn" href="/downloads/" aria-label="Acessar Downloads">
                    <img src="/assets/Simbolo_Downloads.png" alt="Ícone de download">
                </a>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="inicio">
        <div class="hero-content">
            <h1>Cecotein</h1>
            <p><strong>Seu Shopping de Informática</strong></p>
            <p>As melhores soluções em tecnologia para você e sua empresa. De Softwares Especificos a Notebooks, desktops, periféricos e muito mais!</p>
            <div class="hero-buttons">
                <a href="#sobre" class="btn btn-primary">Saiba Mais</a>
                <a href="#contato" class="btn btn-secondary">Fale Conosco</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="/assets/cecotein_logo02.png" alt="Cecotein Logo" style="max-width: 100%; height: auto;">
        </div>
    </section>

    <!-- SOBRE -->
    <section class="sobre" id="sobre">
        <div class="sobre-container">
            <div class="sobre-content">
                <h2>Cecotein</h2>
                <p><strong>Centro de Computação Tecnologia e Informática</strong></p>
                
                <p>A Cecotein iniciou suas operações em <strong>29 de março de 1984</strong>, começando com o desenvolvimento e treinamento de softwares, orientando clientes em diversas áreas como varejo, atacado, hospitais e prestadoras de serviços.</p>
                
                <p>Seis anos depois, nossos clientes começaram a exigir que vendêssemos equipamentos para centralizar em um único fornecedor de informática, atendendo suas necessidades de forma mais completa e eficiente.</p>
                
                <p>Dois anos após isso, expandimos com a abertura de uma loja dedicada a suprimentos de informática. Posteriormente, diante da demanda por assistência técnica de qualidade, desenvolvemos nossa própria engenharia, consolidando-nos como solução completa em informática para nossos clientes.</p>
                
                <div class="stats-container">
                    <div class="stat-box">
                        <div class="stat-number">45+</div>
                        <div class="stat-label">Anos de Experiência</div>
                    </div>
                </div>
            </div>

            <div class="beneficios">
                <div class="beneficio-item">
                    <div class="beneficio-icon">✅</div>
                    <div class="beneficio-content">
                        <h3>Qualidade Garantida</h3>
                        <p>Trabalhamos apenas com as melhores marcas do mercado</p>
                    </div>
                </div>

                <div class="beneficio-item">
                    <div class="beneficio-icon">⏱️</div>
                    <div class="beneficio-content">
                        <h3>Entrega Rápida</h3>
                        <p>Receba seus produtos no conforto da sua casa</p>
                    </div>
                </div>

                <div class="beneficio-item">
                    <div class="beneficio-icon">👍</div>
                    <div class="beneficio-content">
                        <h3>Suporte Técnico</h3>
                        <p>Equipe especializada pronta para te ajudar</p>
                    </div>
                </div>

                <div class="beneficio-item">
                    <div class="beneficio-icon">👥</div>
                    <div class="beneficio-content">
                        <h3>Atendimento Personalizado</h3>
                        <p>Encontre a solução perfeita para suas necessidades</p>
                    </div>
                </div>

                <div class="beneficio-item">
                    <div class="beneficio-icon">🏅</div>
                    <div class="beneficio-content">
                        <h3>Certificadora</h3>
                        <p>Emitimos certificados A1 e A3 com agilidade e segurança.</p>
                    </div>
                </div>

                <div class="beneficio-item">
                    <div class="beneficio-icon">💻</div>
                    <div class="beneficio-content">
                        <h3>Desenvolvimento de Software</h3>
                        <p>Criamos soluções sob medida para otimizar processos e impulsionar seu negócio.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTATO -->
    <section class="contato" id="contato">
        <h2>Fale Conosco</h2>
        <p class="contato-subtitle">Faça nos uma visita ou entre em contato que vamos até você!</p>

        <div class="contato-container">
            <form id="contactForm" action="/contato/enviar/" method="post">
                <?php echo csrf_field(); ?>
                <!-- Honeypot anti-spam: hidden from people, filled by bots -->
                <div style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
                    <label for="website">Não preencha este campo</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" placeholder="Seu nome" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>
                <div class="form-group">
                    <label for="telefone">Telefone (opcional)</label>
                    <input type="tel" id="telefone" name="telefone" placeholder="(34) 9999-9999">
                </div>
                <div class="form-group">
                    <label for="mensagem">Mensagem</label>
                    <textarea id="mensagem" name="mensagem" placeholder="Como podemos ajudar?" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
            </form>

            <div id="contactModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); align-items:center; justify-content:center; z-index:9999; padding:20px;">
                <div style="background:#fff; max-width:420px; width:100%; border-radius:10px; padding:24px; box-shadow:0 12px 30px rgba(0,0,0,0.2); text-align:center;">
                    <h3 id="contactModalTitle" style="margin-top:0; color:#0b5fff;">Mensagem enviada</h3>
                    <p id="contactModalText" style="line-height:1.5; margin-bottom:20px;">Sua mensagem foi enviada com sucesso.</p>
                    <button id="contactModalClose" type="button" class="btn btn-primary">Fechar</button>
                </div>
            </div>

            <div>
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h3>Endereço</h3>
                        <a href="https://www.google.com/maps/search/Av.+Guilherme+Ferreira,+220,+Centro,+Uberaba,+MG,+38010-200" target="_blank" rel="noopener noreferrer">
                            <p>Av. Guilherme Ferreira, 220</p>
                            <p>Centro, Uberaba - MG</p>
                            <p>CEP: 38010-200</p>
                        </a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h3>Telefone</h3>
                        <a href="tel:+553433126449">
                            <p>(34) 3312-6449</p>
                        </a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <a href="mailto:cecotein@cecotein.com.br">
                            <p>cecotein@cecotein.com.br</p>
                        </a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">🕐</div>
                    <div class="info-content">
                        <h3>Horário de Atendimento</h3>
                        <p>Segunda a Sexta: 8:00 às 18:00</p>
                        <p>Sábado: 8:00 às 12:00</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="/assets/cecotein_logo01.png" alt="Cecotein">
                    <span class="footer-logo-text">Cecotein</span>
                </div>
                <p>Seu shopping de informática de confiança. Qualidade, variedade e os melhores preços.</p>
            </div>

            <div class="footer-section">
                <h3>Links Rápidos</h3>
                <ul>
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#sobre">Sobre Nós</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Atendimento</h3>
                <ul>
                    <li>Segunda a Sexta</li>
                    <li>8h às 18h</li>
                    <li>Sábados: 8h às 12h</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Cecotein - Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        // Smooth scroll para links de navegação
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        const form = document.getElementById('contactForm');
        const modal = document.getElementById('contactModal');
        const modalTitle = document.getElementById('contactModalTitle');
        const modalText = document.getElementById('contactModalText');
        const modalClose = document.getElementById('contactModalClose');

        function showContactModal(title, message) {
            modalTitle.textContent = title;
            modalText.textContent = message;
            modal.style.display = 'flex';
        }

        modalClose.addEventListener('click', function () {
            modal.style.display = 'none';
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        if (form) {
            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                const submitButton = this.querySelector('button[type="submit"]');
                const originalText = submitButton.textContent;
                submitButton.disabled = true;
                submitButton.textContent = 'Enviando...';

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this)
                    });

                    const text = await response.text();
                    let result = null;

                    try {
                        result = JSON.parse(text);
                    } catch (parseError) {
                        showContactModal('Falha no envio', 'Erro no servidor. Tente novamente mais tarde.');
                        return;
                    }

                    if (response.ok && result.success) {
                        showContactModal('Mensagem enviada', result.message);
                        this.reset();
                    } else {
                        showContactModal('Falha no envio', result.message || result.detail || 'Erro desconhecido.');
                    }
                } catch (error) {
                    showContactModal('Falha no envio', 'Não foi possível enviar a mensagem. Tente novamente mais tarde.');
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            });
        }
    </script>
</body>
</html>
