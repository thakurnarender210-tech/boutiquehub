<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureActiveSubscription
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Only boutique users need subscription
        if ($user->isBoutique()) {

            if (!$user->hasActiveSubscription()) {
                return redirect()->route('for.boutiques')
                    ->with('error', 'Please purchase a subscription plan');
            }
        }

        return $next($request);
    }
}