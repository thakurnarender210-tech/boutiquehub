<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForBoutiqueHero extends Model
{
    protected $fillable = [
        'badge_text',
        'heading_main',
        'heading_highlight',
        'description',
        'primary_button_text',
        'primary_button_link',
        'secondary_button_text',
        'secondary_button_link',
        'background_image',
    ];
}

