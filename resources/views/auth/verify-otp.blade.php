<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Enter the 6-digit OTP code sent to your email. The code expires in 15 minutes.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.verify') }}">
        @csrf

        <div>
            <x-input-label for="otp" :value="__('OTP Code')" />
            <x-text-input id="otp" 
                          class="block mt-1 w-full text-center text-2xl tracking-widest font-bold" 
                          type="text" 
                          name="otp" 
                          maxlength="6" 
                          pattern="\d{6}"
                          inputmode="numeric"
                          placeholder="000000"
                          required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" 
               href="{{ route('password.request') }}">
                {{ __('Back') }}
            </a>

            <x-primary-button>
                {{ __('Verify Code') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>