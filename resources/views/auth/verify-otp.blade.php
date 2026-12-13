<x-guest-layout>
    <style>
        /* Specific styles for the OTP Verification Page */
        .text-muted { color: #a88f91 !important; }
        
        /* The OTP Input Field */
        #otp {
            background: #1e1615 !important;
            border: 2px solid rgba(212, 160, 167, 0.2) !important;
            color: #f0b3ba !important; /* Rose gold text */
            font-size: 2.5rem !important;
            letter-spacing: 1rem !important;
            font-weight: 800 !important;
            text-align: center;
            padding: 20px 10px !important;
            border-radius: 16px;
            width: 100%;
            transition: all 0.3s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
        }
        #otp::placeholder {
            color: #3d2b2a !important;
            letter-spacing: 0.5rem !important;
            font-weight: 700;
        }
        #otp:focus {
            background: #271d1c !important;
            border-color: #d4a0a7 !important;
            box-shadow: 0 0 0 4px rgba(212, 160, 167, 0.15), inset 0 2px 4px rgba(0,0,0,0.2) !important;
            outline: none;
            transform: scale(1.02);
        }

        /* Button overrides for this page */
        .btn-verify {
            background: linear-gradient(135deg, #b76e79 0%, #9a5560 100%) !important;
            border: none !important;
            color: #0f0b0c !important;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 12px;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(183, 110, 121, 0.4);
        }

        .link-back { color: #a88f91 !important; text-decoration: none; font-weight: 500; transition: color 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .link-back:hover { color: #f0b3ba !important; }
    </style>

    <div class="text-center mb-8">
        <div class="mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4" style="background: rgba(212, 160, 167, 0.1); border: 1px solid rgba(212, 160, 167, 0.2);">
            <i class="bi bi-shield-lock text-3xl" style="color: #e58e97;"></i>
        </div>
        <h2 class="text-2xl font-bold mb-2" style="font-family: 'Fraunces', serif; color: #f7eef0;">Check your email</h2>
        <p class="text-sm text-muted">
            {{ __('We sent a 6-digit OTP code to your email. It will expire in 15 minutes.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4 text-[#7da87d]" :status="session('status')" />

    <form method="POST" action="{{ route('password.verify') }}">
        @csrf

        <div class="mb-6">
            <input id="otp" 
                   type="text" 
                   name="otp" 
                   maxlength="6" 
                   pattern="\d{6}"
                   inputmode="numeric"
                   placeholder="000000"
                   required autofocus 
                   autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2 text-center text-[#c47a82] font-semibold" />
        </div>

        <div class="d-flex flex-column gap-4 mt-6">
            <button type="submit" class="btn-verify d-flex justify-content-center align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i> Verify Code
            </button>
            
            <div class="text-center">
                <a class="link-back text-sm" href="{{ route('password.request') }}">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to email entry') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>