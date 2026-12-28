<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-5">
        <h2 class="text-lg font-bold text-gray-900">Store Operations Sign In</h2>
        <p class="text-xs text-gray-500 mt-0.5">Sign in with your assigned branch credentials.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full focus:border-emerald-600 focus:ring-emerald-600" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full focus:border-emerald-600 focus:ring-emerald-600"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#00703C] shadow-sm focus:ring-emerald-600" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-xs text-gray-600 hover:text-emerald-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="mt-5">
            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-[#00703C] hover:bg-emerald-800 text-white font-bold text-sm rounded-xl shadow transition">
                {{ __('Log in') }}
            </button>
        </div>

        @if (Route::has('register'))
            <p class="mt-4 text-center text-xs text-gray-600">
                New staff member?
                <a href="{{ route('register') }}" class="font-bold text-[#F37021] hover:underline">Create an account</a>
            </p>
        @endif
    </form>

    {{-- Quick-fill Demo Credentials --}}
    <div class="mt-5 pt-4 border-t border-gray-100">
        <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-2">Demo Accounts (password: <code>password</code>)</p>
        <div class="grid grid-cols-3 gap-2">
            <button type="button" onclick="fillDemoLogin('admin@inventorysales.test')" class="px-2 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#00703C] text-xs font-semibold border border-emerald-200 transition">
                Admin
            </button>
            <button type="button" onclick="fillDemoLogin('manager@inventorysales.test')" class="px-2 py-1.5 rounded-lg bg-orange-50 hover:bg-orange-100 text-[#F37021] text-xs font-semibold border border-orange-200 transition">
                Manager
            </button>
            <button type="button" onclick="fillDemoLogin('cashier@inventorysales.test')" class="px-2 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-[#EE2526] text-xs font-semibold border border-red-200 transition">
                Cashier
            </button>
        </div>
    </div>

    <script>
        function fillDemoLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</x-guest-layout>
