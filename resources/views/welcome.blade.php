<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SAS - Student Attendance System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* ===== PROFESSIONAL ROSE GOLD + COOL PALETTE ===== */
            --bg-950: #0f0b0c;
            --bg-900: #16100f;
            --bg-800: #1e1615;
            --bg-700: #271d1c;

            --rose-300: #f0b3ba;
            --rose-400: #e58e97;
            --rose-500: #d4a0a7;
            --rose-600: #b76e79;
            --rose-700: #9a5560;

            --cool-500: #8aa5b8;
            --cool-400: #a3bccd;

            --text-primary:   #f7eef0;
            --text-secondary: #d4c0c2;
            --text-muted:     #a88f91;
            --text-dim:       #7a6062;

            --success: #7da87d;
            --danger: #c47a82;

            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.5rem;
            --space-6: 2rem;
            --space-7: 2.5rem;
            --space-8: 3rem;
            --space-9: 4rem;
            --space-10: 6rem;

            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-pill: 9999px;

            --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
            --shadow-lg: 0 16px 48px rgba(0,0,0,0.45);
            --shadow-glow: 0 0 32px rgba(212,160,167,0.2);

            --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
            --duration-base: 300ms;
            --duration-slow: 500ms;

            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Fraunces', serif;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-sans);
            background: var(--bg-950);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 0%, rgba(212,160,167,0.12), transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 40%, rgba(138,165,184,0.08), transparent 60%),
                radial-gradient(ellipse 50% 40% at 40% 100%, rgba(183,110,121,0.1), transparent 60%);
            z-index: -1;
            pointer-events: none;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-serif);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        p { color: var(--text-secondary); }
        a { color: var(--rose-500); text-decoration: none; transition: color var(--duration-fast) var(--ease-out); }
        a:hover { color: var(--rose-300); }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-15px); }
        }
        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-20px); }
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(212,160,167,0.4); }
            50%      { box-shadow: 0 0 0 8px rgba(212,160,167,0); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity var(--duration-slow) var(--ease-out), transform var(--duration-slow) var(--ease-out);
        }
        .reveal.in-view { opacity: 1; transform: translateY(0); }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: rgba(15, 11, 12, 0.7);
            backdrop-filter: blur(24px) saturate(180%);
            border-bottom: 1px solid rgba(212,160,167,0.1);
            transition: all var(--duration-base) var(--ease-out);
            padding: var(--space-4) 0;
        }
        .navbar-custom.scrolled {
            background: rgba(15, 11, 12, 0.95);
            border-bottom-color: rgba(212,160,167,0.2);
            padding: var(--space-3) 0;
            box-shadow: var(--shadow-md);
        }
        .navbar-brand {
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--text-primary) !important;
            display: flex;
            align-items: center;
            gap: var(--space-2);
        }
        .logo-icon { color: var(--rose-500); font-size: 1.5rem; }
        .logo-accent { color: var(--rose-500); }

        /* ===== BUTTONS ===== */
        .btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: var(--space-3) var(--space-5);
            font-family: var(--font-sans);
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: var(--radius-pill);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all var(--duration-base) var(--ease-out);
            text-decoration: none;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--rose-600) 0%, var(--rose-700) 100%);
            color: var(--bg-950);
            border-color: var(--rose-600);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
        }
        .btn-primary-custom:hover {
            color: var(--bg-950);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(183,110,121,0.5), var(--shadow-glow);
        }
        .btn-outline-custom {
            background: transparent;
            color: var(--text-primary);
            border-color: rgba(212,160,167,0.4);
        }
        .btn-outline-custom:hover {
            background: rgba(212,160,167,0.1);
            border-color: var(--rose-400);
            color: var(--rose-200);
            transform: translateY(-2px);
        }
        .btn-sm-custom { padding: var(--space-2) var(--space-4); font-size: 0.8rem; }
        .btn-lg-custom { padding: var(--space-4) var(--space-7); font-size: 1rem; }

        /* Location Badge */
        .location-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            padding: var(--space-2) var(--space-3);
            background: rgba(212,160,167,0.1);
            border: 1px solid rgba(212,160,167,0.2);
            border-radius: var(--radius-pill);
            font-size: 0.75rem;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all var(--duration-base) var(--ease-out);
        }
        .location-badge:hover { background: rgba(212,160,167,0.18); border-color: var(--rose-400); }
        .location-badge .status-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--danger); }
        .location-badge.active .status-dot { background: var(--rose-400); }

        /* ===== HERO SECTION ===== */
        .hero-section {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: var(--space-10) 0 var(--space-9);
            overflow: hidden;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            padding: var(--space-2) var(--space-4);
            background: rgba(212,160,167,0.1);
            border: 1px solid rgba(212,160,167,0.25);
            border-radius: var(--radius-pill);
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--rose-300);
            margin-bottom: var(--space-5);
        }
        .hero-badge .dot {
            width: 6px; height: 6px;
            background: var(--rose-400);
            border-radius: 50%;
            animation: pulseGlow 2s infinite;
        }
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            margin-bottom: var(--space-5);
            line-height: 1.1;
        }
        .hero-title .accent {
            background: linear-gradient(135deg, var(--rose-400) 0%, var(--cool-400) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle {
            font-size: clamp(1rem, 1.5vw, 1.15rem);
            color: var(--text-muted);
            max-width: 500px;
            margin: 0 0 var(--space-6);
            line-height: 1.7;
        }

        /* ===== THE CARTOON ILLUSTRATION ===== */
        .hero-illustration {
            position: relative;
            width: 100%;
            height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .hero-blob {
            position: absolute;
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, rgba(212,160,167,0.4), rgba(138,165,184,0.2));
            border-radius: 50%;
            filter: blur(40px);
            animation: float 8s ease-in-out infinite;
        }
        .illustration-card {
            position: relative;
            background: rgba(30, 22, 21, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.2);
            border-radius: 30px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: float 5s ease-in-out infinite;
            z-index: 2;
            width: 280px;
            text-align: center;
        }
        .illustration-icon {
            font-size: 5rem;
            color: var(--rose-400);
            line-height: 1;
            margin-bottom: 15px;
            display: inline-block;
            filter: drop-shadow(0 10px 20px rgba(212,160,167,0.3));
            animation: bounceSlow 3s ease-in-out infinite;
        }
        .illustration-title {
            font-family: var(--font-serif);
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        .illustration-sub { font-size: 0.85rem; color: var(--text-muted); }

        .floating-mini-card {
            position: absolute;
            background: rgba(30, 22, 21, 0.9);
            border: 1px solid rgba(212,160,167,0.2);
            border-radius: 16px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            z-index: 3;
        }
        .floating-mini-card i { color: var(--rose-400); font-size: 1.2rem; }
        .floating-mini-card span { font-weight: 600; font-size: 0.9rem; color: var(--text-primary); }
        .mini-card-1 { top: 30px; right: -20px; animation: float 4s ease-in-out infinite 0.5s; }
        .mini-card-2 { bottom: 50px; left: -30px; animation: float 4.5s ease-in-out infinite 1s; }

        /* Weather Widget */
        .weather-widget {
            display: inline-flex;
            align-items: center;
            gap: var(--space-4);
            padding: var(--space-3) var(--space-5);
            background: rgba(30, 22, 21, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.15);
            border-radius: var(--radius-pill);
            margin-top: var(--space-6);
            animation: fadeUp 1s ease 0.5s both;
        }
        .weather-temp { font-family: var(--font-serif); font-size: 1.5rem; font-weight: 700; color: var(--text-primary); line-height: 1; }
        .weather-detail { font-size: 0.8rem; color: var(--text-muted); }
        .weather-icon-big { width: 40px; height: 40px; }

        /* ===== SECTIONS (Organizers, Stats, Why Choose) ===== */
        .section-padding { padding: var(--space-9) 0; }
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--rose-400);
            margin-bottom: var(--space-3);
        }
        .section-label::before { content: ''; width: 24px; height: 1px; background: var(--rose-500); }
        .section-title { font-size: clamp(1.75rem, 4vw, 2.5rem); margin-bottom: var(--space-4); }
        .section-desc { color: var(--text-muted); max-width: 560px; margin: 0 auto; font-size: 1rem; }

        /* Feature Cards (For Event Organizers) */
        .feature-card {
            background: rgba(30, 22, 21, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.1);
            border-radius: var(--radius-xl);
            padding: var(--space-6);
            height: 100%;
            transition: all var(--duration-slow) var(--ease-out);
        }
        .feature-card:hover {
            transform: translateY(-6px);
            border-color: rgba(212,160,167,0.25);
            box-shadow: var(--shadow-lg);
        }
        .feature-icon-wrap {
            display: inline-flex; align-items: center; justify-content: center;
            width: 56px; height: 56px;
            background: rgba(212,160,167,0.1);
            border-radius: var(--radius-lg);
            margin-bottom: var(--space-4);
            font-size: 1.5rem; color: var(--rose-400);
        }
        .feature-card h5 { font-family: var(--font-sans); font-weight: 700; margin-bottom: var(--space-2); }
        .feature-card p { font-size: 0.95rem; color: var(--text-muted); margin: 0 0 var(--space-3); }
        
        .feature-list { list-style: none; padding: 0; margin: 0; }
        .feature-list li {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 8px;
        }
        .feature-list i { color: var(--rose-400); font-size: 1rem; }

        /* Stats Section */
        .stats-section {
            background: rgba(212,160,167,0.05);
            border-top: 1px solid rgba(212,160,167,0.1);
            border-bottom: 1px solid rgba(212,160,167,0.1);
            padding: var(--space-8) 0;
        }
        .stat-item { text-align: center; }
        .stat-number {
            font-family: var(--font-serif);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--rose-400);
            line-height: 1;
            margin-bottom: 8px;
        }
        .stat-label { font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; }

        /* Why Choose Section */
        .why-card {
            display: flex;
            gap: var(--space-4);
            background: rgba(30, 22, 21, 0.4);
            border: 1px solid rgba(212,160,167,0.1);
            border-radius: var(--radius-lg);
            padding: var(--space-5);
            height: 100%;
            transition: all var(--duration-base) var(--ease-out);
        }
        .why-card:hover {
            background: rgba(30, 22, 21, 0.7);
            border-color: rgba(212,160,167,0.25);
        }
        .why-icon {
            width: 48px; height: 48px; flex-shrink: 0;
            border-radius: 50%;
            background: rgba(125,168,125,0.15); /* Soft green */
            color: var(--success);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .why-content h5 { font-family: var(--font-sans); font-size: 1.1rem; margin-bottom: 8px; color: var(--text-primary); }
        .why-content p { font-size: 0.9rem; color: var(--text-muted); margin: 0; }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--bg-950);
            padding: var(--space-9) 0 var(--space-6);
            border-top: 1px solid rgba(212,160,167,0.08);
        }
        .footer h5 {
            font-family: var(--font-sans); font-size: 0.9rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.1em; color: var(--rose-400);
            margin-bottom: var(--space-4);
        }
        .footer a { color: var(--text-muted); }
        .footer a:hover { color: var(--rose-300); }
        .footer ul { list-style: none; padding: 0; }
        .footer li { margin-bottom: var(--space-2); }
        .footer .social-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: var(--radius-md);
            background: rgba(212,160,167,0.08); border: 1px solid rgba(212,160,167,0.15);
            color: var(--text-secondary); margin-right: var(--space-2);
            transition: all var(--duration-base) var(--ease-out);
        }
        .footer .social-icon:hover { background: var(--rose-600); color: var(--bg-950); transform: translateY(-3px); }
        .footer-bottom {
            margin-top: var(--space-7); padding-top: var(--space-5);
            border-top: 1px solid rgba(212,160,167,0.08);
            font-size: 0.8rem; color: var(--text-dim);
            display: flex; justify-content: space-between; flex-wrap: wrap;
        }

        /* ===== COOKIE BANNER ===== */
        .cookie-banner {
            position: fixed; bottom: 20px; left: 20px; right: 20px;
            max-width: 700px; margin: 0 auto;
            background: rgba(22, 16, 15, 0.95); backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.2); border-radius: 16px;
            padding: 20px 25px; z-index: 9999; box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            display: none;
        }
        .cookie-banner.show { display: block; animation: fadeUp 0.5s ease-out; }

        /* ===== MODALS ===== */
        .modal-content-glass {
            background: rgba(22, 16, 15, 0.97); backdrop-filter: blur(24px);
            border: 1px solid rgba(212,160,167,0.15); color: var(--text-primary);
            border-radius: 20px; box-shadow: var(--shadow-lg);
        }
        .modal-header { border-bottom: 1px solid rgba(212,160,167,0.1); padding: var(--space-5); }
        .modal-title { font-family: var(--font-serif); font-size: 1.5rem; }
        .modal-body { padding: var(--space-5); }
        .modal-content-glass .form-control {
            background: rgba(212,160,167,0.06); border: 1px solid rgba(212,160,167,0.18);
            color: var(--text-primary); border-radius: 10px; padding: 12px 16px;
        }
        .modal-content-glass .form-control:focus {
            background: rgba(212,160,167,0.1); border-color: var(--rose-500);
            box-shadow: 0 0 0 3px rgba(212,160,167,0.15); color: #fff;
        }
        .modal-content-glass .form-control::placeholder { color: var(--text-dim); }
        .modal-content-glass .form-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; margin-bottom: 8px; }
        .modal-btn {
            background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
            border: none; color: var(--bg-950); font-weight: 700;
            padding: 12px; border-radius: 10px; width: 100%;
            transition: all var(--duration-base) var(--ease-out);
        }
        .modal-btn:hover { background: linear-gradient(135deg, var(--rose-500), var(--rose-600)); transform: translateY(-1px); }
        .modal-link { color: var(--rose-400); text-decoration: none; font-size: 0.85rem; }
        .modal-link:hover { color: var(--rose-200); }
        .pw-hint { font-size: 0.75rem; margin-top: 4px; display: block; color: var(--text-dim); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .hero-section { text-align: center; padding-top: var(--space-9); }
            .hero-subtitle { margin: 0 auto var(--space-6); }
            .hero-illustration { height: 400px; margin-top: 40px; }
            .illustration-card { width: 260px; padding: 20px; }
            .illustration-icon { font-size: 4rem; }
            .floating-mini-card { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-calendar-check logo-icon"></i>
                <span>SAS<span class="logo-accent">.</span></span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="location-badge d-none d-md-inline-flex me-2" id="locationBadge" onclick="detectLocationManual()">
                    <span class="status-dot" id="locStatusDot"></span>
                    <i class="bi bi-geo-alt-fill"></i>
                    <span class="loc-text" id="locText">Location</span>
                </button>
                <a href="{{ route('contact') }}" class="btn-custom btn-outline-custom btn-sm-custom d-none d-md-inline-flex" style="border-color: transparent;">
                    Contact
                </a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-custom btn-primary-custom btn-sm-custom">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    @else
                        <button class="btn-custom btn-outline-custom btn-sm-custom" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                        <button class="btn-custom btn-primary-custom btn-sm-custom" data-bs-toggle="modal" data-bs-target="#registerModal">Get Started</button>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content reveal">
                    <div class="hero-badge">
                        <span class="dot"></span>
                        <span>Trusted by 500+ educators</span>
                    </div>
                    <h1 class="hero-title">
                        Manage Student <br>
                        Attendance <span class="accent">Elegantly</span>
                    </h1>
                    <p class="hero-subtitle">
                        A professional, web-based platform to track, manage, and report student attendance with precision and ease.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-custom btn-primary-custom btn-lg-custom">
                                <i class="bi bi-speedometer2"></i> Go to Dashboard
                            </a>
                        @else
                            <button class="btn-custom btn-primary-custom btn-lg-custom" data-bs-toggle="modal" data-bs-target="#registerModal">
                                <i class="bi bi-person-plus"></i> Start Free Trial
                            </button>
                            <button class="btn-custom btn-outline-custom btn-lg-custom" data-bs-toggle="modal" data-bs-target="#loginModal">
                                <i class="bi bi-box-arrow-in-right"></i> Sign In
                            </button>
                        @endauth
                    </div>
                    <div class="weather-widget" id="weatherWidget">
                        <img id="weatherIcon" class="weather-icon-big" src="" alt="" style="display:none;">
                        <div class="text-start">
                            <div class="weather-temp" id="weatherTemp">--°C</div>
                            <div class="weather-detail" id="weatherDesc">Detecting location...</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-illustration">
                        <div class="hero-blob"></div>
                        <div class="illustration-card">
                            <div class="illustration-icon"><i class="bi bi-mortarboard-fill"></i></div>
                            <div class="illustration-title">SAS System</div>
                            <div class="illustration-sub">Smart Attendance Tracking</div>
                        </div>
                        <div class="floating-mini-card mini-card-1">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Present: 98%</span>
                        </div>
                        <div class="floating-mini-card mini-card-2">
                            <i class="bi bi-people-fill"></i>
                            <span>500+ Students</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOR EVENT ORGANIZERS (New Section) ===== -->
    <section class="section-padding" style="background: rgba(30,22,21,0.2);">
        <div class="container">
            <div class="row justify-content-center mb-5 reveal">
                <div class="col-lg-8 text-center">
                    <span class="section-label">For Educators</span>
                    <h2 class="section-title">Everything You Need</h2>
                    <p class="section-desc">Powerful tools designed to create, promote, and manage successful attendance tracking.</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-4 reveal" style="transition-delay: 0.1s;">
                    <div class="feature-card">
                        <div class="feature-icon-wrap"><i class="bi bi-plus-circle-fill"></i></div>
                        <h5>Easy Attendance Creation</h5>
                        <p>A frictionless setup process to get you started in seconds.</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check2"></i> Intuitive setup wizard</li>
                            <li><i class="bi bi-check2"></i> Multiple class types</li>
                            <li><i class="bi bi-check2"></i> Customizable student pages</li>
                            <li><i class="bi bi-check2"></i> Unlimited student capacity</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal" style="transition-delay: 0.2s;">
                    <div class="feature-card">
                        <div class="feature-icon-wrap"><i class="bi bi-graph-up-arrow"></i></div>
                        <h5>Smart Reporting</h5>
                        <p>Gain deep insights into your classroom performance.</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check2"></i> Real-time analytics</li>
                            <li><i class="bi bi-check2"></i> Exportable reports</li>
                            <li><i class="bi bi-check2"></i> Visual attendance charts</li>
                            <li><i class="bi bi-check2"></i> Automated percentage tracking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS SECTION (New Section) ===== -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4 reveal">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">1K+</div>
                        <div class="stat-label">Students Listed</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">5K+</div>
                        <div class="stat-label">Attendances Tracked</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">99%</div>
                        <div class="stat-label">Active Users</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Educators</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WHY CHOOSE US (New Section) ===== -->
    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center mb-5 reveal">
                <div class="col-lg-8 text-center">
                    <span class="section-label">Why Choose Us</span>
                    <h2 class="section-title">Why Choose SAS?</h2>
                    <p class="section-desc">Built with modern technology and a focus on user experience.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 reveal" style="transition-delay: 0.1s;">
                    <div class="why-card">
                        <div class="why-icon"><i class="bi bi-shield-check"></i></div>
                        <div class="why-content">
                            <h5>Secure & Reliable</h5>
                            <p>Laravel-powered authentication ensures your data is safe and always accessible.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 reveal" style="transition-delay: 0.2s;">
                    <div class="why-card">
                        <div class="why-icon"><i class="bi bi-phone"></i></div>
                        <div class="why-content">
                            <h5>Fully Responsive</h5>
                            <p>Access your dashboard from any device — desktop, tablet, or mobile.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 reveal" style="transition-delay: 0.3s;">
                    <div class="why-card">
                        <div class="why-icon"><i class="bi bi-headset"></i></div>
                        <div class="why-content">
                            <h5>Always Here to Help</h5>
                            <p>Dedicated support team ready to help with any questions or issues.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 reveal" style="transition-delay: 0.4s;">
                    <div class="why-card">
                        <div class="why-icon"><i class="bi bi-gift"></i></div>
                        <div class="why-content">
                            <h5>Free to Start</h5>
                            <p>List and manage your classes at no cost. Upgrade only when you need more.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5 col-md-12">
                    <a class="navbar-brand mb-3" href="/" style="text-decoration:none;">
                        <i class="bi bi-calendar-check logo-icon"></i>
                        <span>SAS<span class="logo-accent">.</span></span>
                    </a>
                    <p class="mt-3" style="max-width: 320px; color: var(--text-muted);">
                        A modern, elegant solution for managing student attendance.
                        Built with Laravel, MySQL, and a passion for great design.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Navigate</h5>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
                        <li><a href="{{ route('password.request') }}">Forgot Password</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5>Connect</h5>
                    <p class="mb-3" style="color: var(--text-muted);">Have questions or need support? Reach out.</p>
                    <div class="mb-3">
                        <a href="https://facebook.com" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="https://twitter.com" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                        <a href="{{ route('contact') }}" class="social-icon"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                    <p style="font-size:0.85rem; color: var(--text-muted);">
                        <i class="bi bi-envelope me-1"></i> SAS579@gmail.com
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} SAS — Student Attendance System</span>
                <span>Crafted with care for discerning educators</span>
            </div>
        </div>
    </footer>

    <!-- ===== COOKIE BANNER ===== -->
    <div class="cookie-banner" id="cookieBanner">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <strong style="color:var(--text-primary); font-size:0.95rem;">
                    <i class="bi bi-cookie me-1" style="color:var(--rose-400);"></i> We use cookies
                </strong>
                <p class="mb-0 small mt-1" style="color:var(--text-muted);">
                    To ensure you get the best experience on our platform.
                </p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-custom btn-primary-custom btn-sm-custom" onclick="acceptCookies()">Accept</button>
                <button class="btn-custom btn-outline-custom btn-sm-custom" onclick="declineCookies()">Decline</button>
            </div>
        </div>
    </div>

    <!-- ============ LOGIN MODAL ============ -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-glass">
                <div class="modal-header">
                    <h5 class="modal-title">Welcome Back</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'login')
                        <div class="alert alert-danger py-2 mb-3" style="background: rgba(196,122,130,0.15); border:1px solid rgba(196,122,130,0.3); color: var(--danger); border-radius: var(--radius-md); font-size: 0.85rem;">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}" autocomplete="off">
                        @csrf
                        <input type="hidden" name="_modal" value="login">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter 9-character password" required minlength="9" maxlength="9" autocomplete="new-password" style="padding-right: 42px;" readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0" onclick="togglePw('loginPassword', 'loginEye')" style="color:var(--text-muted);">
                                    <i class="bi bi-eye" id="loginEye"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="loginHint">0 / 9 characters</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="d-flex align-items-center gap-2" style="color: var(--text-muted); font-size: 0.85rem; cursor: pointer;">
                                <input type="checkbox" name="remember" style="accent-color: var(--rose-500);">
                                Remember me
                            </label>
                            <a href="{{ route('password.request') }}" class="modal-link">Forgot password?</a>
                        </div>
                        <button type="submit" class="modal-btn">Sign In</button>
                        <p class="text-center mt-3 mb-0" style="color: var(--text-muted); font-size: 0.85rem;">
                            Don't have an account?
                            <a href="#" class="modal-link fw-semibold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">Register here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ REGISTER MODAL ============ -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-glass">
                <div class="modal-header">
                    <h5 class="modal-title">Create Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'register')
                        <div class="alert alert-danger py-2 mb-3" style="background: rgba(196,122,130,0.15); border:1px solid rgba(196,122,130,0.3); color: var(--danger); border-radius: var(--radius-md); font-size: 0.85rem;">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}" id="registerForm" autocomplete="off">
                        @csrf
                        <input type="hidden" name="_modal" value="register">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" id="regName" class="form-control" placeholder="Your full name" required pattern="[A-Za-z\s]+" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
                            <span class="pw-hint" id="nameHint"></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password (9 characters)</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="regPassword" class="form-control" placeholder="Exactly 9 characters" required minlength="9" maxlength="9" autocomplete="new-password" style="padding-right: 42px;" readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0" onclick="togglePw('regPassword', 'regEye')" style="color:var(--text-muted);">
                                    <i class="bi bi-eye" id="regEye"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="regHint">0 / 9 characters</span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="Re-enter password" required minlength="9" maxlength="9" autocomplete="new-password" style="padding-right: 42px;" readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0" onclick="togglePw('regPasswordConfirm', 'regEye2')" style="color:var(--text-muted);">
                                    <i class="bi bi-eye" id="regEye2"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="matchHint"></span>
                        </div>
                        <button type="submit" class="modal-btn">Create Account</button>
                        <p class="text-center mt-3 mb-0" style="color: var(--text-muted); font-size: 0.85rem;">
                            Already have an account?
                            <a href="#" class="modal-link fw-semibold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Sign in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ===== SCROLL REVEAL =====
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // ===== NAVBAR SCROLL =====
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('scrolled', window.scrollY > 30);
        });

        // ===== COOKIE CONSENT =====
        const COOKIE_KEY = 'cookieConsent';
        document.addEventListener('DOMContentLoaded', () => {
            if (!localStorage.getItem(COOKIE_KEY)) {
                setTimeout(() => document.getElementById('cookieBanner').classList.add('show'), 1500);
            }
        });
        function acceptCookies() {
            localStorage.setItem(COOKIE_KEY, 'accepted');
            document.getElementById('cookieBanner').classList.remove('show');
            detectLocation();
        }
        function declineCookies() {
            localStorage.setItem(COOKIE_KEY, 'declined');
            document.getElementById('cookieBanner').classList.remove('show');
        }

        // ===== LOCATION & WEATHER =====
        function detectLocation() {
            if (!navigator.geolocation) {
                updateWeatherUI('Geolocation not supported');
                return;
            }
            document.getElementById('weatherDesc').textContent = 'Detecting...';
            document.getElementById('locText').textContent = 'Locating...';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude.toFixed(4);
                    const lng = position.coords.longitude.toFixed(4);
                    updateLocationBadge(lat, lng);
                    fetchWeather(lat, lng);
                },
                () => {
                    updateLocationBadge(null, null);
                    updateWeatherUI('Location denied — Yangon');
                    fetchWeather(16.8409, 96.1735);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 600000 }
            );
        }
        
        function detectLocationManual() {
            if (localStorage.getItem(COOKIE_KEY) !== 'accepted') {
                document.getElementById('cookieBanner').classList.add('show');
                return;
            }
            detectLocation();
        }

        function updateLocationBadge(lat, lng) {
            const badge = document.getElementById('locationBadge');
            const text = document.getElementById('locText');
            const dot = document.getElementById('locStatusDot');
            if (lat && lng) {
                badge.classList.add('active');
                text.textContent = `${lat}, ${lng}`;
                dot.style.background = 'var(--rose-400)';
            } else {
                badge.classList.remove('active');
                text.textContent = 'Location';
                dot.style.background = 'var(--danger)';
            }
        }

        function fetchWeather(lat, lng) {
            fetch(`/api/weather?lat=${lat}&lng=${lng}`)
                .then(r => r.json())
                .then(data => {
                    if (data.error || !data.main) {
                        updateWeatherUI('Weather unavailable');
                        return;
                    }
                    document.getElementById('weatherTemp').textContent = Math.round(data.main.temp) + '°C';
                    document.getElementById('weatherDesc').textContent = data.weather[0].description;
                    const icon = document.getElementById('weatherIcon');
                    icon.src = `https://openweathermap.org/img/wn/${data.weather[0].icon}.png`;
                    icon.style.display = 'block';
                })
                .catch(() => updateWeatherUI('Weather unavailable'));
        }

        function updateWeatherUI(msg) {
            document.getElementById('weatherDesc').textContent = msg;
            document.getElementById('weatherTemp').textContent = '--°C';
            document.getElementById('weatherIcon').style.display = 'none';
        }

        // Init Weather on Load if consented
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem(COOKIE_KEY) === 'accepted') {
                setTimeout(detectLocation, 500);
            }
        });

        // ===== PASSWORD TOGGLE & VALIDATION =====
        function togglePw(inputId, iconId) {
            var input = document.getElementById(inputId);
            var icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        var loginPw = document.getElementById('loginPassword');
        if (loginPw) {
            loginPw.addEventListener('input', function () {
                var hint = document.getElementById('loginHint');
                var len = this.value.length;
                hint.textContent = len + ' / 9 characters';
                hint.style.color = len === 9 ? 'var(--rose-400)' : 'var(--text-dim)';
                this.style.borderColor = len === 9 ? 'var(--rose-500)' : '';
            });
        }

        var regPw = document.getElementById('regPassword');
        var regPwConfirm = document.getElementById('regPasswordConfirm');
        if (regPw) {
            regPw.addEventListener('input', function () {
                var hint = document.getElementById('regHint');
                var len = this.value.length;
                hint.textContent = len + ' / 9 characters';
                hint.style.color = len === 9 ? 'var(--rose-400)' : 'var(--text-dim)';
                this.style.borderColor = len === 9 ? 'var(--rose-500)' : '';
                checkMatch();
            });
        }
        if (regPwConfirm) regPwConfirm.addEventListener('input', checkMatch);

        function checkMatch() {
            var hint = document.getElementById('matchHint');
            if (!regPwConfirm.value) { hint.textContent = ''; return; }
            if (regPw.value === regPwConfirm.value) {
                hint.textContent = '✓ Passwords match';
                hint.style.color = 'var(--rose-400)';
                regPwConfirm.style.borderColor = 'var(--rose-500)';
            } else {
                hint.textContent = '✗ Passwords do not match';
                hint.style.color = 'var(--danger)';
                regPwConfirm.style.borderColor = 'var(--danger)';
            }
        }

        var regName = document.getElementById('regName');
        if (regName) {
            regName.addEventListener('input', function () {
                var hint = document.getElementById('nameHint');
                var regex = /^[A-Za-z\s]*$/;
                if (!regex.test(this.value)) {
                    this.value = this.value.replace(/[^A-Za-z\s]/g, '');
                    hint.textContent = 'Letters and spaces only';
                    hint.style.color = 'var(--danger)';
                    this.style.borderColor = 'var(--danger)';
                } else {
                    hint.textContent = this.value ? '✓ Valid name' : '';
                    hint.style.color = 'var(--rose-400)';
                    this.style.borderColor = this.value ? 'var(--rose-500)' : '';
                }
            });
        }

        // ===== AUTO-OPEN MODALS ON ERRORS =====
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                if (localStorage.getItem(COOKIE_KEY) === 'accepted') {
                    @if (old('_modal') === 'register')
                        new bootstrap.Modal(document.getElementById('registerModal')).show();
                    @else
                        new bootstrap.Modal(document.getElementById('loginModal')).show();
                    @endif
                }
            });
        @endif
    </script>
</body>
</html>