<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-[#fff7f4] py-12 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#8b1c3a] text-white flex items-center justify-center font-bold text-lg">
                B
            </div>

            <h2 class="mt-4 text-2xl font-bold text-gray-800">
                Forgot Password
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                Enter your email and we’ll send you a reset link
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-600 text-sm" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email Address
                </label>

                <input id="email" name="email" type="email"
                       value="{{ old('email') }}"
                       required autofocus
                       class="w-full h-11 px-4 border rounded-lg focus:ring-2 focus:ring-[#8b1c3a] focus:border-[#8b1c3a]">

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full h-11 bg-[#8b1c3a] text-white rounded-lg font-semibold hover:bg-[#74152f] transition">
                Email Password Reset Link
            </button>

            <!-- Back to login -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Remember your password?
                <a href="{{ route('login') }}"
                   class="text-[#8b1c3a] font-medium hover:underline">
                    Login
                </a>
            </p>
        </form>

    </div>
</div>
</x-guest-layout>