<?php

// app/Models/CtaSection.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CtaSection extends Model
{
    protected $fillable = [
        'heading',
        'subheading',
        'primary_text',
        'primary_link',
        'secondary_text',
        'secondary_link',
    ];
}
