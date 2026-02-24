<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    protected $fillable = [
        'name',
        'price',
        'duration',
        'subtitle',
        'features',
        'is_popular',
        'stripe_price_id',
    ];

    protected $casts = [
        'features' => 'array',
        'is_popular' => 'boolean',
    ];

    /**
     * Stripe expects amount in paisa (integer)
     * Example: ₹499 -> 49900
     */
    public function getStripeAmountAttribute()
    {
        return (int) preg_replace('/[^0-9]/', '', $this->price) * 100;
    }
}