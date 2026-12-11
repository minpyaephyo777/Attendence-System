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
        .field-hint { font-size: 0.8rem; color: rgba(255,255,255,0.6); margin-top: 4px; display: block; }
    </style>

    <div class="auth-card p-5" style="max-width: 520px; margin: 0 auto;">
        <div class="text-center mb-4">
            <h2 class="mb-1">SAS Register</h2>
            <p class="mb-0" style="color: rgba(255,255,255,0.7);">Create your account to get started.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name (letters only)</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" 
                       class="form-control" placeholder="e.g. Min Pyae Phyo" required autofocus 
                       pattern="[A-Za-z\s]+" title="Name must contain only letters and spaces">
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" 
                       class="form-control" placeholder="example@email.com" required>
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password (exactly 9 characters)</label>
                <div class="password-wrapper">
                    <input id="password" type="password" name="password" 
                           class="form-control" placeholder="Enter exactly 9 characters" required 
                           minlength="9" maxlength="9">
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
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <div class="password-wrapper">
                    <input id="password_confirmation" type="password" name="password_confirmation" 
                           class="form-control" placeholder="Re-enter your password" required 
                           minlength="9" maxlength="9">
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
            <div class="mb-3 text-center" style="color: rgba(255,255,255,0.75); font-size: 0.9rem;">
                Already registered? 
                <a href="{{ route('login') }}" class="auth-link fw-bold">Login here</a>
            </div>

            <button type="submit" class="auth-btn">Register</button>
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
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                pw.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        const pwInput = document.getElementById('password');
        const pwConfirm = document.getElementById('password_confirmation');
        const pwHint = document.getElementById('pwHint');
        const pwMatchHint = document.getElementById('pwMatchHint');

        pwInput.addEventListener('input', function () {
            const len = this.value.length;
            pwHint.textContent = len + ' / 9 characters';
            pwHint.style.color = len === 9 ? '#52b788' : '#ffb4b4';
            this.style.borderColor = len === 9 ? '#52b788' : '#ff6b6b';
            checkMatch();
        });

        pwConfirm.addEventListener('input', checkMatch);

        function checkMatch() {
            if (!pwConfirm.value) {
                pwMatchHint.textContent = '';
                return;
            }
            if (pwInput.value === pwConfirm.value) {
                pwMatchHint.textContent = '✓ Passwords match';
                pwMatchHint.style.color = '#52b788';
                pwConfirm.style.borderColor = '#52b788';
            } else {
                pwMatchHint.textContent = '✗ Passwords do not match';
                pwMatchHint.style.color = '#ffb4b4';
                pwConfirm.style.borderColor = '#ff6b6b';
            }
        }

        // Name validation (letters only)
        document.getElementById('name').addEventListener('input', function () {
            const regex = /^[A-Za-z\s]*$/;
            if (!regex.test(this.value)) {
                this.value = this.value.replace(/[^A-Za-z\s]/g, '');
                this.style.borderColor = '#ff6b6b';
            } else {
                this.style.borderColor = 'rgba(255,255,255,0.3)';
            }
        });
    </script>
</x-guest-layout>