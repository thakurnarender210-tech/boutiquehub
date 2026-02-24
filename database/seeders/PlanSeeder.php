<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'price' => 499,
                'billing_type' => 'monthly',
                'lead_limit' => null,
            ],
            [
                'name' => 'Pro Plan',
                'slug' => 'pro',
                'price' => 999,
                'billing_type' => 'monthly',
                'lead_limit' => null,
            ],
            [
                'name' => 'Premium Plan',
                'slug' => 'premium',
                'price' => 2499,
                'billing_type' => 'monthly',
                'lead_limit' => null,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']], // unique key
                [
                    'name' => $plan['name'],
                    'price' => $plan['price'],
                    'billing_type' => $plan['billing_type'],
                    'lead_limit' => $plan['lead_limit'],
                ]
            );
        }
    }
}