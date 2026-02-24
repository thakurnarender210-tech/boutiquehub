<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\PricingPlan;
use App\Models\Subscription;

class StripePaymentController extends Controller
{
    public function checkout($planId)
    {
        $plan = PricingPlan::findOrFail($planId);

        Stripe::setApiKey(config('services.stripe.secret'));

        // ✅ store plan id in session for success step
        session(['stripe_plan_id' => $plan->id]);

        $session = Session::create([
            'mode' => 'subscription',
            'success_url' => route('stripe.success'),
            'cancel_url' => route('stripe.cancel'),
            'line_items' => [[
                'price' => $plan->stripe_price_id,
                'quantity' => 1,
            ]],
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $planId = session('stripe_plan_id');

        if (!$planId) {
            return redirect()->route('dashboard')
                ->with('error', 'Plan not found');
        }

        $plan = PricingPlan::findOrFail($planId);

        // ✅ create subscription using YOUR DB columns
        Subscription::create([
            'user_id'   => $user->id,
            'plan_id'   => $plan->id,
            'starts_at' => now(),
            'ends_at'   => now()->addMonth(),
            'active'    => 1,
        ]);

        // clear session
        session()->forget('stripe_plan_id');

        return view('payment.success');
    }

    public function cancel()
    {
        return view('payment.cancel');
    }
}