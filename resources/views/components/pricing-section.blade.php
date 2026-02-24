@php
use App\Models\PricingPlan;

$pricingPlans = $pricingPlans ?? PricingPlan::all();
@endphp

<section id="pricing" class="py-24 bg-[#fffaf4]">
    <div class="container mx-auto px-4">

        <div class="text-center mb-14">
            <h2 class="text-4xl font-bold">
                Simple, Transparent <span class="text-[#8b1c3a]">Pricing</span>
            </h2>
            <p class="text-gray-600 mt-3">
                Choose the plan that works best for your boutique
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto items-stretch">

            @foreach($pricingPlans as $plan)
                <div class="relative bg-white rounded-2xl p-8 shadow-sm
                    {{
                        $plan->is_popular
                            ? 'border-2 border-[#f0b429] shadow-lg scale-105 md:order-2'
                            : ($plan->name === 'Pay Per Lead'
                                ? 'border border-gray-200 md:order-1'
                                : 'border border-gray-200 md:order-3')
                    }}">

                    @if($plan->is_popular)
                        <span class="absolute -top-4 left-1/2 -translate-x-1/2
                            bg-[#f0b429] text-black px-4 py-1 rounded-full text-sm font-semibold">
                            Most Popular
                        </span>
                    @endif

                    <h3 class="text-center text-xl font-semibold mb-4">
                        {{ $plan->name }}
                    </h3>

                    <div class="text-center mb-4">
                        <span class="text-4xl font-bold">{{ $plan->price }}</span>
                        <span class="text-gray-500 text-sm">{{ $plan->duration }}</span>
                    </div>

                    <p class="text-center text-gray-600 mb-6">
                        {{ $plan->subtitle }}
                    </p>

                    <ul class="space-y-3 mb-8">
                        @foreach($plan->features as $feature)
                            <li class="flex items-center gap-3 text-sm">
                                <span class="w-5 h-5 flex items-center justify-center
                                    rounded-full border border-[#f0b429] text-[#f0b429] text-xs">
                                    ✓
                                </span>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <button
                        onclick="window.location='{{ route('stripe.checkout', $plan->id) }}'"
                        class="w-full py-3 rounded-xl font-medium
                        {{ $plan->is_popular
                            ? 'bg-[#f0b429] text-black'
                            : 'border border-[#8b1c3a] text-[#8b1c3a] hover:bg-[#8b1c3a] hover:text-white'
                        }}">
                        Get Started
                    </button>
                </div>
            @endforeach

        </div>
    </div>
</section>
