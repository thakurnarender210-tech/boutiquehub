<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForBoutiqueHeroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use App\Models\ForBoutiqueHero;
    public function run()
    {
        ForBoutiqueHero::create([
            'badge_text' => '✨ Partner with BoutiqueHub',
            'heading_main' => 'Grow Your',
            'heading_highlight' => 'Boutique Business',
            'description' => 'Get verified leads from customers looking for bridal wear, designer suits, and custom tailoring in your city. Pay only for genuine inquiries.',
            'primary_button_text' => 'View Pricing Plans',
            'primary_button_link' => '/pricing',
            'secondary_button_text' => 'Call Us Now',
            'secondary_button_link' => 'tel:+919876543210',
            'background_image' => 'images/hero-boutique.jpg',
        ]);
    }
}
