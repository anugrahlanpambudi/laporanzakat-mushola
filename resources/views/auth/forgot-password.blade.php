<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white dark:bg-gray-800 rounded-lg shadow p-8">
        <h1 class="text-2xl font-semibold text-center mb-4">Reset Password</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 text-center">
            Lupa password? Masukkan email Anda, kami akan kirimkan link untuk membuat password baru.
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" 
                              class="block mt-1 w-full rounded-md border-gray-300 focus:ring-green-500" 
                              type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}" 
                   class="text-sm text-gray-600 hover:text-green-600 dark:text-gray-400 dark:hover:text-green-400">
                    Kembali ke Login
                </a>

                <x-primary-button class="bg-green-600 hover:bg-green-700 focus:ring-green-500">
                    {{ __('Kirim Link Reset') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
