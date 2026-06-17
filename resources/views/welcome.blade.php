<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AgroInventario — Gestión Agrícola Inteligente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green:     #1db954;
            --green-d:   #16a34a;
            --green-dd:  #14532d;
            --green-bg:  #f0fdf4;
            --green-lt:  #dcfce7;
            --amber:     #f59e0b;
            --red:       #ef4444;
            --text:      #0f172a;
            --text-2:    #475569;
            --text-3:    #94a3b8;
            --border:    #e2e8f0;
            --bg:        #f8fafc;
            --white:     #ffffff;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NAV ─────────────────────────────────── */
        nav {
            position: sticky; top: 0; z-index: 100;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 3rem; height: 64px;
        }
        .nav-left { display: flex; align-items: center; gap: 2.5rem; }
        .nav-logo  { display: flex; align-items: center; gap: 0.6rem; }
        .logo-icon {
            width: 34px; height: 34px; border-radius: 9px;
            background: var(--green); display: flex; align-items: center; justify-content: center;
        }
        .logo-name {
            font-family: 'Manrope', sans-serif;
            font-size: 1.1rem; font-weight: 800; color: var(--text); letter-spacing: -0.02em;
        }
        .nav-links { display: flex; gap: 0.25rem; }
        .nav-links a {
            font-size: 0.875rem; font-weight: 500; color: var(--text-2);
            text-decoration: none; padding: 0.4rem 0.85rem; border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-links a:hover { color: var(--text); background: var(--bg); }
        .nav-right { display: flex; align-items: center; gap: 0.75rem; }
        .btn-login {
            font-size: 0.875rem; font-weight: 500; color: var(--text-2);
            text-decoration: none; padding: 0.5rem 1.1rem; border-radius: 8px;
            border: 1px solid var(--border); background: var(--white);
            transition: all 0.2s;
        }
        .btn-login:hover { color: var(--text); border-color: #cbd5e1; }
        .btn-register {
            font-size: 0.875rem; font-weight: 600; color: var(--white);
            text-decoration: none; padding: 0.5rem 1.25rem; border-radius: 8px;
            background: var(--green); border: none; cursor: pointer;
            transition: all 0.2s; box-shadow: 0 2px 8px rgba(29,185,84,0.35);
        }
        .btn-register:hover { background: var(--green-d); box-shadow: 0 4px 14px rgba(29,185,84,0.45); }

        /* ── HERO ────────────────────────────────── */
        .hero {
            max-width: 1200px; margin: 0 auto;
            padding: 5rem 3rem 4rem;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 4rem; align-items: center;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: var(--green-bg);
            border: 1px solid #bbf7d0;
            border-radius: 100px; padding: 0.35rem 0.9rem;
            font-size: 0.78rem; font-weight: 600; color: var(--green-d);
            margin-bottom: 1.25rem; letter-spacing: 0.02em;
        }
        .badge-dot { width: 6px; height: 6px; background: var(--green); border-radius: 50%; }

        .hero-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(2.4rem, 4.5vw, 3.5rem);
            font-weight: 800; line-height: 1.1;
            letter-spacing: -0.03em; color: var(--text);
            margin-bottom: 1.25rem;
        }
        .hero-title .accent { color: var(--green); }

        .hero-desc {
            font-size: 1rem; color: var(--text-2);
            line-height: 1.75; max-width: 480px; margin-bottom: 2.25rem;
        }
        .hero-actions { display: flex; gap: 0.875rem; flex-wrap: wrap; }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.8rem 1.75rem;
            background: var(--green); color: var(--white);
            font-size: 0.95rem; font-weight: 700;
            text-decoration: none; border-radius: 10px; border: none; cursor: pointer;
            transition: all 0.25s; box-shadow: 0 4px 16px rgba(29,185,84,0.4);
        }
        .btn-primary:hover { background: var(--green-d); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(29,185,84,0.5); }
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            background: var(--white); color: var(--text);
            font-size: 0.95rem; font-weight: 600;
            text-decoration: none; border-radius: 10px;
            border: 1.5px solid var(--border); cursor: pointer;
            transition: all 0.25s;
        }
        .btn-secondary:hover { border-color: #94a3b8; background: var(--bg); }

        /* ── STATS ROW ───────────────────────────── */
        .stats-row {
            display: flex; gap: 2.5rem; margin-top: 3rem; flex-wrap: wrap;
        }
        .stat { }
        .stat-val {
            font-family: 'Manrope', sans-serif;
            font-size: 1.9rem; font-weight: 800; color: var(--text);
            letter-spacing: -0.03em; line-height: 1;
        }
        .stat-lbl { font-size: 0.8rem; color: var(--text-3); margin-top: 0.25rem; }

        /* ── DASHBOARD CARD ──────────────────────── */
        .hero-visual { position: relative; }
        .dash-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(15,23,42,0.1), 0 4px 16px rgba(15,23,42,0.06);
            overflow: hidden;
            position: relative;
        }
        /* Window chrome */
        .dash-titlebar {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: #fafafa;
        }
        .dot { width: 11px; height: 11px; border-radius: 50%; }
        .dot-r { background: #ff5f57; }
        .dot-y { background: #febc2e; }
        .dot-g { background: #28c840; }
        .dash-app-name {
            flex: 1; text-align: center;
            font-size: 0.72rem; font-weight: 600; color: var(--text-3);
            letter-spacing: 0.06em; text-transform: uppercase;
        }
        .dash-status {
            display: flex; align-items: center; gap: 0.35rem;
            font-size: 0.7rem; color: var(--green-d); font-weight: 600;
        }
        .status-dot { width: 6px; height: 6px; background: var(--green); border-radius: 50%; }

        .dash-body { padding: 1.25rem; }

        /* KPI row */
        .kpi-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.75rem; margin-bottom: 1.1rem; }
        .kpi {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: 10px; padding: 0.75rem 0.9rem;
        }
        .kpi-label { font-size: 0.67rem; color: var(--text-3); font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.3rem; }
        .kpi-val { font-family: 'Manrope',sans-serif; font-size: 1.1rem; font-weight: 800; color: var(--text); line-height:1; }
        .kpi-sub { font-size: 0.7rem; margin-top: 0.2rem; }
        .up   { color: var(--green-d); }
        .warn { color: var(--amber);   font-weight: 600; }

        /* Storage section */
        .dash-section { margin-bottom: 1.1rem; }
        .dash-section-hd {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 0.65rem;
        }
        .dash-section-title { font-size: 0.78rem; font-weight: 600; color: var(--text); }
        .dash-section-link  { font-size: 0.7rem; color: var(--green-d); font-weight: 600; }

        .bar-row { margin-bottom: 0.6rem; }
        .bar-hd { display: flex; justify-content: space-between; margin-bottom: 0.3rem; }
        .bar-name { font-size: 0.72rem; color: var(--text-2); font-weight: 500; }
        .bar-pct  { font-size: 0.72rem; color: var(--text-3); }
        .bar-track { height: 7px; background: #e2e8f0; border-radius: 4px; overflow: hidden; }
        .bar-fill  { height: 100%; border-radius: 4px; background: var(--green); transition: width 1s ease; }
        .bar-fill.amber { background: var(--amber); }

        /* Movements */
        .move-list { display: flex; flex-direction: column; gap: 0.5rem; }
        .move-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.55rem 0.7rem;
            background: var(--bg); border-radius: 8px;
            font-size: 0.75rem;
        }
        .move-left  { display: flex; align-items: center; gap: 0.5rem; }
        .move-dot   { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
        .move-green { background: var(--green); }
        .move-red   { background: var(--red);   }
        .move-name  { color: var(--text); font-weight: 500; }
        .move-qty   { font-weight: 700; font-size: 0.73rem; }
        .qty-pos    { color: var(--green-d); }
        .qty-neg    { color: var(--red);     }

        /* ── FEATURES ────────────────────────────── */
        .features { background: var(--white); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .section-wrap { max-width: 1200px; margin: 0 auto; padding: 5rem 3rem; }
        .section-tag {
            font-size: 0.75rem; font-weight: 700; color: var(--green-d);
            text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.65rem;
        }
        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(1.75rem, 3.5vw, 2.5rem);
            font-weight: 800; letter-spacing: -0.03em; color: var(--text);
            margin-bottom: 0.75rem; line-height: 1.15;
        }
        .section-desc { font-size: 0.95rem; color: var(--text-2); max-width: 520px; line-height: 1.7; margin-bottom: 3rem; }

        .feat-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
        .feat-card {
            border: 1px solid var(--border); border-radius: 16px;
            padding: 1.75rem; background: var(--white);
            transition: all 0.25s;
        }
        .feat-card:hover { border-color: #bbf7d0; box-shadow: 0 8px 24px rgba(29,185,84,0.08); transform: translateY(-2px); }
        .feat-ico {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem; margin-bottom: 1rem;
            background: var(--green-bg); border: 1px solid #bbf7d0;
        }
        .feat-card h3 { font-size: 0.95rem; font-weight: 700; color: var(--text); margin-bottom: 0.4rem; }
        .feat-card p  { font-size: 0.85rem; color: var(--text-2); line-height: 1.65; }

        /* ── MODULES ─────────────────────────────── */
        .modules { background: var(--bg); }
        .mod-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 1rem; }
        .mod-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 14px; padding: 1.25rem 1rem;
            display: flex; align-items: center; gap: 0.85rem;
            transition: all 0.2s;
        }
        .mod-card:hover { border-color: #bbf7d0; box-shadow: 0 4px 12px rgba(29,185,84,0.1); }
        .mod-ico  { font-size: 1.5rem; flex-shrink: 0; }
        .mod-name { font-size: 0.875rem; font-weight: 600; color: var(--text); }
        .mod-desc { font-size: 0.73rem; color: var(--text-3); margin-top: 0.1rem; }

        /* ── CTA ─────────────────────────────────── */
        .cta-wrap {
            max-width: 1200px; margin: 0 auto; padding: 5rem 3rem;
        }
        .cta-box {
            background: var(--green-dd);
            border-radius: 24px; padding: 4rem 3rem;
            text-align: center; position: relative; overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute; top: -60px; right: -60px;
            width: 250px; height: 250px; border-radius: 50%;
            background: rgba(255,255,255,0.04); pointer-events: none;
        }
        .cta-box h2 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(1.75rem, 3.5vw, 2.5rem); font-weight: 800;
            color: var(--white); letter-spacing: -0.03em; margin-bottom: 0.85rem;
        }
        .cta-box p { font-size: 1rem; color: rgba(255,255,255,0.65); line-height: 1.7; margin-bottom: 2rem; }
        .btn-cta {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.875rem 2rem;
            background: var(--green); color: var(--white);
            font-size: 0.95rem; font-weight: 700;
            text-decoration: none; border-radius: 10px;
            box-shadow: 0 4px 20px rgba(29,185,84,0.5);
            transition: all 0.25s;
        }
        .btn-cta:hover { background: #22c55e; transform: translateY(-1px); }

        /* ── FOOTER ──────────────────────────────── */
        footer {
            background: var(--white); border-top: 1px solid var(--border);
            padding: 1.75rem 3rem;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
        }
        .footer-brand { display: flex; align-items: center; gap: 0.55rem; }
        .footer-logo-icon {
            width: 26px; height: 26px; border-radius: 7px;
            background: var(--green);
            display: flex; align-items: center; justify-content: center;
        }
        .footer-name { font-size: 0.875rem; font-weight: 700; color: var(--text); }
        .footer-copy { font-size: 0.8rem; color: var(--text-3); }
        .footer-links { display: flex; gap: 1.5rem; }
        .footer-links a { font-size: 0.82rem; color: var(--text-2); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--green-d); }

        /* ── RESPONSIVE ──────────────────────────── */
        @media (max-width: 900px) {
            nav { padding: 0 1.5rem; }
            .nav-links { display: none; }
            .hero { grid-template-columns: 1fr; padding: 3rem 1.5rem; gap: 2.5rem; }
            .feat-grid { grid-template-columns: 1fr 1fr; }
            footer { flex-direction: column; align-items: flex-start; }
        }
        @media (max-width: 600px) {
            .feat-grid { grid-template-columns: 1fr; }
            .kpi-row { grid-template-columns: 1fr 1fr; }
            .section-wrap, .cta-wrap { padding: 3rem 1.5rem; }
        }
    </style>
</head>
<body>

<!-- ══ NAV ══════════════════════════════════════════ -->
<nav>
    <div class="nav-left">
        <div class="nav-logo">
            <div class="logo-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22V12"/><path d="M12 12C12 12 8 9 8 5a4 4 0 0 1 8 0c0 4-4 7-4 7z"/>
                    <path d="M12 12C12 12 16 9 16 5"/><path d="M8 5C8 5 5 7 5 11"/>
                </svg>
            </div>
            <span class="logo-name">AgroInventario</span>
        </div>
        <div class="nav-links">
            <a href="#features">Características</a>
            <a href="#modules">Módulos</a>
            <a href="#stats">Métricas</a>
            <a href="#faq">Preguntas Frecuentes</a>
        </div>
    </div>
    <div class="nav-right">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-register">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-login">Iniciar Sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-register">Registrarse</a>
                @endif
            @endauth
        @endif
    </div>
</nav>

<!-- ══ HERO ══════════════════════════════════════════ -->
<section class="hero">
    <!-- Left copy -->
    <div class="hero-left">
        <div class="hero-badge">
            <span class="badge-dot"></span>
            Gestión Agrícola Inteligente v1.0
        </div>
        <h1 class="hero-title">
            Precisión y control<br>para tu <span class="accent">inventario<br>agrícola</span>
        </h1>
        <p class="hero-desc">
            Optimiza la trazabilidad de tus cosechas, controla tus existencias de insumos y fertilizantes, gestiona proveedores y reduce pérdidas con alertas inteligentes de humedad, caducidad y stock mínimo.
        </p>
        <div class="hero-actions">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Ir al Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Comenzar Gratis</a>
                <a href="#features" class="btn-secondary">Ver Simulador</a>
            @endauth
        </div>

        <div class="stats-row" id="stats">
            <div class="stat">
                <div class="stat-val">100%</div>
                <div class="stat-lbl">Trazabilidad Orgánica</div>
            </div>
            <div class="stat">
                <div class="stat-val">&lt;2 hrs</div>
                <div class="stat-lbl">Alertas de Stock</div>
            </div>
            <div class="stat">
                <div class="stat-val">24/7</div>
                <div class="stat-lbl">Soporte en Finca</div>
            </div>
        </div>
    </div>

    <!-- Right dashboard mock -->
    <div class="hero-visual">
        <div class="dash-card">
            <!-- Titlebar -->
            <div class="dash-titlebar">
                <span class="dot dot-r"></span>
                <span class="dot dot-y"></span>
                <span class="dot dot-g"></span>
                <span class="dash-app-name">AgroInventario — Monitoreo de Bodega</span>
                <span class="dash-status"><span class="status-dot"></span>En línea</span>
            </div>

            <div class="dash-body">
                <!-- KPIs -->
                <div class="kpi-row">
                    <div class="kpi">
                        <div class="kpi-label">Cosecha Total</div>
                        <div class="kpi-val">12,450 kg</div>
                        <div class="kpi-sub up">↑ 14% Lote C</div>
                    </div>
                    <div class="kpi">
                        <div class="kpi-label">Insumos Críticos</div>
                        <div class="kpi-val warn">2 Alertas</div>
                        <div class="kpi-sub" style="color:var(--text-3);font-size:0.68rem;">NPK y Urea</div>
                    </div>
                    <div class="kpi">
                        <div class="kpi-label">Valor Activo</div>
                        <div class="kpi-val">$45,820 USD</div>
                        <div class="kpi-sub" style="color:var(--text-3);font-size:0.68rem;">Valuación actual</div>
                    </div>
                </div>

                <!-- Storage bars -->
                <div class="dash-section">
                    <div class="dash-section-hd">
                        <span class="dash-section-title">Capacidad de Almacenamiento por Silo</span>
                        <span class="dash-section-link">Bodega Principal (Silo A–F)</span>
                    </div>
                    <div class="bar-row">
                        <div class="bar-hd">
                            <span class="bar-name">Silo A (Maíz Grano)</span>
                            <span class="bar-pct">82% (4,100 / 5,000 kg)</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill" style="width:82%"></div></div>
                    </div>
                    <div class="bar-row">
                        <div class="bar-hd">
                            <span class="bar-name">Silo B (Café Pergamino)</span>
                            <span class="bar-pct">45% (2,250 / 5,000 kg)</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill amber" style="width:45%"></div></div>
                    </div>
                </div>

                <!-- Movements -->
                <div class="dash-section" style="margin-bottom:0">
                    <div class="dash-section-hd">
                        <span class="dash-section-title">Últimos Movimientos de Inventario</span>
                    </div>
                    <div class="move-list">
                        <div class="move-item">
                            <div class="move-left">
                                <span class="move-dot move-green"></span>
                                <span class="move-name">Entrada: Café Orgánico (Lote 04)</span>
                            </div>
                            <span class="move-qty qty-pos">+ 1,200 kg</span>
                        </div>
                        <div class="move-item">
                            <div class="move-left">
                                <span class="move-dot move-red"></span>
                                <span class="move-name">Salida: Fertilizante Urea (Uso Lote A)</span>
                            </div>
                            <span class="move-qty qty-neg">- 150 kg</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ FEATURES ══════════════════════════════════════ -->
<section class="features" id="features">
    <div class="section-wrap">
        <div class="section-tag">¿Por qué AgroInventario?</div>
        <div class="section-title">Todo lo que necesita<br>tu operación agrícola</div>
        <p class="section-desc">Diseñado específicamente para el campo. Desde semillas y fertilizantes hasta ventas al mayoreo, control total en una sola plataforma.</p>
        <div class="feat-grid">
            <div class="feat-card">
                <div class="feat-ico">🌾</div>
                <h3>Inventario en Tiempo Real</h3>
                <p>Monitorea el stock con alertas automáticas de mínimos. Nunca más te quedes sin insumos críticos en temporada de siembra.</p>
            </div>
            <div class="feat-card">
                <div class="feat-ico">📦</div>
                <h3>Gestión de Compras</h3>
                <p>Registra y sigue cada orden de compra. Evalúa el desempeño de tus proveedores agrícolas con datos reales y comparables.</p>
            </div>
            <div class="feat-card">
                <div class="feat-ico">💰</div>
                <h3>Control de Ventas</h3>
                <p>Emite ventas por lote, calcula márgenes y genera reportes de rentabilidad por período, cultivo o categoría de producto.</p>
            </div>
            <div class="feat-card">
                <div class="feat-ico">🔄</div>
                <h3>Devoluciones y Garantías</h3>
                <p>Maneja devoluciones y garantías de proveedores con trazabilidad completa y ajuste automático de existencias.</p>
            </div>
            <div class="feat-card">
                <div class="feat-ico">🏷️</div>
                <h3>Catálogo por Categorías</h3>
                <p>Organiza semillas, fertilizantes, herbicidas y herramientas en categorías jerárquicas. Búsqueda ágil y filtros avanzados.</p>
            </div>
            <div class="feat-card">
                <div class="feat-ico">📊</div>
                <h3>Movimientos de Inventario</h3>
                <p>Cada entrada y salida queda registrada con razón y responsable. Auditoría completa para cumplimiento agrícola.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══ MODULES ════════════════════════════════════════ -->
<section class="modules" id="modules">
    <div class="section-wrap">
        <div class="section-tag">Módulos del sistema</div>
        <div class="section-title">Todo en un solo sistema</div>
        <p class="section-desc">Nueve módulos integrados que cubren el ciclo completo de tu operación agrícola.</p>
        <div class="mod-grid">
            <div class="mod-card"><span class="mod-ico">🌱</span><div><div class="mod-name">Productos</div><div class="mod-desc">Catálogo agrícola completo</div></div></div>
            <div class="mod-card"><span class="mod-ico">🗂️</span><div><div class="mod-name">Categorías</div><div class="mod-desc">Organización jerárquica</div></div></div>
            <div class="mod-card"><span class="mod-ico">🚚</span><div><div class="mod-name">Proveedores</div><div class="mod-desc">Gestión y evaluación</div></div></div>
            <div class="mod-card"><span class="mod-ico">🛒</span><div><div class="mod-name">Compras</div><div class="mod-desc">Órdenes y detalles</div></div></div>
            <div class="mod-card"><span class="mod-ico">💵</span><div><div class="mod-name">Ventas</div><div class="mod-desc">Facturación rápida</div></div></div>
            <div class="mod-card"><span class="mod-ico">↩️</span><div><div class="mod-name">Devoluciones</div><div class="mod-desc">Clientes y proveedores</div></div></div>
            <div class="mod-card"><span class="mod-ico">🛡️</span><div><div class="mod-name">Garantías</div><div class="mod-desc">Seguimiento de garantías</div></div></div>
            <div class="mod-card"><span class="mod-ico">📈</span><div><div class="mod-name">Movimientos</div><div class="mod-desc">Historial de inventario</div></div></div>
            <div class="mod-card"><span class="mod-ico">👥</span><div><div class="mod-name">Usuarios y Roles</div><div class="mod-desc">Control de acceso</div></div></div>
        </div>
    </div>
</section>

<!-- ══ CTA ═══════════════════════════════════════════ -->
<div class="cta-wrap" id="faq">
    <div class="cta-box">
        <h2>¿Listo para controlar tu inventario agrícola?</h2>
        <p>Únete hoy y optimiza tu operación desde el primer día.<br>Acceso completo a todos los módulos sin costo inicial.</p>
        @auth
            <a href="{{ url('/dashboard') }}" class="btn-cta">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Abrir Dashboard
            </a>
        @else
            <a href="{{ route('register') }}" class="btn-cta">
                Comenzar Gratis
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        @endauth
    </div>
</div>

<!-- ══ FOOTER ═════════════════════════════════════════ -->
<footer>
    <div class="footer-brand">
        <div class="footer-logo-icon">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round"><path d="M12 22V12"/><path d="M12 12C12 12 8 9 8 5a4 4 0 0 1 8 0c0 4-4 7-4 7z"/></svg>
        </div>
        <span class="footer-name">AgroInventario</span>
    </div>
    <span class="footer-copy">&copy; {{ date('Y') }} Sistema de Inventario Agrícola. Todos los derechos reservados.</span>
    <div class="footer-links">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Registrarse</a>
                @endif
            @endauth
        @endif
    </div>
</footer>

</body>
</html>
