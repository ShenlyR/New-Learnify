<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class='mt-4'>
            <x-input-label for='role' :value="__('Daftar Sebagai')" />
            <select id="role" name="role" required
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm
                        focus:ring-[#60a5fa] focus:border-[#60a5fa] text-sm">
                <option value="" disabled {{ old('role') ? '' : 'selected' }}></option>
                <option value="siswa" {{ old('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="mentor" {{ old('role') === 'mentor' ? 'selected' : '' }}>Mentor</option>
                <option value="orangtua" {{ old('role') === 'orangtua' ? 'selected' : '' }}>Orang Tua</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

         <div class="flex items-center justify-center mt-4">
            <x-primary-button class="w-full justify-center bg-sky-500 hover:bg-sky-500 active:bg-sky-500 focus:bg-sky-500">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>

        <div class="flex items-center justify-center mt-4">
            <a class="text-sm text-gray-600 rounded-md"
                href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }} <span class="font-bold">Masuk</span>
            </a>

        </div>
    </form>
</x-guest-layout>
