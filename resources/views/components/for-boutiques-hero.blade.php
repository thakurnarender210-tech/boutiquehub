@php
$hero = $hero ?? (object)[
    'title' => 'Grow Your Boutique Business',
    'subtitle' => 'Join BoutiqueHub and connect with genuine customers in your city.',
    'button_text' => 'Get Started',
    'button_link' => route('contact'),
    'background_image' => 'images/hero-boutique.jpg'
];

$bgImage = $hero->background_image
    ? asset($hero->background_image)
    : asset('images/hero-boutique.jpg');
@endphp

<section
    class="relative min-h-[25vh] flex items-center bg-cover bg-center pt-32 pb-20"
    style="background-image: url('{{ $bgImage }}')"
>
    <!-- Overlay -->
    <div class="absolute inset-0 bg-[#7a1d32]/90"></div>

    <div class="relative z-10 container mx-auto px-6">
        <div class="max-w-2xl text-white">

            <!-- Badge -->
            <span class="inline-block mb-4 px-4 py-1 rounded-full bg-white/10 text-sm">
                {{ $hero?->badge_text ?? '✨ Partner with BoutiqueHub' }}
            </span>

            <!-- Heading -->
            <h1 class="font-display text-4xl md:text-5xl font-bold mb-6">
                {{ $hero?->heading_main ?? 'Grow Your' }}
                <span class="text-gold">
                    {{ $hero?->heading_highlight ?? 'Boutique Business' }}
                </span>
            </h1>

            <!-- Description -->
            <p class="text-white/90 text-lg mb-8">
                {{ $hero?->description ?? 'Get verified leads from customers looking for bridal wear, designer suits, and custom tailoring in your city.' }}
            </p>

            <!-- Buttons -->
            <div class="flex flex-wrap gap-4">
                <a href="{{ $hero?->primary_button_link ?? 'for-boutiques#pricing' }}"
                   class="inline-flex items-center gap-2 px-6 h-14 bg-white text-maroon rounded-xl font-semibold hover:bg-white/90 transition">
                    {{ $hero?->primary_button_text ?? 'View Pricing Plans' }} →
                </a>

                <a href="{{ $hero?->secondary_button_link ?? 'tel:+919876543210' }}"
                   class="inline-flex items-center gap-2 px-6 h-14 border border-white/50 text-white rounded-xl hover:bg-white/10 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-phone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" /></svg>
                     {{ $hero?->secondary_button_text ?? 'Call Us Now' }}
                </a>
            </div>

        </div>
    </div>
</section>
