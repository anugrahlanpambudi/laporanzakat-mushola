<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white dark:bg-gray-800 rounded-lg shadow p-8">
        <h1 class="text-2xl font-semibold text-center mb-6">Masuk ke Aplikasi Zakat</h1>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full rounded-md border-gray-300 focus:ring-green-500" 
                              type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full rounded-md border-gray-300 focus:ring-green-500"
                              type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" 
                       class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500" name="remember">
                <label for="remember_me" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Ingat saya') }}
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-600 hover:text-green-600 dark:text-gray-400 dark:hover:text-green-400" 
                       href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif

                <x-primary-button class="bg-green-600 hover:bg-green-700 focus:ring-green-500">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>

        <div class="text-center mt-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Belum punya akun?
                <a href="{{ route('register') }}" 
                   class="font-medium text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-500">
                    Register
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
