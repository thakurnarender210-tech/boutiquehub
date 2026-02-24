@php
$mission = $mission ?? (object)[
    'subtitle' => 'Our Mission',
    'title' => 'Empowering Boutique Discovery',
    'description' => 'Our mission is to connect customers with trusted boutiques.',
    'points' => [
        'Connect customers with verified boutiques',
        'Make boutique discovery simple',
        'Support local boutiques',
        'Build trust and transparency'
    ],
    'image' => asset('images/about-mission.jpg'),
    'badge_title' => '10K+',
    'badge_text' => 'Happy Customers'
];

$vision = $vision ?? (object)[
    'subtitle' => 'Our Vision',
    'title' => 'India’s Largest Boutique Platform',
    'description' => 'We envision a future where every boutique is discoverable.',
    'points' => [
        'Nationwide boutique discovery',
        'Trusted by customers',
        'Empowering boutiques',
        'Digital growth'
    ],
    'image' => asset('images/about-vision.jpg'),
    'badge_title' => '500+',
    'badge_text' => 'Verified Boutiques'
];
@endphp

<section class="border-t border-maroon/30 py-16 bg-white">
  <div class="container mx-auto px-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-10 text-center">

      <!-- Item 1 -->
      <div>
        <div class="font-display text-3xl md:text-4xl font-bold text-gold">
          500+
        </div>
        <p class="mt-2 text-sm text-muted-foreground">
          Partner Boutiques
        </p>
      </div>

      <!-- Item 2 -->
      <div>
        <div class="font-display text-3xl md:text-4xl font-bold text-gold">
          20+
        </div>
        <p class="mt-2 text-sm text-muted-foreground">
          Cities Covered
        </p>
      </div>

      <!-- Item 3 -->
      <div>
        <div class="font-display text-3xl md:text-4xl font-bold text-gold">
          10,000+
        </div>
        <p class="mt-2 text-sm text-muted-foreground">
          Happy Customers
        </p>
      </div>

      <!-- Item 4 -->
      <div>
        <div class="font-display text-3xl md:text-4xl font-bold text-gold">
          50,000+
        </div>
        <p class="mt-2 text-sm text-muted-foreground">
          Leads Generated
        </p>
      </div>

    </div>
  </div>
</section>

<section class="py-20">
  <div class="container mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-12 items-center">

      <!-- LEFT CONTENT -->
      <div>
        <span class="inline-block text-gold font-medium text-sm uppercase tracking-wider mb-3">
          {{ $mission->subtitle }}
        </span>

        <h2 class="font-display text-3xl md:text-4xl font-bold text-foreground mb-6">
          {{ $mission->title }}
        </h2>

        <p class="text-muted-foreground text-lg leading-relaxed mb-6">
          {{ $mission->description }}
        </p>

        <ul class="space-y-4">
          @foreach ($mission->points ?? [] as $point)
            <li class="flex items-center gap-3 text-foreground">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                   viewBox="0 0 24 24" fill="none" stroke="currentColor"
                   stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                   class="lucide lucide-circle-check-big text-gold flex-shrink-0">
                <path d="M21.801 10A10 10 0 1 1 17 3.335"></path>
                <path d="m9 11 3 3L22 4"></path>
              </svg>
              {{ $point }}
            </li>
          @endforeach
        </ul>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="relative">
        <img 
            src="{{ $mission->image ?? asset('images/about-mission.jpg') }}"
            alt="Mission Image"
            class="rounded-2xl shadow-card">

        <div class="absolute -bottom-6 -left-6 bg-gold rounded-2xl p-6 shadow-glow">
          <div class="font-display text-3xl font-bold text-foreground">
            {{ $mission->badge_title ?? '10K+' }}
          </div>
          <div class="text-sm text-foreground/80">
            {{ $mission->badge_text ?? 'Happy Customers' }}
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
