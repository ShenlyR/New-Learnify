<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
            </label>

            <!-- Forgot password -->
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('password.request') }}">
                    {{-- {{ __('Lupa password?') }} --}}
                </a>
            @endif
        </div>
        
        <div class="flex items-center justify-between mt-4">
            <x-primary-button class="w-full justify-center bg-sky-500 hover:bg-sky-500 active:bg-sky-500">
                {{ __('Masuk') }}
            </x-primary-button>
        </div>

         <!-- Line-->
        <div class="flex items-center my-4">
            <div class="flex-1 border-t border-gray-300"></div>
            <span class="mx-4 text-sm text-gray-500">belum punya akun? 
                <span class="font-bold"><a href="{{ route('register') }}">Klik di sini</a></span>
            </span>
            <div class="flex-1 border-t border-gray-300"></div>
        </div>
    </form>
</x-guest-layout>
