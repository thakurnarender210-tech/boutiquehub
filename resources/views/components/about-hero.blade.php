<section class="pt-23 pb-10 md:pt-18 md:pb-18 bg-gradient-hero relative overflow-hidden">
  
  <div class="absolute inset-0 pattern-indian opacity-20"></div>

  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-3xl mx-auto text-center">

      <span class="inline-block text-gold font-medium text-sm uppercase tracking-wider mb-4">
        {{ $about->subtitle ?? 'About BoutiqueHub' }}
      </span>

      <h1 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
        {{ $about->title ?? 'Discover Trusted Boutiques Near You' }}
      </h1>

      <p class="text-white/80 text-lg md:text-xl leading-relaxed">
        {{ $about->description ?? 'We connect brides and fashion lovers with verified boutiques across India.' }}
      </p>

    </div>
  </div>
</section>

