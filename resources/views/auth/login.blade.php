<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-[#fff7f4] py-12 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#8b1c3a] text-white flex items-center justify-center font-bold text-lg">
                B
            </div>
            <h2 class="mt-4 text-2xl font-bold text-gray-800">
                Welcome Back
            </h2>
            <p class="text-gray-500 text-sm">
                Login to BoutiqueHub
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-600 text-sm" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input id="email" name="email" type="email" required autofocus
                       value="{{ old('email') }}"
                       class="w-full h-11 px-4 border rounded-lg focus:ring-2 focus:ring-[#8b1c3a] focus:border-[#8b1c3a]">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input id="password" name="password" type="password" required
                       class="w-full h-11 px-4 border rounded-lg focus:ring-2 focus:ring-[#8b1c3a] focus:border-[#8b1c3a]">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-600">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="rounded border-gray-300 text-[#8b1c3a] focus:ring-[#8b1c3a]">
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-[#8b1c3a] hover:underline">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full h-11 bg-[#8b1c3a] text-white rounded-lg font-semibold hover:bg-[#74152f] transition">
                Log in
            </button>

            <!-- Register -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Don’t have an account?
                <a href="{{ route('register') }}"
                   class="text-[#8b1c3a] font-medium hover:underline">
                    Register
                </a>
            </p>
        </form>

    </div>
</div>
</x-guest-layout>