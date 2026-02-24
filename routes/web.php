<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripePaymentController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/browse', 'browse')->name('browse');
Route::view('/blog', 'blog')->name('blog');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/for-boutiques', 'for-boutiques')->name('for.boutiques');
Route::view('/lead-form', 'lead-form');
// STEP 1
Route::get('/leads/step-1', fn () => view('leads.step1'))->name('leads.step1');

Route::post('/leads/step-1', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'city' => 'required|string|max:100',
    ]);

    session(['lead.city' => $data['city']]);

    return redirect()->route('leads.step2');
})->name('leads.step1');


// STEP 2
Route::get('/leads/step-2', fn () => view('leads.step2'))->name('leads.step2');

Route::post('/leads/step-2', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'category' => 'required|string|max:100',
    ]);

    session(['lead.category' => $data['category']]);

    return redirect()->route('leads.step3');
})->name('leads.step2');


// STEP 3 (SHOW PAGE)
Route::get('/leads/step-3', fn () => view('leads.step3'))
    ->name('leads.step3');

// STEP 3 (SUBMIT)
Route::post('/leads/step-3', function (\Illuminate\Http\Request $request) {

    $data = $request->validate([
        'budget' => 'required|string|max:100',
    ]);

    session(['lead.budget' => $data['budget']]);

    return redirect()->route('leads.step4');

})->name('leads.step3.store');


// STEP 4  ✅ NEW
Route::get('/leads/step-4', fn () => view('leads.step4'))->name('leads.step4');

Route::post('/leads/step-4', function (\Illuminate\Http\Request $request) {

    $data = $request->validate([
        'name'       => 'required|string|max:100',
        'phone'      => 'required|string|max:20',
        'event_date' => 'nullable|date',
    ]);

    // collect all steps
    $leadData = [
        'city'     => session('lead.city'),
        'category' => session('lead.category'),
        'name'     => $data['name'],
        'phone'    => $data['phone'],
        'event_date' => $data['event_date'] ?? null,
    ];

    session()->forget('lead');

    return redirect()->route('leads.success');

})->name('leads.step4');


// SUCCESS
Route::get('/leads/success', fn () => view('leads.success'))->name('leads.success');

/*
|--------------------------------------------------------------------------
| Stripe Checkout
|--------------------------------------------------------------------------
*/

Route::get('/checkout/{planId}', [StripePaymentController::class, 'checkout'])
    ->name('stripe.checkout');

Route::get('/payment-success', [StripePaymentController::class, 'success'])
    ->name('stripe.success');

Route::get('/payment-cancel', [StripePaymentController::class, 'cancel'])
    ->name('stripe.cancel');

/*
|--------------------------------------------------------------------------
| Authenticated User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::post('/newsletter-subscribe', function (\Illuminate\Http\Request $request) {

    $request->validate([
        'email' => 'required|email'
    ]);

    // 👉 later save to DB or Mailchimp
    // Newsletter::create(['email' => $request->email]);

    return back()->with('success','Subscribed successfully!');

})->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Contact Page + Submit
|--------------------------------------------------------------------------
*/

Route::match(['get','post'], '/contact', function (\Illuminate\Http\Request $request) {

    if ($request->isMethod('post')) {

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        // Example: later save or email
        // Contact::create($data);

        return back()->with('success', 'Message sent successfully!');
    }

    return view('contact');

})->name('contact');

Route::middleware(['auth','subscription'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';