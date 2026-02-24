<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-[#fff7f4] py-12 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#8b1c3a] text-white flex items-center justify-center font-bold text-lg">
                B
            </div>
            <h2 class="mt-4 text-2xl font-bold text-gray-800">
                Create Account
            </h2>
            <p class="text-gray-500 text-sm">
                Join BoutiqueHub today
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Name
                </label>
                <input id="name" name="name" type="text" required autofocus
                       value="{{ old('name') }}"
                       class="w-full h-11 px-4 border rounded-lg focus:ring-2 focus:ring-[#8b1c3a] focus:border-[#8b1c3a]">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input id="email" name="email" type="email" required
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

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Confirm Password
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full h-11 px-4 border rounded-lg focus:ring-2 focus:ring-[#8b1c3a] focus:border-[#8b1c3a]">
                @error('password_confirmation')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full h-11 bg-[#8b1c3a] text-white rounded-lg font-semibold hover:bg-[#74152f] transition">
                Create Account
            </button>

            <!-- Login -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Already registered?
                <a href="{{ route('login') }}" class="text-[#8b1c3a] font-medium hover:underline">
                    Login
                </a>
            </p>
        </form>

    </div>
</div>
</x-guest-layout>