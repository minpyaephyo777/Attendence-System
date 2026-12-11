<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Enter your new 9-character password below.') }}
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('New Password (9 characters)')" />
            <x-text-input id="password" class="block mt-1 w-full" 
                          type="password" 
                          name="password" 
                          required 
                          minlength="9" 
                          maxlength="9" 
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <span class="text-xs text-gray-500" id="pwHint">0 / 9 characters</span>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation" 
                          required 
                          minlength="9" 
                          maxlength="9" 
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            <span class="text-xs" id="matchHint"></span>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        const pw = document.getElementById('password');
        const pwC = document.getElementById('password_confirmation');
        pw.addEventListener('input', function(){
            const h = document.getElementById('pwHint');
            const len = this.value.length;
            h.textContent = len + ' / 9 characters';
            h.style.color = len === 9 ? '#16a34a' : '#dc2626';
            checkMatch();
        });
        pwC.addEventListener('input', checkMatch);
        function checkMatch(){
            const h = document.getElementById('matchHint');
            if(!pwC.value){ h.textContent = ''; return; }
            if(pw.value === pwC.value){
                h.textContent = '✓ Passwords match';
                h.style.color = '#16a34a';
            } else {
                h.textContent = '✗ Passwords do not match';
                h.style.color = '#dc2626';
            }
        }
    </script>
</x-guest-layout>