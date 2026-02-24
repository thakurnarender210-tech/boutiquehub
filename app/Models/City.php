<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public function boutiques()
    {
        return $this->hasMany(Boutique::class);
    }
}
