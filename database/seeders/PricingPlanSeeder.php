<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingPlan;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        PricingPlan::truncate();

        PricingPlan::create([
            'name' => 'Basic Plan',
            'price' => '₹499',
            'duration' => '/month',
            'stripe_price_id' => 'price_1T3YANELPhl2cc5GLILZsDLQ',
            'subtitle' => 'Pay only for genuine customer inquiries',
            'features' => [
                'Location-based leads',
                'Category-specific matching',
                'WhatsApp notifications',
                'Lead contact details',
            ],
            'is_popular' => false,
        ]);

        PricingPlan::create([
            'name' => 'Premium Plan',
            'price' => '₹2,499',
            'duration' => '/month',
            'stripe_price_id' => 'price_1T3ZDnELPhl2cc5GSdAaBlYX',
            'subtitle' => 'Unlimited leads for growing boutiques',
            'features' => [
                'Unlimited leads',
                'Priority listing',
                'Featured badge',
                'Analytics dashboard',
                'Dedicated support',
            ],
            'is_popular' => true,
        ]);

        PricingPlan::create([
            'name' => 'Pro Plan',
            'price' => '₹999',
            'duration' => '/month',
            'stripe_price_id' => 'price_1T3ZCdELPhl2cc5GFzNpPtFn',
            'subtitle' => 'Perfect for getting started',
            'features' => [
                'Up to 20 leads/month',
                'Standard listing',
                'WhatsApp notifications',
                'Basic analytics',
            ],
            'is_popular' => false,
        ]);
    }
}
