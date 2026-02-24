@php
$banner = $banner ?? (object)[
    'heading' => 'Start Getting Boutique Leads Today',
    'subheading' => 'Join BoutiqueHub and connect with genuine customers in your city.',
    'primary_button_text' => 'Get Started',
    'primary_button_link' => route('contact'),
    'secondary_button_text' => 'View Pricing',
    'secondary_button_link' => route('for.boutiques')
];
@endphp


@if($banner)
<section class="py-24 bg-gradient-to-r from-[#7a1d32] via-[#8b1c3a] to-[#7a1d32]">
    <div class="container mx-auto px-6">
        <div class="max-w-3xl mx-auto text-center text-white">

            <!-- Heading -->
            <h2 class="font-display text-3xl md:text-4xl font-bold mb-6">
                {{ $banner->heading ?? '' }}
            </h2>

            <!-- Subheading -->
            <p class="text-white/80 text-lg mb-10">
                {{ $banner->subheading ?? '' }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">

                <!-- Primary Button -->
                @if(!empty($banner->primary_button_link) && !empty($banner->primary_button_text))
                <a href="{{ $banner->primary_button_link }}"
                   class="inline-flex items-center justify-center gap-2
                          h-14 px-10 rounded-xl
                          bg-[#fff4e6] text-[#7a1d32]
                          font-semibold shadow-lg
                          hover:shadow-xl hover:scale-[1.02]
                          transition-all duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                    </svg>

                    {{ $banner->primary_button_text }}
                </a>
                @endif

                <!-- Secondary Button -->
                @if(!empty($banner->secondary_button_link) && !empty($banner->secondary_button_text))
                <a href="{{ $banner->secondary_button_link }}"
                   class="inline-flex items-center justify-center
                          h-14 px-10 rounded-xl
                          border-2 border-white/40
                          text-white
                          hover:bg-white/10
                          transition-all duration-300">
                    {{ $banner->secondary_button_text }}
                </a>
                @endif

            </div>

        </div>
    </div>
</section>
@endif