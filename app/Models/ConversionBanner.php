<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversionBanner extends Model
{
    protected $fillable = [
        'heading',
        'subheading',
        'phone',
        'primary_button_text',
        'primary_button_link',
        'secondary_button_text',
        'secondary_button_link',
    ];
}
