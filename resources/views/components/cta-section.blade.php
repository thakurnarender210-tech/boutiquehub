<section class="py-20 bg-background">
    <div class="container mx-auto px-4">

        <div class="max-w-3xl mx-auto text-center">
            <h2 class="font-display text-3xl md:text-4xl font-bold text-foreground mb-4">
                {{ $cta->heading ?? 'Ready to Find Your Perfect Boutique?' }}
            </h2>

            <p class="text-muted-foreground text-lg mb-10">
                {{ $cta->subheading ?? 'Join thousands of happy customers who found their dream outfits through BoutiqueHub.' }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <!-- Primary Button -->
                <a href="{{ route('leads.step1') }}"
                   class="inline-flex items-center justify-center h-14 px-10 rounded-xl bg-gold text-black font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] transition">
                    {{ $cta->primary_text ?? 'Get Free Consultation' }}
                </a>

                <!-- Secondary Button -->
                <a href="/boutiques"
   class="inline-flex items-center justify-center h-14 px-10 rounded-xl
          border-2 border-primary text-primary font-semibold
          hover:bg-[oklch(0.44_0.14_11.28)] hover:text-white
          transition-colors duration-300 ease-in-out">
    Browse Boutiques
</a>


            </div>
        </div>

    </div>
</section>
