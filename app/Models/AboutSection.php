<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $fillable = [
        'subtitle',
        'title',
        'description',
    ];
}
\App\Models\AboutSection::create([
  'subtitle' => 'Our Story',
  'title' => 'Connecting Fashion Lovers with Local Artisans',
  'description' => 'BoutiqueHub was born from a simple idea: make it easier for people to discover the amazing boutiques in their own cities. We bridge the gap between traditional craftsmanship and modern convenience.'
]);
