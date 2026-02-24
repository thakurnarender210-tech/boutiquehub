<?php

// app/Models/ContactInfo.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    protected $fillable = [
        'type',
        'title',
        'line_one',
        'line_two',
        'icon',
    ];
}
