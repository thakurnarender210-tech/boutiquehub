<section class="py-16 bg-gradient-hero relative overflow-hidden">
  <div class="absolute inset-0 pattern-indian"></div>

  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-2xl mx-auto text-center">

      <h2 class="font-display text-2xl md:text-3xl font-bold text-white mb-4">
        Get Fashion Tips in Your Inbox
      </h2>

      <p class="text-white/80 mb-8">
        Subscribe to our newsletter for the latest trends, exclusive offers, and bridal inspiration.
      </p>

      {{-- Success Message --}}
      @if(session('success'))
        <p class="text-green-300 mb-4">{{ session('success') }}</p>
      @endif

      {{-- Error Message --}}
      @error('email')
        <p class="text-red-300 mb-4">{{ $message }}</p>
      @enderror

      <form method="POST" action="{{ route('newsletter.subscribe') }}"
            class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
        @csrf

        <input
    type="email"
    name="email"
    required
    placeholder="Enter your email"
    class="w-full md:flex-1 h-12 px-4 rounded-lg
           bg-white text-gray-900 placeholder-gray-500
           focus:outline-none focus:ring-2 focus:ring-[#f5a623]"
>


        <button
          type="submit"
          class="h-12 px-8 rounded-xl bg-gradient-to-r from-[#f5a623] to-[#e9b949] text-black font-semibold hover:scale-[1.02] transition">
          Subscribe
        </button>
      </form>

    </div>
  </div>
</section>

