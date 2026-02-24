<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CoreValue; // ✅ correct import

class CoreValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CoreValue::insert([
            [
                'icon' => 'heart',
                'title' => 'Customer First',
                'description' => 'We prioritize your satisfaction and ensure you find the perfect outfit for every occasion.',
            ],
            [
                'icon' => 'users',
                'title' => 'Community Driven',
                'description' => 'Supporting local boutiques and artisans while connecting them with customers who value their craft.',
            ],
            [
                'icon' => 'target',
                'title' => 'Quality Focused',
                'description' => 'Every boutique in our network is verified and vetted to ensure the highest quality standards.',
            ],
            [
                'icon' => 'shield', // ✅ must match Blade icon switch
                'title' => 'Trust & Transparency',
                'description' => 'Building lasting relationships through honest recommendations and genuine service.',
            ],
        ]);
    }
}
