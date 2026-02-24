<header class="fixed top-0 left-0 w-full z-50 bg-[#fff7f4] border-b border-[#f0d6d0]">
    <div class="max-w-[1310px] mx-auto px-4">
        <div class="flex items-center justify-between h-16 md:h-20">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-[#8b1c3a] text-white font-bold">
                    B
                </div>
                <span class="text-xl font-semibold">
                    <span class="text-[#8b1c3a]">Boutique</span>
                    <span class="text-[#f5a623]">Hub</span>
                </span>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-[#8b1c3a]' : 'hover:text-[#8b1c3a]' }}">
                    Home
                </a>

                <a href="{{ route('browse') }}" class="hover:text-[#8b1c3a]">
                    Browse Boutiques
                </a>

                <a href="{{ route('blog') }}" class="hover:text-[#8b1c3a]">
                    Blog
                </a>

                <a href="{{ route('about') }}" class="hover:text-[#8b1c3a]">
                    About
                </a>

                <a href="{{ route('contact') }}" class="hover:text-[#8b1c3a]">
                    Contact
                </a>

                <a href="{{ route('for.boutiques') }}"
                   class="hover:text-[#8b1c3a] font-semibold">
                    For Boutiques
                </a>
            </nav>

            <!-- Desktop Auth -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <span class="text-sm font-medium text-gray-700">
                        Hi, {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="h-10 px-4 rounded-full bg-[#8b1c3a] text-white text-sm font-semibold hover:bg-[#6d132d]">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-[#8b1c3a] hover:underline">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="h-10 px-5 rounded-full bg-[#f5a623] text-black text-sm font-semibold flex items-center hover:bg-[#e6951f]">
                        Sign Up
                    </a>
                @endauth
            </div>

            <!-- Mobile Toggle -->
            <button id="menuBtn" class="md:hidden text-2xl text-gray-700">
                ☰
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-4 space-y-3 text-sm text-gray-700">
            <a href="{{ route('home') }}" class="block">Home</a>
            <a href="{{ route('browse') }}" class="block">Browse Boutiques</a>
            <a href="{{ route('blog') }}" class="block">Blog</a>
            <a href="{{ route('about') }}" class="block">About</a>
            <a href="{{ route('contact') }}" class="block">Contact</a>
            <a href="{{ route('for.boutiques') }}" class="block font-semibold">
                For Boutiques
            </a>

            <a href="/lead-form"
               class="block text-center bg-[#f5a623] py-2 rounded-full font-semibold mt-4">
                Free Consultation
            </a>

            <!-- Mobile Auth -->
            <div class="pt-3 border-t mt-3">
                @auth
                    <div class="px-2 py-2 text-sm font-medium">
                        Hi, {{ auth()->user()->name }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-2 py-2 text-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-2 py-2">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="block px-2 py-2 font-semibold">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<!-- Mobile menu script -->
<script>
document.getElementById('menuBtn').addEventListener('click', function () {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>