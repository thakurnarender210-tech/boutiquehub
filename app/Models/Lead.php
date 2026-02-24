<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'city',
        'category',
        'budget',
        'name',
        'phone',
        'event_date',
    ];
}
