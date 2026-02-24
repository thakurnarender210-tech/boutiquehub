<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PartnerFeature; // ✅ THIS IS CORRECT

class PartnerFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PartnerFeature::insert([
            [
                'icon' => 'users',
                'title' => 'Genuine Customer Leads',
                'description' => 'Connect with customers actively looking for boutiques in your area.',
            ],
            [
                'icon' => 'map-pin',
                'title' => 'Location-Based Matching',
                'description' => 'Get leads from customers in your city and nearby areas.',
            ],
            [
                'icon' => 'trending-up',
                'title' => 'Grow Your Business',
                'description' => 'Increase footfall and sales with targeted lead generation.',
            ],
            [
                'icon' => 'star',
                'title' => 'Build Your Reputation',
                'description' => 'Collect reviews and ratings to stand out from competition.',
            ],
        ]);
    }
}
