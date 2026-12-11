<x-guest-layout>
    <style>
        body {
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%) !important;
            min-height: 100vh;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            color: #fff;
        }
        .auth-card h2 { color: #fff; font-weight: 700; }
        .auth-card label { color: rgba(255,255,255,0.9); }
        .auth-card input {
            background: rgba(255,255,255,0.1) !important;
            border: 1px solid rgba(255,255,255,0.3) !important;
            color: #fff !important;
            border-radius: 10px;
        }
        .auth-card input:focus {
            background: rgba(255,255,255,0.18) !important;
            border-color: #52b788 !important;
            box-shadow: 0 0 0 3px rgba(82,183,136,0.25) !important;
        }
        .auth-card input::placeholder { color: rgba(255,255,255,0.6); }
        .auth-btn {
            background: #52b788;
            border: none;
            color: #102a1e;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .auth-btn:hover {
            background: #40916c;
            color: #fff;
            transform: translateY(-2px);
        }
        .auth-link {
            color: #95d5b2 !important;
            text-decoration: none;
        }
        .auth-link:hover { color: #fff !important; }
        .error-text { color: #ffb4b4; font-size: 0.85rem; margin-top: 4px; display: block; }
        .auth-card .text-gray-600, .auth-card .text-gray-900 { color: rgba(255,255,255,0.9) !important; }
        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 45px; }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            font-size: 1.1rem;
        }
        .toggle-password:hover { color: #52b788; }
    </style>

    <div class="auth-card p-5" style="max-width: 480px; margin: 0 auto;">
        <div class="text-center mb-4">
            <h2 class="mb-1">SAS Login</h2>
            <p class="mb-0" style="color: rgba(255,255,255,0.7);">Welcome back! Please login to your account.</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success" style="background: rgba(82,183,136,0.25); border: 1px solid rgba(82,183,136,0.4); color: #d8f3dc;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" 
                       class="form-control" placeholder="example@email.com" required autofocus autocomplete="username">
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password (9 characters)</label>
                <div class="password-wrapper">
                    <input id="password" type="password" name="password" 
                           class="form-control" placeholder="Enter 9-character password" required autocomplete="current-password" minlength="9" maxlength="9">
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label" for="remember_me" style="color: rgba(255,255,255,0.8);">Remember me</label>
            </div>

            <!-- Already registered message -->
            <div class="mb-3 text-center" style="color: rgba(255,255,255,0.75); font-size: 0.9rem;">
                Don't have an account? 
                <a href="{{ route('register') }}" class="auth-link fw-bold">Register here</a>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-link small">Forgot password?</a>
                @endif
                <button type="submit" class="auth-btn" style="width: auto; padding: 12px 35px;">Login</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script>
        function togglePassword() {
            const pw = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                pw.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Real-time validation
        document.getElementById('email').addEventListener('blur', function () {
            const val = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (val && !emailRegex.test(val)) {
                this.style.borderColor = '#ff6b6b';
            } else {
                this.style.borderColor = 'rgba(255,255,255,0.3)';
            }
        });

        document.getElementById('password').addEventListener('input', function () {
            if (this.value.length !== 9) {
                this.style.borderColor = '#ff6b6b';
            } else {
                this.style.borderColor = '#52b788';
            }
        });
    </script>
</x-guest-layout>