@php
$contactInfos = $contactInfos ?? [
    (object)[
        'icon' => 'phone',
        'title' => 'Call Us',
        'line_one' => '+91 98765 43210',
        'line_two' => 'Mon–Sat, 10AM–6PM'
    ],
    (object)[
        'icon' => 'phone',
        'title' => 'WhatsApp',
        'line_one' => '+91 98765 43210',
        'line_two' => 'Chat with us'
    ],
    (object)[
        'icon' => 'mail',
        'title' => 'Email',
        'line_one' => 'hello@boutiquehub.com',
        'line_two' => null
    ],
    (object)[
        'icon' => 'map-pin',
        'title' => 'Location',
        'line_one' => 'Shimla, Himachal Pradesh',
        'line_two' => 'India'
    ],
];
@endphp


<section class="py-12 -mt-2 relative z-10">
    <div class="container mx-auto px-4">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">

            @foreach($contactInfos as $info)
                <div class="rounded-xl border bg-card border-border shadow-card hover:shadow-lg transition-shadow">
                    <div class="p-6 text-center">

                        <!-- Icon -->
                        <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4 text-primary">
                            @switch($info->icon)
                                @case('map-pin')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10z"/><circle cx="12" cy="11" r="3"/></svg>
                                    @break

                                @case('phone')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92V21a1 1 0 0 1-1.09 1A19.86 19.86 0 0 1 3 5.09 1 1 0 0 1 4 4h4.09a1 1 0 0 1 1 .75l1 4.49a1 1 0 0 1-.27.95L8.21 11.79a16 16 0 0 0 6 6l1.6-1.61a1 1 0 0 1 .95-.27l4.49 1a1 1 0 0 1 .75 1z"/></svg>
                                    @break

                                @case('mail')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
                                    @break

                                @case('clock')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                    @break
                            @endswitch
                        </div>

                        <!-- Title -->
                        <h3 class="font-semibold text-foreground mb-2">
                            {{ $info->title }}
                        </h3>

                        <!-- Lines -->
                        <p class="text-muted-foreground text-sm">
                            {{ $info->line_one }}
                        </p>

                        @if(!empty($info->line_two))
                            <p class="text-muted-foreground text-sm">
                                {{ $info->line_two }}
                            </p>
                        @endif

                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>