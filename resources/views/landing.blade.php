<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} | BarberHub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --card: rgba(15, 23, 42, 0.9);
            --text: #e2e8f0;
            --muted: #cbd5e1;
            --accent: #f59e0b;
            --accent2: #f97316;
            --shadow: 0 28px 80px rgba(15, 23, 42, 0.35);
            --radius: 28px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Instrument Sans', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(245, 158, 11, 0.26), transparent 22%),
                linear-gradient(135deg, #020617, #111827 45%, #0f172a 100%);
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }

        .page {
            width: min(1120px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 1.25rem 0 3rem;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .brand-badge {
            width: 2.8rem;
            height: 2.8rem;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111827;
            box-shadow: 0 14px 36px rgba(245, 158, 11, 0.35);
            font-size: 1.2rem;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: flex-end;
        }

        .btn {
            border-radius: 999px;
            padding: 0.85rem 1.2rem;
            font-weight: 800;
            border: 1px solid transparent;
            transition: transform 180ms ease, background 180ms ease, border-color 180ms ease;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111827;
        }

        .btn-secondary {
            background: rgba(255,255,255,0.04);
            border-color: rgba(255,255,255,0.12);
        }

        .hero {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 1.2rem;
            align-items: center;
        }

        .hero-copy, .hero-side {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            backdrop-filter: blur(8px);
        }

        .hero-copy { padding: 2.2rem; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            background: rgba(245, 158, 11, 0.14);
            border: 1px solid rgba(251, 191, 36, 0.28);
            color: #fde68a;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .hero-copy h1 {
            margin: 0 0 1rem;
            font-size: clamp(2.1rem, 2.8vw, 3rem);
            line-height: 1.05;
        }

        .hero-copy h1 span { color: #fde68a; }

        .hero-copy p {
            color: var(--muted);
            line-height: 1.75;
            font-size: 1.05rem;
            margin-bottom: 1.5rem;
        }

        .hero-actions {
            display: flex;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
        }

        .stat {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 1rem;
        }

        .stat strong {
            display: block;
            color: #fff;
            font-size: 1.35rem;
            margin-bottom: 0.2rem;
        }

        .hero-side {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .hero-side h2 { margin: 0; font-size: 1.2rem; }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.85rem;
        }

        .feature-list li {
            display: flex;
            align-items: start;
            gap: 0.75rem;
            color: var(--muted);
            line-height: 1.65;
        }

        .feature-icon {
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 999px;
            display: inline-grid;
            place-items: center;
            background: rgba(245, 158, 11, 0.17);
            color: #fde68a;
            flex-shrink: 0;
            margin-top: 0.15rem;
            font-weight: 800;
        }

        .section {
            margin-top: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .section-header h2 { margin: 0; font-size: 1.5rem; }
        .section-header p { margin: 0.25rem 0 0; color: var(--muted); }

        .service-grid, .benefits {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .panel {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 22px;
            padding: 1.2rem;
            box-shadow: var(--shadow);
        }

        .panel h3 { margin: 0 0 0.35rem; font-size: 1.1rem; }
        .panel p { margin: 0; color: var(--muted); line-height: 1.65; }

        .service-meta { color: var(--muted); margin-bottom: 1rem; }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
            font-weight: 800;
        }

        .price-pill {
            background: rgba(245, 158, 11, 0.16);
            color: #fde68a;
            border-radius: 999px;
            padding: 0.4rem 0.85rem;
        }

        .cta-banner {
            margin-top: 2rem;
            border-radius: 26px;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.18), rgba(249, 115, 22, 0.12));
            border: 1px solid rgba(251, 191, 36, 0.2);
            padding: 1.4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .cta-banner h2 { margin: 0 0 0.35rem; font-size: 1.3rem; }
        .cta-banner p { margin: 0; color: var(--muted); }

        @media (max-width: 960px) {
            .hero, .service-grid, .benefits { grid-template-columns: 1fr; }
        }

        @media (max-width: 720px) {
            .page { width: min(100%, calc(100% - 1.1rem)); }
            .topbar, .section-header, .cta-banner { display: block; }
            .actions { margin-top: 1rem; }
            .hero-copy, .hero-side, .cta-banner { padding: 1.2rem; }
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <div class="brand">
                <div class="brand-badge">✂</div>
                <div>
                    <div>{{ config('app.name', 'Laravel') }}</div>
                    <small style="display:block; color:#cbd5e1; font-weight:600;">Barbearia e serviços com visual moderno</small>
                </div>
            </div>

            <div class="actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Cadastrar</a>
                        @endif
                    @endauth
                @endif
                <a href="{{ route('services.index') }}" class="btn btn-primary">Ver serviços</a>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <div class="eyebrow">✨ Seu salão mais organizado</div>
                    <h1>Gerencie seus <span>serviços</span> com acabamento profissional.</h1>
                    <p>
                        A landing page do BarberHub foi pensada para transmitir confiança, deixar o catálogo visualmente organizado e direcionar seus clientes para a ação certa.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ route('services.index') }}" class="btn btn-primary">Abrir painel</a>
                        <a href="#servicos" class="btn btn-secondary">Conhecer serviços</a>
                    </div>

                    <div class="stats">
                        <div class="stat">
                            <strong>+30%</strong>
                            <span>mais organização no dia a dia</span>
                        </div>
                        <div class="stat">
                            <strong>100%</strong>
                            <span>controle do catálogo</span>
                        </div>
                        <div class="stat">
                            <strong>24/7</strong>
                            <span>acesso online</span>
                        </div>
                    </div>
                </div>

                <aside class="hero-side">
                    <h2>Por que o BarberHub funciona bem?</h2>
                    <ul class="feature-list">
                        <li><span class="feature-icon">✓</span><span>Centraliza serviços, preços e duração em um lugar só.</span></li>
                        <li><span class="feature-icon">⚡</span><span>Atualização rápida para manter o catálogo sempre em dia.</span></li>
                        <li><span class="feature-icon">✦</span><span>Layout limpo e profissional para fortalecer sua marca.</span></li>
                    </ul>
                </aside>
            </section>

            <section class="section" id="servicos">
                <div class="section-header">
                    <div>
                        <h2>Serviços em destaque</h2>
                        <p>Um preview dos principais serviços cadastrados no sistema.</p>
                    </div>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Ver todos</a>
                </div>

                <div class="service-grid">
                    @php
                        $services = \App\Models\Service::latest()->take(3)->get();
                    @endphp

                    @forelse($services as $service)
                        <article class="panel">
                            <h3>{{ $service->name }}</h3>
                            <p class="service-meta">{{ $service->duration }} minutos de duração</p>
                            <div class="price-row">
                                <span>Valor</span>
                                <span class="price-pill">R$ {{ number_format($service->price, 2, ',', '.') }}</span>
                            </div>
                        </article>
                    @empty
                        <article class="panel">
                            <h3>Cadastre seu primeiro serviço</h3>
                            <p class="service-meta">Seu catálogo ainda está vazio. Adicione um serviço para exibi-lo aqui.</p>
                            <div class="price-row">
                                <span>Pronto para começar?</span>
                                <a href="{{ route('services.index') }}" class="price-pill">Cadastrar</a>
                            </div>
                        </article>
                    @endforelse
                </div>
            </section>

            <section class="section">
                <div class="section-header">
                    <div>
                        <h2>Como isso ajuda o seu negócio</h2>
                        <p>Um fluxo simples para deixar o atendimento mais profissional e organizado.</p>
                    </div>
                </div>

                <div class="benefits">
                    <div class="panel">
                        <h3>Cadastro rápido</h3>
                        <p>Adicione novos serviços com clareza e sem perder tempo com configurações dispersas.</p>
                    </div>
                    <div class="panel">
                        <h3>Visual elegante</h3>
                        <p>Uma experiência moderna que transmite confiança logo na primeira interação.</p>
                    </div>
                    <div class="panel">
                        <h3>Escalabilidade</h3>
                        <p>Seu catálogo fica pronto para crescer com o negócio e facilitar a operação diária.</p>
                    </div>
                </div>
            </section>

            <section class="cta-banner">
                <div>
                    <h2>Pronto para deixar o seu serviço ainda mais profissional?</h2>
                    <p>Use o painel para cadastrar serviços e transformar a apresentação do seu negócio.</p>
                </div>
                <a href="{{ route('services.index') }}" class="btn btn-primary">Acessar serviços</a>
            </section>
        </main>
    </div>
</body>
</html>
