<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-5">
        <h2 class="text-lg font-bold text-gray-900">Store Operations Sign In</h2>
        <p class="text-xs text-gray-500 mt-0.5">Enter your assigned branch email and password to continue.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full focus:border-[#2D6A4F] focus:ring-[#2D6A4F]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full focus:border-[#2D6A4F] focus:ring-[#2D6A4F]"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#2D6A4F] shadow-sm focus:ring-[#2D6A4F]" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-xs text-gray-600 hover:text-[#1E4631] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2D6A4F]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="mt-5">
            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-[#2D6A4F] hover:bg-[#1E4631] text-white font-bold text-sm rounded-xl shadow transition">
                {{ __('Log in') }}
            </button>
        </div>

        @if (Route::has('register'))
            <p class="mt-4 text-center text-xs text-gray-600">
                New staff member?
                <a href="{{ route('register') }}" class="font-bold text-[#2D6A4F] hover:underline">Create an account</a>
            </p>
        @endif
    </form>
</x-guest-layout>
