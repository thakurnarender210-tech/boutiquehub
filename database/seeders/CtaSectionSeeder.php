<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CtaSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    CtaSection::create([
        'heading' => 'Ready to Find Your Perfect Boutique?',
        'subheading' => 'Join thousands of happy customers who found their dream outfits through BoutiqueHub.',
        'primary_text' => 'Get Free Consultation',
        'primary_link' => '/consultation',
        'secondary_text' => 'Browse Boutiques',
        'secondary_link' => '/boutiques',
    ]);
}
}

