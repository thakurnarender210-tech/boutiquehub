<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Subscription;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ✅ allow role mass assign
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Role
    |--------------------------------------------------------------------------
    */

    public function isBoutique(): bool
    {
        return $this->role === 'boutique';
    }

    /*
    |--------------------------------------------------------------------------
    | Subscriptions
    |--------------------------------------------------------------------------
    */

    // All subscriptions
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // Active subscription
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('active', 1)
            ->where('ends_at', '>', now());
    }

    // Boolean check
    public function hasActiveSubscription(): bool
    {
        return $this->activeSubscription()->exists();
    }
}