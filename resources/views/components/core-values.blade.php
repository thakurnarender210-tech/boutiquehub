@php
$coreValues = $coreValues ?? [
    (object)[
        'icon' => '🤝',
        'title' => 'Trust',
        'description' => 'We work only with verified boutiques to ensure reliability.'
    ],
    (object)[
        'icon' => '✨',
        'title' => 'Quality',
        'description' => 'We prioritize premium craftsmanship and design excellence.'
    ],
    (object)[
        'icon' => '⚡',
        'title' => 'Speed',
        'description' => 'Quick connections between customers and boutiques.'
    ],
    (object)[
        'icon' => '💖',
        'title' => 'Customer First',
        'description' => 'Your satisfaction and experience always come first.'
    ],
];
@endphp

<section class="py-24 bg-soft">
    <div class="container mx-auto px-4">

        <!-- Heading -->
        <div class="text-center mb-14">
            <span class="inline-block text-gold font-medium text-sm uppercase tracking-wider mb-3">
                What We Stand For
            </span>
            <h2 class="font-display text-3xl md:text-4xl font-bold text-foreground">
                Our Core Values
            </h2>
        </div>

        <!-- Cards -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @forelse($coreValues as $value)
                <div class="bg-white rounded-2xl p-8 text-center shadow-card">

                    <!-- Icon -->
                    <div class="w-14 h-14 mx-auto mb-5 rounded-full bg-rose-100 flex items-center justify-center text-maroon text-xl">
                        @switch($value->icon)
                            @case('heart') <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg> @break
                            @case('users') <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users text-primary"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg> @break
                            @case('target') <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-target"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M12 12m-5 0a5 5 0 1 0 10 0a5 5 0 1 0 -10 0" /><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /></svg> @break
                            @case('shield') <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award text-primary"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg> @break
                            @default ⭐
                        @endswitch
                    </div>

                    <!-- Title -->
                    <h3 class="font-display text-lg font-semibold text-foreground mb-2">
                        {{ $value->title }}
                    </h3>

                    <!-- Description -->
                    <p class="text-muted-foreground text-sm leading-relaxed">
                        {{ $value->description }}
                    </p>

                </div>
            @empty
                <p class="col-span-4 text-center text-muted-foreground">
                    No core values found.
                </p>
            @endforelse

        </div>
    </div>
</section>
