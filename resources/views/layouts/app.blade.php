<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BarberHub')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --card: rgba(15, 23, 42, 0.92);
            --text: #e2e8f0;
            --muted: #cbd5e1;
            --accent: #f59e0b;
            --accent2: #f97316;
            --border: rgba(255,255,255,0.08);
            --shadow: 0 28px 80px rgba(15, 23, 42, 0.28);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #020617, #111827 45%, #0f172a 100%);
            color: var(--text);
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }

        .shell { width: min(1180px, calc(100% - 2rem)); margin: 0 auto; padding: 1.2rem 0 2.5rem; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.35rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            font-weight: 800;
        }

        .brand-badge {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111827;
            box-shadow: 0 12px 32px rgba(245, 158, 11, 0.35);
        }

        .nav {
            display: flex;
            gap: 0.65rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .nav a {
            padding: 0.75rem 1rem;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 999px;
            font-weight: 700;
        }

        .nav a.active {
            background: rgba(245, 158, 11, 0.18);
            border-color: rgba(251,191,36,0.35);
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 1rem;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: var(--shadow);
            padding: 1.2rem;
        }

        .card h2, .card h3, .card h4 { margin-top: 0; }

        .muted { color: var(--muted); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 999px;
            padding: 0.8rem 1.1rem;
            border: 1px solid transparent;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111827;
        }

        .btn-secondary {
            background: rgba(255,255,255,0.03);
            border-color: var(--border);
        }

        .flash, .error-box {
            border-radius: 18px;
            padding: 0.9rem 1rem;
            margin-bottom: 1rem;
        }

        .flash {
            background: rgba(22, 163, 74, 0.14);
            border: 1px solid rgba(74, 222, 128, 0.34);
        }

        .error-box {
            background: rgba(220, 38, 38, 0.14);
            border: 1px solid rgba(248, 113, 113, 0.35);
        }

        .stack { display: grid; gap: 1rem; }

        .topline {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .page-title h1 { margin: 0; font-size: 1.9rem; }
        .page-title p { margin: 0.35rem 0 0; color: var(--muted); }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
        }

        .field { display: grid; gap: 0.4rem; }
        .field label { font-weight: 700; }
        input, select, textarea {
            width: 100%;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: rgba(15, 23, 42, 0.9);
            color: var(--text);
            padding: 0.85rem 0.95rem;
            font: inherit;
        }

        textarea { min-height: 110px; resize: vertical; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.85rem; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.06); }
        th { color: #fde68a; font-size: 0.92rem; }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.35rem 0.75rem;
            font-size: 0.88rem;
            font-weight: 800;
        }

        .badge-scheduled { background: rgba(59,130,246,0.18); color: #bfdbfe; }
        .badge-confirmed { background: rgba(16,185,129,0.18); color: #bbf7d0; }
        .badge-completed { background: rgba(251,191,36,0.16); color: #fde68a; }
        .badge-cancelled { background: rgba(248,113,113,0.18); color: #fecaca; }
        .badge-no_show { background: rgba(244,114,182,0.18); color: #fbcfe8; }

        .summary-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.85rem; }
        .summary-number { font-size: 1.8rem; font-weight: 800; color: #fff; margin-top: 0.25rem; }

        .list-ul { padding-left: 1rem; color: var(--muted); }
        .inline-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .avatar {
            width: 4rem;
            height: 4rem;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111827;
            font-size: 1.5rem;
            font-weight: 800;
        }

        @media (max-width: 920px) {
            .status-grid, .summary-row, .form-grid { grid-template-columns: 1fr; }
            .topbar, .topline { display: block; }
            .nav { margin-top: 1rem; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <div class="brand">
                <div class="brand-badge">✂</div>
                <div>
                    <div>BarberHub</div>
                    <small class="muted">Agenda, clientes e relatórios</small>
                </div>
            </div>

            <nav class="nav">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">Agenda</a>
                <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">Clientes</a>
                <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Serviços</a>
                <a href="{{ route('business-hours.index') }}" class="{{ request()->routeIs('business-hours.*') ? 'active' : '' }}">Horários</a>
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Relatórios</a>
                <a href="{{ route('barber.show') }}" class="{{ request()->routeIs('barber.*') ? 'active' : '' }}">Barbeiro</a>
            </nav>
        </header>

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error-box">
                <strong>Revise os campos:</strong>
                <ul class="list-ul">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
