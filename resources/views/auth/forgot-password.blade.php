<x-guest-layout>
    <style>
        /* ===== PROFESSIONAL AUTH LAYOUT — ROSE GOLD + COOL ===== */
        :root {
            --bg-950: #0f0b0c;
            --bg-900: #16100f;
            --bg-800: #1e1615;
            --bg-700: #271d1c;

            --rose-300: #f0b3ba;
            --rose-400: #e58e97;
            --rose-500: #d4a0a7;
            --rose-600: #b76e79;
            --rose-700: #9a5560;

            --text-primary:   #f7eef0;
            --text-secondary: #d4c0c2;
            --text-muted:     #a88f91;
            --text-dim:       #7a6062;

            --success: #7da87d;
            --success-bg: rgba(125,168,125,0.15);
            --danger: #c47a82;
            --danger-bg: rgba(196,122,130,0.15);

            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.5rem;
            --space-6: 2rem;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-pill: 9999px;

            --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.35);
            --shadow-lg: 0 16px 48px rgba(0,0,0,0.45);
            --shadow-glow: 0 0 32px rgba(212,160,167,0.2);

            --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
            --duration-base: 300ms;
            --duration-slow: 500ms;

            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-serif: 'Fraunces', Georgia, serif;
        }

        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap');

        /* ===== BODY OVERRIDE (Fixes the white background) ===== */
        html, body {
            background-color: var(--bg-950) !important;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: var(--font-sans);
            color: var(--text-primary);
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient glow */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 0%, rgba(212,160,167,0.12), transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 100%, rgba(138,165,184,0.08), transparent 60%);
            z-index: -1;
            pointer-events: none;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideUpFade {
            0% { 
                opacity: 0; 
                transform: translateY(40px) scale(0.98); 
            }
            100% { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* ===== AUTH CARD ===== */
        .auth-card {
            background: rgba(30,22,21,0.85); /* Slightly more opaque to ensure text readability */
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(212,160,167,0.2);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            color: var(--text-primary);
            position: relative;
            overflow: hidden;
            
            /* New Animation */
            animation: slideUpFade 0.6s var(--ease-out) both, float 6s ease-in-out 0.6s infinite;
        }
        
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212,160,167,0.6), transparent);
        }

        /* ===== HEADING ===== */
        .auth-card h2 {
            font-family: var(--font-serif);
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            margin-bottom: var(--space-1);
        }
        .auth-card h2 .accent { color: var(--rose-500); }
        .auth-card .subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        /* ===== FORM ELEMENTS ===== */
        .auth-card label {
            display: block;
            font-family: var(--font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: var(--space-2);
        }
        .auth-card input[type="email"] {
            width: 100%;
            background: rgba(212,160,167,0.08) !important;
            border: 1px solid rgba(212,160,167,0.25) !important;
            color: var(--text-primary) !important;
            border-radius: var(--radius-md) !important;
            padding: var(--space-3) var(--space-4) !important;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            transition: all var(--duration-base) var(--ease-out);
        }
        .auth-card input::placeholder { color: var(--text-dim) !important; }
        .auth-card input:hover:not(:focus) { border-color: rgba(212,160,167,0.4) !important; }
        .auth-card input:focus {
            background: rgba(212,160,167,0.12) !important;
            border-color: var(--rose-500) !important;
            box-shadow: 0 0 0 3px rgba(212,160,167,0.2) !important;
            outline: none;
        }

        /* ===== BUTTON ===== */
        .auth-btn {
            background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
            border: 1px solid var(--rose-600);
            color: var(--bg-950);
            font-family: var(--font-sans);
            font-size: 0.95rem;
            font-weight: 700;
            padding: var(--space-3) var(--space-5);
            border-radius: var(--radius-md);
            transition: all var(--duration-base) var(--ease-out);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            width: 100%;
            justify-content: center;
        }
        .auth-btn:hover {
            background: linear-gradient(135deg, var(--rose-500), var(--rose-600));
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(183,110,121,0.5), var(--shadow-glow);
            color: var(--bg-950);
        }
        .auth-btn:active { transform: translateY(0); }

        /* ===== LINKS ===== */
        .auth-link {
            color: var(--rose-400) !important;
            text-decoration: none;
            font-weight: 600;
            transition: color var(--duration-base) var(--ease-out);
        }
        .auth-link:hover { color: var(--rose-200) !important; }

        /* ===== HINTS ===== */
        .error-text {
            display: block;
            margin-top: var(--space-1);
            font-size: 0.8rem;
            color: var(--danger);
            font-weight: 500;
        }

        /* ===== DESCRIPTION TEXT ===== */
        .auth-desc {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: var(--space-5);
            text-align: center;
        }

        /* ===== STATUS MESSAGE ===== */
        .status-success {
            background: var(--success-bg);
            border: 1px solid rgba(125,168,125,0.3);
            color: var(--success);
            border-radius: var(--radius-md);
            padding: var(--space-3) var(--space-4);
            font-size: 0.85rem;
            margin-bottom: var(--space-4);
        }

        /* ===== FOOTER LINK ===== */
        .auth-footer-text {
            color: var(--text-muted);
            font-size: 0.875rem;
            text-align: center;
            margin-top: var(--space-5);
            padding-top: var(--space-4);
            border-top: 1px solid rgba(212,160,167,0.15);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 576px) {
            .auth-card { padding: var(--space-5) !important; }
            .auth-card h2 { font-size: 1.5rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

    {{-- Added inline style to force dark background and center content --}}
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">
        <div class="auth-card p-5" style="max-width: 520px; width: 100%;">
            <div class="text-center mb-4">
                <h2 class="mb-1">Forgot <span class="accent">Password?</span></h2>
                <p class="subtitle">We'll help you reset it.</p>
            </div>

            <p class="auth-desc">
                No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
            </p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="status-success">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="you@example.com" required autofocus>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="mt-4">
                    <button type="submit" class="auth-btn">
                        <i class="bi bi-envelope-paper"></i> Email Password Reset Link
                    </button>
                </div>
            </form>

            <!-- Back to login -->
            <div class="text-center mt-6 pt-4 border-t border-[rgba(212,160,167,0.1)] text-sm text-muted">
             Remember your password? 
    <!-- Changed route('login') to url('/') -->
    <a href="{{ url('/') }}" class="auth-link">Back to Welcome Page</a>
</div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</x-guest-layout>