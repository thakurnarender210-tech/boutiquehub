<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function boutiques()
    {
        return $this->belongsToMany(Boutique::class);
    }
}

