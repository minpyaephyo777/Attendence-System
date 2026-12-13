<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - SAS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-950: #0f0b0c;
            --bg-900: #16100f;
            --bg-800: #1e1615;

            --rose-300: #f0b3ba;
            --rose-400: #e58e97;
            --rose-500: #d4a0a7;
            --rose-600: #b76e79;
            --rose-700: #9a5560;

            --text-primary: #f7eef0;
            --text-secondary: #d4c0c2;
            --text-muted: #a88f91;

            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Fraunces', serif;
        }

        body {
            font-family: var(--font-sans);
            background: var(--bg-950);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.65;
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

        h1, h2, h3, h4, h5, h6 { font-family: var(--font-serif); font-weight: 700; color: var(--text-primary); }
        p { color: var(--text-secondary); }
        a { color: var(--rose-500); text-decoration: none; transition: color 0.3s ease; }
        a:hover { color: var(--rose-300); }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: rgba(15, 11, 12, 0.7);
            backdrop-filter: blur(24px) saturate(180%);
            border-bottom: 1px solid rgba(212,160,167,0.1);
            padding: 16px 0;
        }
        .navbar-brand {
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--text-primary) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logo-icon { color: var(--rose-500); font-size: 1.5rem; }
        .logo-accent { color: var(--rose-500); }

        /* ===== BUTTONS ===== */
        .btn-custom {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 24px; font-weight: 600; border-radius: 9999px;
            border: 1px solid transparent; cursor: pointer; transition: all 0.3s ease; text-decoration: none;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--rose-600) 0%, var(--rose-700) 100%);
            color: var(--bg-950); border-color: var(--rose-600);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
        }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(183,110,121,0.5); color: var(--bg-950); }
        .btn-outline-custom { background: transparent; color: var(--text-primary); border-color: rgba(212,160,167,0.4); }
        .btn-outline-custom:hover { background: rgba(212,160,167,0.1); color: var(--rose-200); }
        .btn-sm-custom { padding: 8px 16px; font-size: 0.8rem; }

        /* ===== CONTACT SECTION ===== */
        .contact-section {
            padding: 140px 0 100px;
            min-height: 100vh;
        }

        .contact-container {
            background: rgba(30, 22, 21, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,160,167,0.15);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.5);
        }

        /* Form Inputs */
        .form-control {
            background: #1e1615 !important;
            border: 1px solid rgba(212,160,167,0.2) !important;
            color: #f7eef0 !important;
            border-radius: 12px;
            padding: 14px 16px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background: #271d1c !important;
            border-color: #d4a0a7 !important;
            box-shadow: 0 0 0 3px rgba(212,160,167,0.15) !important;
            outline: none;
        }
        .form-control::placeholder {
            color: #a88f91 !important;
            opacity: 1;
        }
        .form-control::-webkit-input-placeholder {
            color: #a88f91 !important;
        }
        .form-control::-moz-placeholder {
            color: #a88f91 !important;
            opacity: 1;
        }
        .form-control:-ms-input-placeholder {
            color: #a88f91 !important;
        }
        .form-label {
            color: #a88f91; font-size: 0.8rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;
        }

        /* Contact Info Items */
        .info-item { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 24px; }
        .info-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: rgba(212,160,167,0.1); border: 1px solid rgba(212,160,167,0.2);
            display: flex; align-items: center; justify-content: center;
            color: #e58e97; font-size: 1.25rem; flex-shrink: 0;
        }
        .info-text h6 { color: #f7eef0; font-weight: 700; margin-bottom: 4px; }
        .info-text p { color: #d4c0c2; margin: 0; font-size: 0.9rem; }

        /* Map */
        .map-container {
            border-radius: 16px; overflow: hidden;
            border: 1px solid rgba(212,160,167,0.2); height: 100%; min-height: 450px;
        }
        .map-container iframe { width: 100%; height: 100%; border: 0; }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--bg-950);
            padding: 60px 0 20px;
            border-top: 1px solid rgba(212,160,167,0.08);
        }
        .footer h5 {
            font-family: var(--font-sans); font-size: 0.9rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.1em; color: var(--rose-400);
            margin-bottom: 16px;
        }
        .footer a { color: var(--text-muted); }
        .footer a:hover { color: var(--rose-300); }
        .footer ul { list-style: none; padding: 0; }
        .footer li { margin-bottom: 8px; }
        .footer .social-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 12px;
            background: rgba(212,160,167,0.08); border: 1px solid rgba(212,160,167,0.15);
            color: var(--text-secondary); margin-right: 8px; transition: all 0.3s ease;
        }
        .footer .social-icon:hover { background: var(--rose-600); color: var(--bg-950); transform: translateY(-3px); }
        .footer-bottom {
            margin-top: 40px; padding-top: 20px;
            border-top: 1px solid rgba(212,160,167,0.08);
            font-size: 0.8rem; color: #7a6062;
            display: flex; justify-content: space-between; flex-wrap: wrap;
        }

        /* ===== MODALS ===== */
        .modal-content-glass {
            background: rgba(22, 16, 15, 0.97); backdrop-filter: blur(24px);
            border: 1px solid rgba(212,160,167,0.15); color: var(--text-primary);
            border-radius: 20px; box-shadow: 0 16px 48px rgba(0,0,0,0.5);
        }
        .modal-header { border-bottom: 1px solid rgba(212,160,167,0.1); padding: 24px; }
        .modal-title { font-family: var(--font-serif); font-size: 1.5rem; }
        .modal-body { padding: 24px; }
        .modal-content-glass .form-control {
            background: rgba(212,160,167,0.06); border: 1px solid rgba(212,160,167,0.18);
            color: var(--text-primary); border-radius: 10px; padding: 12px 16px;
        }
        .modal-content-glass .form-control:focus {
            background: rgba(212,160,167,0.1); border-color: var(--rose-500);
            box-shadow: 0 0 0 3px rgba(212,160,167,0.15); color: #fff;
        }
        .modal-content-glass .form-control::placeholder { color: #7a6062; }
        .modal-content-glass .form-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; margin-bottom: 8px; }
        .modal-btn {
            background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
            border: none; color: var(--bg-950); font-weight: 700;
            padding: 12px; border-radius: 10px; width: 100%;
            transition: all 0.3s ease;
        }
        .modal-btn:hover { background: linear-gradient(135deg, var(--rose-500), var(--rose-600)); transform: translateY(-1px); }
        .modal-link { color: var(--rose-400); text-decoration: none; font-size: 0.85rem; }
        .modal-link:hover { color: var(--rose-200); }
        .pw-hint { font-size: 0.75rem; margin-top: 4px; display: block; color: #7a6062; }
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
                <a href="{{ route('contact') }}" class="btn-custom btn-outline-custom btn-sm-custom d-none d-md-inline-flex me-2" style="border-color: transparent; color: var(--rose-400);">
                    Contact Us
                </a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-custom btn-primary-custom btn-sm-custom">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    @else
                        <button class="btn-custom btn-outline-custom btn-sm-custom" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login
                        </button>
                        <button class="btn-custom btn-primary-custom btn-sm-custom" data-bs-toggle="modal" data-bs-target="#registerModal">
                            Get Started
                        </button>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- ===== CONTACT CONTENT ===== -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-container">

                <div class="text-center mb-5">
                    <h2 style="font-size: 2.5rem;">Contact Us</h2>
                    <p style="color: var(--text-muted);">Have questions about the Student Attendance System? We're here to help.</p>               
                 </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="h-100 pe-lg-4">

                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                                <div class="info-text">
                                    <h6>Our Location</h6>
                                    <p>Yangon, Myanmar</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
                                <div class="info-text">
                                    <h6>Email Us</h6>
                                    <p>SAS579@gmail.com</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
                                <div class="info-text">
                                    <h6>Call Us</h6>
                                    <p>+95 9 123 456 789</p>
                                </div>
                            </div>

                            <hr style="border-color: rgba(212,160,167,0.15); margin: 30px 0;">

                            <form action="#" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Your Name</label>
                                    <input type="text" class="form-control" placeholder="Enter your name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Your Email</label>
                                    <input type="email" class="form-control" placeholder="you@example.com" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Message</label>
                                    <textarea class="form-control" rows="3" placeholder="How can we help you?" required></textarea>
                                </div>
                                <button type="submit" class="btn w-100 py-3" style="background: linear-gradient(135deg, #b76e79, #9a5560); border: none; font-weight: 700; border-radius: 12px; color: #0f0b0c;">
                                    <i class="bi bi-send-fill me-2"></i> Send Message
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <div class="map-container">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d122246.7982412432!2d96.08900276991726!3d16.840937285122187!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1949e223e196b%3A0x9b3d1e773c3e2b1a!2sYangon!5e0!3m2!1sen!2smm!4v1700000000000!5m2!1sen!2smm"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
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
                    <p class="mt-3" style="max-width: 320px;">
                        A modern, elegant solution for managing student attendance.
                        Built with Laravel, MySQL, and a passion for great design.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Navigate</h5>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/#about">About</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5>Connect</h5>
                    <p class="mb-3">Have questions or need support? Reach out.</p>
                    <div class="mb-3">
                        <a href="https://facebook.com" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="https://twitter.com" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                        <a href="{{ route('contact') }}" class="social-icon"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                    <p style="font-size:0.85rem;">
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
                        <div class="alert alert-danger py-2 mb-3" style="background: rgba(196,122,130,0.15); border:1px solid rgba(196,122,130,0.3); color: #c47a82; border-radius: 10px; font-size: 0.85rem;">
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
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0" onclick="togglePw('loginPassword', 'loginEye')" style="color: #7a6062;">
                                    <i class="bi bi-eye" id="loginEye"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="loginHint">0 / 9 characters</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="d-flex align-items-center gap-2" style="color: #a88f91; font-size: 0.85rem; cursor: pointer;">
                                <input type="checkbox" name="remember" style="accent-color: #d4a0a7;">
                                Remember me
                            </label>
                            <a href="{{ route('password.request') }}" class="modal-link">Forgot password?</a>
                        </div>
                        <button type="submit" class="modal-btn">Sign In</button>
                        <p class="text-center mt-3 mb-0" style="color: #a88f91; font-size: 0.85rem;">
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
                        <div class="alert alert-danger py-2 mb-3" style="background: rgba(196,122,130,0.15); border:1px solid rgba(196,122,130,0.3); color: #c47a82; border-radius: 10px; font-size: 0.85rem;">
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
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0" onclick="togglePw('regPassword', 'regEye')" style="color: #7a6062;">
                                    <i class="bi bi-eye" id="regEye"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="regHint">0 / 9 characters</span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="Re-enter password" required minlength="9" maxlength="9" autocomplete="new-password" style="padding-right: 42px;" readonly onfocus="this.removeAttribute('readonly')">
                                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y border-0" onclick="togglePw('regPasswordConfirm', 'regEye2')" style="color: #7a6062;">
                                    <i class="bi bi-eye" id="regEye2"></i>
                                </button>
                            </div>
                            <span class="pw-hint" id="matchHint"></span>
                        </div>
                        <button type="submit" class="modal-btn">Create Account</button>
                        <p class="text-center mt-3 mb-0" style="color: #a88f91; font-size: 0.85rem;">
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
        // ===== PASSWORD TOGGLE =====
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

        // ===== VALIDATION =====
        var loginPw = document.getElementById('loginPassword');
        if (loginPw) {
            loginPw.addEventListener('input', function () {
                var hint = document.getElementById('loginHint');
                var len = this.value.length;
                hint.textContent = len + ' / 9 characters';
                hint.style.color = len === 9 ? '#e58e97' : '#7a6062';
                this.style.borderColor = len === 9 ? '#d4a0a7' : '';
            });
        }

        var regPw = document.getElementById('regPassword');
        var regPwConfirm = document.getElementById('regPasswordConfirm');
        if (regPw) {
            regPw.addEventListener('input', function () {
                var hint = document.getElementById('regHint');
                var len = this.value.length;
                hint.textContent = len + ' / 9 characters';
                hint.style.color = len === 9 ? '#e58e97' : '#7a6062';
                this.style.borderColor = len === 9 ? '#d4a0a7' : '';
                checkMatch();
            });
        }
        if (regPwConfirm) regPwConfirm.addEventListener('input', checkMatch);

        function checkMatch() {
            var hint = document.getElementById('matchHint');
            if (!regPwConfirm.value) { hint.textContent = ''; return; }
            if (regPw.value === regPwConfirm.value) {
                hint.textContent = '✓ Passwords match';
                hint.style.color = '#7da87d';
                regPwConfirm.style.borderColor = '#7da87d';
            } else {
                hint.textContent = '✗ Passwords do not match';
                hint.style.color = '#c47a82';
                regPwConfirm.style.borderColor = '#c47a82';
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
                    hint.style.color = '#c47a82';
                    this.style.borderColor = '#c47a82';
                } else {
                    hint.textContent = this.value ? '✓ Valid name' : '';
                    hint.style.color = '#7da87d';
                    this.style.borderColor = this.value ? '#7da87d' : '';
                }
            });
        }

        // ===== AUTO-OPEN MODALS ON ERRORS =====
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                @if (old('_modal') === 'register')
                    new bootstrap.Modal(document.getElementById('registerModal')).show();
                @else
                    new bootstrap.Modal(document.getElementById('loginModal')).show();
                @endif
            });
        @endif
    </script>
</body>
</html>