<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionSection extends Model
{
    protected $fillable = [
        'subtitle',
        'title',
        'description',
        'points',
        'image',
        'badge_title',
        'badge_text',
    ];

    protected $casts = [
        'points' => 'array',
    ];
}
\App\Models\MissionSection::create([
  'subtitle' => 'Our Mission',
  'title' => 'Empowering Local Fashion Businesses',
  'description' => 'We believe every local boutique deserves to be discovered. Our mission is to connect customers with authentic, quality boutiques while helping small businesses thrive in the digital age.',
  'points' => [
    'Free consultation for customers',
    'Verified and quality-checked boutiques',
    'Local artisan support',
    'Seamless connection via WhatsApp',
  ],
  'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=400&fit=crop',
  'badge_title' => '5+',
  'badge_text' => 'Years of Trust',
]);

