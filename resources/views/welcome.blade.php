<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SAS - Student Attendance System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark-green: #1b4332;
            --mid-green: #2d6a4f;
            --light-green: #40916c;
            --accent-green: #52b788;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%);
            min-height: 100vh;
            color: #fff;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .navbar-custom.scrolled { background: rgba(27, 67, 50, 0.85); }
        .hero-section { padding: 140px 0 80px; }
        .hero-title { font-size: 3.2rem; font-weight: 700; line-height: 1.2; }
        .hero-subtitle { font-size: 1.2rem; font-weight: 300; opacity: 0.9; }
        
        .btn-custom {
            padding: 12px 30px; border-radius: 50px; font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-light-custom { background: #fff; color: var(--dark-green); }
        .btn-light-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            color: var(--mid-green);
        }
        .btn-outline-custom { border: 2px solid #fff; color: #fff; }
        .btn-outline-custom:hover { background: #fff; color: var(--dark-green); }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px; padding: 35px 25px;
            transition: all 0.3s ease; height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .feature-icon { font-size: 2.8rem; margin-bottom: 15px; }
        
        .about-section { background: rgba(0, 0, 0, 0.2); padding: 80px 0; }
        .about-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px; padding: 40px;
        }
        
        .footer {
            background: #102a1e;
            padding: 60px 0 20px;
            color: rgba(255,255,255,0.85);
        }
        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none; transition: all 0.25s ease;
        }
        .footer a:hover { color: #52b788; }
        .footer .social-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 42px; height: 42px; border-radius: 50%;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            margin-right: 10px; font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .footer .social-icon:hover {
            background: #52b788; color: #102a1e;
            transform: translateY(-3px);
        }
        .footer h5 { color: #fff; font-weight: 600; }
        .footer hr { border-color: rgba(255,255,255,0.1); }
        
        .cookie-banner {
            position: fixed; bottom: 20px; left: 20px; right: 20px;
            max-width: 700px; margin: 0 auto;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 16px; padding: 20px 25px;
            z-index: 9999; box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            display: none;
        }
        .cookie-banner.show { display: block; animation: slideUp 0.4s ease; }
        @keyframes slideUp {
            from { transform: translateY(100px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .logo-icon { font-size: 1.8rem; margin-right: 8px; color: #52b788; }

        .modal-content-glass {
            background: rgba(27, 67, 50, 0.97);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff; border-radius: 20px;
        }
        .modal-content-glass .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff; border-radius: 10px;
        }
        .modal-content-glass .form-control:focus {
            background: rgba(255,255,255,0.18);
            border-color: #52b788;
            box-shadow: 0 0 0 3px rgba(82,183,136,0.25);
            color: #fff;
        }
        .modal-content-glass .form-control::placeholder { color: rgba(255,255,255,0.6); }
        .modal-content-glass .form-label { color: rgba(255,255,255,0.9); }
        .modal-btn {
            background: #52b788; border: none; color: #102a1e;
            font-weight: 600; padding: 12px; border-radius: 10px;
            width: 100%; transition: all 0.3s ease;
        }
        .modal-btn:hover { background: #40916c; color: #fff; }
        .modal-link { color: #95d5b2; text-decoration: none; }
        .modal-link:hover { color: #fff; }
        .pw-hint { font-size: 0.78rem; margin-top: 4px; display: block; }

        /* ===== Weather Widget ===== */
        .weather-widget {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,0.22);
            border-radius: 20px;
            padding: 20px 25px;
            max-width: 520px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }
        .weather-widget:hover {
            transform: translateY(-3px);
            background: rgba(255,255,255,0.18);
        }
        .weather-temp { font-size: 2.5rem; font-weight: 700; line-height: 1; }
        .weather-icon-big { width: 70px; height: 70px; }
        .weather-detail { font-size: 0.85rem; opacity: 0.85; }
        .weather-loc-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .weather-loc-btn:hover {
            background: rgba(255,255,255,0.35);
            color: #102a1e;
        }

        /* ===== Location Badge (Navbar) ===== */
        .location-badge {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        .location-badge:hover {
            background: rgba(255,255,255,0.3);
            color: #102a1e;
            text-decoration: none;
        }
        .location-badge .status-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #ffb4b4;
            display: inline-block;
        }
        .location-badge.active .status-dot { background: #52b788; }

        /* ===== Cookie Lock Overlay ===== */
        .cookie-lock-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .cookie-lock-overlay.show { display: flex; }
        .cookie-lock-box {
            background: rgba(27,67,50,0.98);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            padding: 35px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            color: #fff;
        }

        /* ===== Mobile Responsive (ဖုန်းအတွက်) ===== */
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .hero-subtitle { font-size: 1rem; }
            .hero-section { padding: 110px 0 50px; }
            .btn-custom { padding: 10px 24px; font-size: 0.9rem; }
            .navbar-brand { font-size: 1.1rem; }
            .location-badge { padding: 5px 10px; font-size: 0.7rem; }
            .location-badge .loc-text { display: none; }
            .weather-widget { flex-direction: column; text-align: center; padding: 18px; }
            .weather-temp { font-size: 2rem; }
            .weather-icon-big { width: 55px; height: 55px; }
        }
        @media (max-width: 576px) {
            .hero-title { font-size: 1.7rem; }
            .hero-subtitle { font-size: 0.95rem; }
            .hero-section { padding: 100px 0 40px; }
            .weather-widget { padding: 15px; }
            .weather-temp { font-size: 1.8rem; }
            .weather-icon-big { width: 50px; height: 50px; }
            .cookie-banner { left: 10px; right: 10px; bottom: 10px; padding: 15px; }
            .footer { padding: 40px 0 15px; }
            .footer h5 { font-size: 1rem; }
            .about-card { padding: 25px; }
            .about-section { padding: 50px 0; }
            
            /* ဖုန်းမှာ Navbar ခလုတ်တွေ ကျဉ်းအောင် */
            .navbar { padding-top: 10px !important; padding-bottom: 10px !important; }
            .btn-custom { padding: 8px 16px !important; font-size: 0.8rem !important; }
        }
    </style>
</head>
<body>

    <!-- ===== Header ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3 fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
                <i class="bi bi-calendar-check logo-icon"></i>
                <span class="d-none d-sm-inline">SAS - Student Attendance System</span>
                <span class="d-sm-none">SAS</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- Location Badge -->
                <button type="button" class="location-badge d-none d-md-inline-flex" id="locationBadge" onclick="detectLocationManual()" title="Check location">
                    <span class="status-dot" id="locStatusDot"></span>
                    <i class="bi bi-geo-alt-fill"></i>
                    <span class="loc-text" id="locText">Location</span>
                </button>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-light-custom btn-custom btn-sm">
                            <i class="bi bi-speedometer2"></i>
                            <span class="d-none d-sm-inline">Dashboard</span>
                        </a>
                    @else
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-custom btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">
                                Log in
                            </button>
                            @if (Route::has('register'))
                                <button class="btn btn-light-custom btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#registerModal">
                                    <span class="d-none d-sm-inline">Register</span>
                                    <span class="d-sm-none">Join</span>
                                </button>
                            @endif
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- ===== Hero Section ===== -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title mb-4">
                Manage Student Attendance <br> Efficiently & Easily
            </h1>
            <p class="hero-subtitle mb-5">
                A web-based system to track, manage, and report student attendance
                with a modern and simple interface.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light-custom btn-custom">
                        <i class="bi bi-speedometer2"></i> Go to Dashboard
                    </a>
                @else
                    <button class="btn btn-light-custom btn-custom" data-bs-toggle="modal" data-bs-target="#registerModal">
                        <i class="bi bi-person-plus"></i> Get Started
                    </button>
                    <button class="btn btn-outline-custom btn-custom" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                @endauth
            </div>

            <!-- ===== Weather Widget ===== -->
            <div class="mt-5" id="weatherContainer">
                <div class="weather-widget" id="weatherWidget">
                    <div class="d-flex align-items-center gap-3">
                        <img id="weatherIcon" class="weather-icon-big" src="" alt="" style="display:none;">
                        <div class="text-start text-md-center">
                            <div class="weather-temp" id="weatherTemp">--°C</div>
                            <div class="weather-detail" id="weatherDesc">Detecting location...</div>
                            <div class="weather-detail" id="weatherCity"></div>
                        </div>
                    </div>
                    <button class="weather-loc-btn" onclick="detectLocationManual()">
                        <i class="bi bi-geo-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== Features ===== -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">👥</div>
                        <h5 class="fw-bold">Manage Students</h5>
                        <p class="mb-0 opacity-75">Add, edit, and organize student profiles by class easily.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">✅</div>
                        <h5 class="fw-bold">Track Attendance</h5>
                        <p class="mb-0 opacity-75">Mark students as Present, Absent, or Late with a click.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">📊</div>
                        <h5 class="fw-bold">Reports & Analytics</h5>
                        <p class="mb-0 opacity-75">View attendance reports and percentage for each student.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== About ===== -->
    <section class="about-section">
        <div class="container">
            <div class="about-card">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">About SAS</h2>
                    <p class="opacity-75 mb-0">Student Attendance System</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <p class="opacity-90">
                            <strong>SAS (Student Attendance System)</strong> is a web-based application
                            designed to help educational institutions efficiently manage and track
                            student attendance.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="opacity-90">
                            Built with <strong>Laravel</strong>, <strong>MySQL</strong>, and
                            <strong>Bootstrap 5</strong>, SAS provides secure authentication,
                            RESTful API endpoints, and a modern responsive interface.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== Footer ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4 text-center text-md-start">
                    <h5><i class="bi bi-calendar-check me-2" style="color:#52b788;"></i>SAS</h5>
                    <p class="opacity-75 mt-3">
                        Student Attendance System - A web-based solution for managing
                        student attendance efficiently and securely.
                    </p>
                </div>
                <div class="col-md-4 text-center text-md-start">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><a href="/"><i class="bi bi-chevron-right small me-1"></i> Home</a></li>
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="bi bi-chevron-right small me-1"></i> Login</a></li>
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#registerModal"><i class="bi bi-chevron-right small me-1"></i> Register</a></li>
                        <li class="mb-2"><a href="{{ route('password.request') }}"><i class="bi bi-chevron-right small me-1"></i> Forgot Password</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-center text-md-start">
                    <h5>Connect With Us</h5>
                    <p class="opacity-75 mt-3 mb-3">Have questions or need support? Reach out to us.</p>
                    <div class="mb-3">
                        <a href="https://facebook.com" target="_blank" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="https://twitter.com" target="_blank" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                        <a href="mailto:SAS579@gmail.com" class="social-icon"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                    <p class="opacity-75 mb-0"><i class="bi bi-envelope me-1"></i> SAS579@gmail.com</p>
                </div>
            </div>
            <hr class="mt-4">
            <div class="text-center opacity-75 small">
                &copy; {{ date('Y') }} SAS - Student Attendance System. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- ===== Cookie Banner ===== -->
    <div class="cookie-banner" id="cookieBanner">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <strong><i class="bi bi-cookie me-2"></i>We use cookies</strong>
                <p class="mb-0 small opacity-75">
                    This website uses cookies to ensure you get the best experience.
                </p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-light-custom btn-sm px-3" onclick="acceptCookies()">Accept</button>
                <button class="btn btn-outline-custom btn-sm px-3" onclick="declineCookies()">Decline</button>
            </div>
        </div>
    </div>

    <!-- ===== Cookie Lock Overlay ===== -->
    <div class="cookie-lock-overlay" id="cookieLockOverlay">
        <div class="cookie-lock-box">
            <i class="bi bi-shield-lock" style="font-size:3rem; color:#52b788;"></i>
            <h4 class="mt-3 fw-bold">Cookies Required</h4>
            <p class="opacity-75 small">To login or register, you must accept cookies first.</p>
            <button class="btn btn-light-custom px-4 mt-2" onclick="acceptCookiesAndProceed()">
                Accept & Continue
            </button>
        </div>
    </div>

    <!-- ============ LOGIN MODAL ============ -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-glass">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Login to SAS</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'login')
                        <div class="alert alert-danger py-2" style="background: rgba(255,80,80,0.2); border:1px solid rgba(255,120,120,0.4); color:#ffd9d9;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" autocomplete="off">
                        @csrf
                        <input type="hidden" name="_modal" value="login">

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="example@email.com" required 
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password (9 characters)</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="loginPassword" class="form-control"
                                       placeholder="Enter 9-character password" required minlength="9" maxlength="9"
                                       autocomplete="new-password" style="padding-right: 42px;"
                                       readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0"
                                        onclick="togglePw('loginPassword', 'loginEye')" style="color:rgba(255,255,255,0.7);">
                                    <i class="bi bi-eye" id="loginEye"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="loginHint" style="color:rgba(255,255,255,0.6);">0 / 9 characters</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="{{ route('password.request') }}" class="modal-link small">
                                <i class="bi bi-key"></i> Forgot Password?
                            </a>
                        </div>

                        <button type="submit" class="modal-btn">Login</button>

                        <p class="text-center mt-3 mb-0" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                            Don't have an account?
                            <a href="#" class="modal-link fw-bold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">Register here</a>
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
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Register for SAS</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'register')
                        <div class="alert alert-danger py-2" style="background: rgba(255,80,80,0.2); border:1px solid rgba(255,120,120,0.4); color:#ffd9d9;">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm" autocomplete="off">
                        @csrf
                        <input type="hidden" name="_modal" value="register">

                        <div class="mb-3">
                            <label class="form-label">Full Name (letters only)</label>
                            <input type="text" name="name" id="regName" class="form-control"
                                   placeholder="e.g. Min Pyae Phyo" required pattern="[A-Za-z\s]+"
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly')"
                                   title="Name must contain only letters and spaces">
                            <span class="pw-hint" id="nameHint" style="color:rgba(255,255,255,0.6);"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="example@email.com" required 
                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly')">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password (9 characters)</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="regPassword" class="form-control"
                                       placeholder="Enter exactly 9 characters" required minlength="9" maxlength="9"
                                       autocomplete="new-password" style="padding-right: 42px;"
                                       readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0"
                                        onclick="togglePw('regPassword', 'regEye')" style="color:rgba(255,255,255,0.7);">
                                    <i class="bi bi-eye" id="regEye"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="regHint" style="color:rgba(255,255,255,0.6);">0 / 9 characters</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control"
                                       placeholder="Re-enter your password" required minlength="9" maxlength="9"
                                       autocomplete="new-password" style="padding-right: 42px;"
                                       readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0"
                                        onclick="togglePw('regPasswordConfirm', 'regEye2')" style="color:rgba(255,255,255,0.7);">
                                    <i class="bi bi-eye" id="regEye2"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="matchHint" style="color:rgba(255,255,255,0.6);"></span>
                        </div>

                        <button type="submit" class="modal-btn">Register</button>

                        <p class="text-center mt-3 mb-0" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                            Already registered?
                            <a href="#" class="modal-link fw-bold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Login here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const COOKIE_KEY = 'cookieConsent';

        document.addEventListener('DOMContentLoaded', function () {
            const consent = localStorage.getItem(COOKIE_KEY);
            if (!consent) {
                setTimeout(() => {
                    document.getElementById('cookieBanner').classList.add('show');
                }, 1000);
            }
            @if ($errors->any())
                if (localStorage.getItem(COOKIE_KEY) === 'accepted') {
                    @if (old('_modal') === 'register')
                        new bootstrap.Modal(document.getElementById('registerModal')).show();
                    @else
                        new bootstrap.Modal(document.getElementById('loginModal')).show();
                    @endif
                } else {
                    document.getElementById('cookieLockOverlay').classList.add('show');
                }
            @endif

            if (localStorage.getItem(COOKIE_KEY) === 'accepted') {
                setTimeout(detectLocation, 500);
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

        function acceptCookiesAndProceed() {
            localStorage.setItem(COOKIE_KEY, 'accepted');
            document.getElementById('cookieLockOverlay').classList.remove('show');
            detectLocation();
        }

        document.querySelectorAll('[data-bs-target="#loginModal"], [data-bs-target="#registerModal"]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (localStorage.getItem(COOKIE_KEY) !== 'accepted') {
                    e.preventDefault();
                    e.stopPropagation();
                    document.getElementById('cookieLockOverlay').classList.add('show');
                }
            });
        });

        window.addEventListener('scroll', function () {
            var nav = document.getElementById('mainNav');
            if (window.scrollY > 50) { nav.classList.add('scrolled'); }
            else { nav.classList.remove('scrolled'); }
        });

        function detectLocation() {
            if (!navigator.geolocation) {
                updateWeatherUI('error', 'Geolocation not supported');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude.toFixed(4);
                    const lng = position.coords.longitude.toFixed(4);
                    updateLocationBadge(lat, lng);
                    fetchWeather(lat, lng);
                },
                (error) => {
                    updateLocationBadge(null, null);
                    updateWeatherUI('error', 'Location denied - using default (Yangon)');
                    fetchWeather(16.8409, 96.1735);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 600000 }
            );
        }

        function detectLocationManual() {
            if (localStorage.getItem(COOKIE_KEY) !== 'accepted') {
                document.getElementById('cookieLockOverlay').classList.add('show');
                return;
            }
            document.getElementById('weatherDesc').textContent = 'Detecting location...';
            detectLocation();
        }

        function updateLocationBadge(lat, lng) {
            const badge = document.getElementById('locationBadge');
            const text = document.getElementById('locText');
            const dot = document.getElementById('locStatusDot');
            
            if (lat && lng) {
                badge.classList.add('active');
                text.textContent = `${lat}, ${lng}`;
                dot.style.background = '#52b788';
            } else {
                badge.classList.remove('active');
                text.textContent = 'Location';
                dot.style.background = '#ffb4b4';
            }
        }

        function fetchWeather(lat, lng) {
            document.getElementById('weatherDesc').textContent = 'Loading weather...';
            
            fetch(`/api/weather?lat=${lat}&lng=${lng}`)
                .then(r => r.json())
                .then(data => {
                    if (data.error || !data.main) {
                        updateWeatherUI('error', 'Weather unavailable');
                        return;
                    }
                    
                    document.getElementById('weatherTemp').textContent = Math.round(data.main.temp) + '°C';
                    document.getElementById('weatherDesc').textContent = 
                        data.weather[0].description.charAt(0).toUpperCase() + 
                        data.weather[0].description.slice(1) +
                        ' · Humidity ' + data.main.humidity + '%';
                    document.getElementById('weatherCity').innerHTML = 
                        '<i class="bi bi-geo-alt me-1"></i>' + (data.name || 'Your Area');
                    
                    const icon = document.getElementById('weatherIcon');
                    icon.src = `https://openweathermap.org/img/wn/${data.weather[0].icon}@2x.png`;
                    icon.style.display = 'block';
                })
                .catch(err => {
                    console.error('Weather error:', err);
                    updateWeatherUI('error', 'Weather unavailable');
                });
        }

        function updateWeatherUI(type, message) {
            document.getElementById('weatherDesc').textContent = message;
            document.getElementById('weatherTemp').textContent = '--°C';
            document.getElementById('weatherCity').textContent = '';
            document.getElementById('weatherIcon').style.display = 'none';
        }

        function togglePw(inputId, iconId) {
            var input = document.getElementById(inputId);
            var icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        var loginPw = document.getElementById('loginPassword');
        if (loginPw) {
            loginPw.addEventListener('input', function () {
                var hint = document.getElementById('loginHint');
                var len = this.value.length;
                hint.textContent = len + ' / 9 characters';
                hint.style.color = len === 9 ? '#52b788' : '#ffb4b4';
                this.style.borderColor = len === 9 ? '#52b788' : '#ff6b6b';
            });
        }

        var regPw = document.getElementById('regPassword');
        var regPwConfirm = document.getElementById('regPasswordConfirm');
        if (regPw) {
            regPw.addEventListener('input', function () {
                var hint = document.getElementById('regHint');
                var len = this.value.length;
                hint.textContent = len + ' / 9 characters';
                hint.style.color = len === 9 ? '#52b788' : '#ffb4b4';
                this.style.borderColor = len === 9 ? '#52b788' : '#ff6b6b';
                checkMatch();
            });
        }
        if (regPwConfirm) regPwConfirm.addEventListener('input', checkMatch);
        function checkMatch() {
            var hint = document.getElementById('matchHint');
            if (!regPwConfirm.value) { hint.textContent = ''; return; }
            if (regPw.value === regPwConfirm.value) {
                hint.textContent = '✓ Passwords match';
                hint.style.color = '#52b788';
                regPwConfirm.style.borderColor = '#52b788';
            } else {
                hint.textContent = '✗ Passwords do not match';
                hint.style.color = '#ffb4b4';
                regPwConfirm.style.borderColor = '#ff6b6b';
            }
        }

        var regName = document.getElementById('regName');
        if (regName) {
            regName.addEventListener('input', function () {
                var hint = document.getElementById('nameHint');
                var regex = /^[A-Za-z\s]*$/;
                if (!regex.test(this.value)) {
                    this.value = this.value.replace(/[^A-Za-z\s]/g, '');
                    hint.textContent = 'Numbers/symbols are not allowed';
                    hint.style.color = '#ffb4b4';
                    this.style.borderColor = '#ff6b6b';
                } else {
                    hint.textContent = this.value ? '✓ Valid name' : '';
                    hint.style.color = '#52b788';
                    this.style.borderColor = this.value ? '#52b788' : 'rgba(255,255,255,0.3)';
                }
            });
        }
    </script>
</body>
</html>