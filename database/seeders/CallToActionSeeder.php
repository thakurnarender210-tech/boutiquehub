<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CallToAction;

class CallToActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Optional: clear old data
        CallToAction::truncate();

        CallToAction::create([
            'heading' => 'Ready to Grow Your Business?',
            'subheading' => 'Join hundreds of successful boutiques on our platform. Start receiving quality leads today.',
            'phone' => '+91 98765 43210',
            'primary_button_text' => 'Call: +91 98765 43210',
            'primary_button_link' => 'tel:+919876543210',
            'secondary_button_text' => 'Learn More',
            'secondary_button_link' => '/for-boutiques',
        ]);
    }
}
