<?php

// database/seeders/ContactInfoSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactInfo;

class ContactInfoSeeder extends Seeder
{
    public function run()
    {
        ContactInfo::insert([
            [
                'type' => 'visit',
                'title' => 'Visit Us',
                'line_one' => '123 Fashion Street',
                'line_two' => 'Ludhiana, Punjab 141001',
                'icon' => 'map-pin',
            ],
            [
                'type' => 'phone',
                'title' => 'Call Us',
                'line_one' => '+91 98765 43210',
                'line_two' => '+91 87654 32109',
                'icon' => 'phone',
            ],
            [
                'type' => 'email',
                'title' => 'Email Us',
                'line_one' => 'hello@boutiquehub.in',
                'line_two' => 'support@boutiquehub.in',
                'icon' => 'mail',
            ],
            [
                'type' => 'hours',
                'title' => 'Working Hours',
                'line_one' => 'Mon - Sat: 10 AM - 7 PM',
                'line_two' => 'Sunday: Closed',
                'icon' => 'clock',
            ],
        ]);
    }
}

