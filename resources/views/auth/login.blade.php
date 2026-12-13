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

        /* ===== BODY OVERRIDE ===== */
        body {
            background: var(--bg-950) !important;
            min-height: 100vh;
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

        /* ===== AUTH CARD ===== */
        .auth-card {
            background: rgba(30,22,21,0.7);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(212,160,167,0.15);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            color: var(--text-primary);
            position: relative;
            overflow: hidden;
            animation: fadeUp var(--duration-slow) var(--ease-out) both;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212,160,167,0.5), transparent);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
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
        .auth-card input {
            width: 100%;
            background: rgba(212,160,167,0.05) !important;
            border: 1px solid rgba(212,160,167,0.18) !important;
            color: var(--text-primary) !important;
            border-radius: var(--radius-md) !important;
            padding: var(--space-3) var(--space-4) !important;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            transition: all var(--duration-base) var(--ease-out);
        }
        .auth-card input::placeholder { color: var(--text-dim) !important; }
        .auth-card input:hover:not(:focus) { border-color: rgba(212,160,167,0.3) !important; }
        .auth-card input:focus {
            background: rgba(212,160,167,0.08) !important;
            border-color: var(--rose-500) !important;
            box-shadow: 0 0 0 3px rgba(212,160,167,0.15) !important;
            outline: none;
        }

        /* ===== PASSWORD WRAPPER ===== */
        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 48px !important; }
        .toggle-password {
            position: absolute;
            right: var(--space-3);
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1.1rem;
            padding: var(--space-1);
            border-radius: var(--radius-sm);
            transition: color var(--duration-base) var(--ease-out);
        }
        .toggle-password:hover { color: var(--rose-400); }

        /* ===== BUTTON ===== */
        .auth-btn {
            background: linear-gradient(135deg, var(--rose-600), var(--rose-700));
            border: 1px solid var(--rose-600);
            color: var(--bg-950);
            font-family: var(--font-sans);
            font-size: 0.95rem;
            font-weight: 700;
            padding: var(--space-3) var(--space-4);
            border-radius: var(--radius-md);
            width: 100%;
            transition: all var(--duration-base) var(--ease-out);
            box-shadow: 0 4px 16px rgba(183,110,121,0.35);
            cursor: pointer;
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
        .field-hint {
            display: block;
            margin-top: var(--space-1);
            font-size: 0.78rem;
            color: var(--text-dim);
            transition: color var(--duration-base) var(--ease-out);
        }
        .error-text {
            display: block;
            margin-top: var(--space-1);
            font-size: 0.8rem;
            color: var(--danger);
            font-weight: 500;
        }

        /* ===== ALERTS ===== */
        .alert-error {
            background: var(--danger-bg);
            border: 1px solid rgba(196,122,130,0.3);
            color: var(--danger);
            border-radius: var(--radius-md);
            padding: var(--space-3) var(--space-4);
            font-size: 0.85rem;
            margin-bottom: var(--space-4);
        }

        /* ===== FOOTER TEXT ===== */
        .auth-footer-text {
            color: var(--text-muted);
            font-size: 0.875rem;
            text-align: center;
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

    <div class="auth-card p-5" style="max-width: 520px; margin: 0 auto;">
        <div class="text-center mb-4">
            <h2 class="mb-1">Create <span class="accent">Account</span></h2>
            <p class="subtitle">Join SAS to manage attendance professionally.</p>
        </div>

        {{-- Global error --}}
        @if ($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       placeholder="e.g. Min Pyae Phyo" required autofocus
                       pattern="[A-Za-z\s]+" title="Name must contain only letters and spaces">
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" required>
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input id="password" type="password" name="password"
                           placeholder="Exactly 9 characters" required minlength="9" maxlength="9">
                    <button type="button" class="toggle-password" onclick="togglePassword('password', 'eyeIcon1')">
                        <i class="bi bi-eye" id="eyeIcon1"></i>
                    </button>
                </div>
                <span class="field-hint" id="pwHint">0 / 9 characters</span>
                @error('password')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation">Confirm Password</label>
                <div class="password-wrapper">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="Re-enter your password" required minlength="9" maxlength="9">
                    <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', 'eyeIcon2')">
                        <i class="bi bi-eye" id="eyeIcon2"></i>
                    </button>
                </div>
                <span class="field-hint" id="pwMatchHint"></span>
                @error('password_confirmation')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Already registered -->
            <div class="auth-footer-text mb-3">
                Already registered?
                <a href="{{ route('login') }}" class="auth-link">Login here</a>
            </div>

            <button type="submit" class="auth-btn">
                <i class="bi bi-person-plus me-1"></i> Register
            </button>
        </form>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script>
        function togglePassword(fieldId, iconId) {
            const pw = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pw.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        const pwInput = document.getElementById('password');
        const pwConfirm = document.getElementById('password_confirmation');
        const pwHint = document.getElementById('pwHint');
        const pwMatchHint = document.getElementById('pwMatchHint');

        pwInput.addEventListener('input', function () {
            const len = this.value.length;
            pwHint.textContent = len + ' / 9 characters';
            pwHint.style.color = len === 9 ? 'var(--success)' : 'var(--text-dim)';
            this.style.borderColor = len === 9 ? 'var(--rose-500)' : '';
            checkMatch();
        });

        pwConfirm.addEventListener('input', checkMatch);

        function checkMatch() {
            if (!pwConfirm.value) {
                pwMatchHint.textContent = '';
                pwConfirm.style.borderColor = '';
                return;
            }
            if (pwInput.value === pwConfirm.value) {
                pwMatchHint.textContent = '✓ Passwords match';
                pwMatchHint.style.color = 'var(--success)';
                pwConfirm.style.borderColor = 'var(--rose-500)';
            } else {
                pwMatchHint.textContent = '✗ Passwords do not match';
                pwMatchHint.style.color = 'var(--danger)';
                pwConfirm.style.borderColor = 'var(--danger)';
            }
        }

        // Name validation (letters only)
        document.getElementById('name').addEventListener('input', function () {
            const regex = /^[A-Za-z\s]*$/;
            if (!regex.test(this.value)) {
                this.value = this.value.replace(/[^A-Za-z\s]/g, '');
                this.style.borderColor = 'var(--danger)';
            } else {
                this.style.borderColor = '';
            }
        });
    </script>
</x-guest-layout>