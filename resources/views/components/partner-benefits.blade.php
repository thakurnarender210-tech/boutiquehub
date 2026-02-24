@php
$partnerSection = $partnerSection ?? (object)[
    'title' => 'Why Partner With BoutiqueHub?',
    'subtitle' => 'Grow your boutique with verified leads and premium visibility.'
];

$partnerFeatures = $partnerFeatures ?? [
    (object)[
        'icon' => 'users',
        'title' => 'Genuine Customers',
        'description' => 'Receive inquiries from real customers actively searching for boutiques.'
    ],
    (object)[
        'icon' => 'map-pin',
        'title' => 'Local Leads',
        'description' => 'Get matched with customers in your city and service area.'
    ],
    (object)[
        'icon' => 'star',
        'title' => 'Premium Visibility',
        'description' => 'Showcase your boutique to high-intent buyers.'
    ],
    (object)[
        'icon' => 'trending-up',
        'title' => 'Business Growth',
        'description' => 'Increase bookings and brand recognition.'
    ],
];
@endphp

<section class="py-24 bg-[#faf4f4]">
    <div class="container mx-auto px-6 relative z-10">

        <!-- Heading -->
        <div class="text-center mb-14">
            <h2 class="font-display text-3xl md:text-4xl font-bold text-foreground">
                Why Partner With <span class="text-maroon">BoutiqueHub?</span>
            </h2>

            <p class="text-muted-foreground mt-4">
                Join hundreds of boutiques already growing their business with us
            </p>
        </div>

        <!-- Cards -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @forelse($partnerFeatures as $feature)
                <div
                    class="bg-white rounded-2xl p-8 text-center shadow-card h-full
                           transition-all duration-300
                           hover:-translate-y-1 hover:shadow-xl">

                    <!-- Icon -->
                    <div
                        class="w-14 h-14 mx-auto mb-5 rounded-full
                               bg-[#8f243e24] flex items-center justify-center
                               text-maroon">

                        {!! $feature->icon ?? '' !!}
                    </div>

                    <!-- Title -->
                    <h3 class="font-display text-lg font-semibold mb-2">
                        {{ $feature->title }}
                    </h3>

                    <!-- Description -->
                    <p class="text-muted-foreground text-sm leading-relaxed">
                        {{ $feature->description }}
                    </p>

                </div>
            @empty
                <p class="col-span-4 text-center text-gray-500">
                    No features added yet.
                </p>
            @endforelse

        </div>

    </div>
</section>
