<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    /* =========================
        STEP 1 – CITY
    ========================== */

    public function step1()
    {
        return view('leads.step-1');
    }

    public function storeStep1(Request $request)
    {
        $request->validate([
            'city' => 'required|string',
        ]);

        session()->put('city', $request->city);

        return redirect()->route('lead.step2');
    }

    /* =========================
        STEP 2 – CATEGORY
    ========================== */

    public function step2()
    {
        if (!session()->has('city')) {
            return redirect()->route('lead.step1');
        }

        return view('leads.step-2');
    }

    public function storeStep2(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
        ]);

        session()->put('category', $request->category);

        return redirect()->route('lead.step3');
    }

    /* =========================
        STEP 3 – BUDGET
    ========================== */

    public function step3()
    {
        if (!session()->has('category')) {
            return redirect()->route('lead.step2');
        }

        return view('leads.step-3');
    }

    public function storeStep3(Request $request)
    {
        $request->validate([
            'budget' => 'required|string',
        ]);

        session()->put('budget', $request->budget);

        return redirect()->route('lead.step4');
    }

    /* =========================
        STEP 4 – CONTACT DETAILS
    ========================== */

    public function step4()
    {
        if (!session()->has('budget')) {
            return redirect()->route('lead.step3');
        }

        return view('leads.step-4');
    }

    public function storeFinal(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|max:20',
            // 'event_date' => 'nullable|date',
        ]);

        Lead::create([
            'city'       => session('city'),
            'category'   => session('category'),
            'budget'     => session('budget'),
            'name'       => $request->name,
            'phone'      => $request->phone,
            // 'event_date' => $request->event_date,
        ]);

        // Clear session after saving
        session()->forget(['city', 'category', 'budget']);

        return redirect()->route('lead.success');
    }

    /* =========================
        SUCCESS PAGE
    ========================== */

    public function success()
    {
        return view('leads.success');
    }
}
