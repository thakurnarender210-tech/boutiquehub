<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Plan;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * STEP 1: Create Razorpay Order
     * URL: /pay/{planSlug}
     */
    public function createOrder($planSlug)
    {
        $plan = Plan::where('slug', $planSlug)->firstOrFail();

        // Pay Per Lead has no upfront payment
        if ($plan->billing_type === 'lead') {
            Subscription::create([
                'boutique_id' => auth()->id(),
                'plan_id'     => $plan->id,
                'starts_at'   => now(),
                'ends_at'     => null,
                'active'      => true,
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Pay Per Lead plan activated!');
        }

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $order = $api->order->create([
            'amount'   => $plan->price * 100, // INR → paise
            'currency' => 'INR',
            'receipt'  => 'plan_'.$plan->id.'_'.time(),
        ]);

        return view('payments.checkout', [
            'plan'  => $plan,
            'order' => $order,
        ]);
    }

    /**
     * STEP 2: Verify Razorpay Payment
     * URL: POST /payment/verify
     */
    public function verify(Request $request)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
            'plan_id'             => 'required|exists:plans,id',
        ]);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        try {
            // 🔐 SECURITY: Verify signature
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('pricing')
                ->with('error', 'Payment verification failed!');
        }

        $plan = Plan::findOrFail($request->plan_id);

        DB::transaction(function () use ($request, $plan) {

            // 💾 Save payment
            Payment::create([
                'boutique_id' => auth()->id(),
                'plan_id'     => $plan->id,
                'gateway'     => 'razorpay',
                'payment_id'  => $request->razorpay_payment_id,
                'amount'      => $plan->price,
                'status'      => 'success',
            ]);

            // ❌ Deactivate old subscriptions
            Subscription::where('boutique_id', auth()->id())
                ->update(['active' => false]);

            // ✅ Activate new subscription
            Subscription::create([
                'boutique_id' => auth()->id(),
                'plan_id'     => $plan->id,
                'starts_at'   => now(),
                'ends_at'     => $plan->billing_type === 'monthly'
                    ? now()->addMonth()
                    : null,
                'active'      => true,
            ]);
        });

        return redirect()->route('dashboard')
            ->with('success', 'Plan activated successfully!');
    }
}
