@extends('layouts.app')

@section('content')
<main class="pt-24 pb-20">
<div class="container mx-auto px-4">
<div class="max-w-2xl mx-auto">

{{-- Header --}}
<div class="text-center mb-10">
    <div class="inline-flex items-center gap-2 bg-rose-100 text-rose-600 rounded-full px-4 py-2 mb-4">
        ✨ <span class="text-sm font-medium">Free Consultation</span>
    </div>
    <h1 class="text-3xl md:text-4xl font-bold mb-4">
        Get Your <span class="text-rose-600">Perfect Match</span>
    </h1>
    <p class="text-gray-500">Fill in your requirements and get connected with the best boutiques</p>
</div>

{{-- Steps --}}
<div class="flex justify-center gap-2 mb-10">
@for($i=1;$i<=3;$i++)
<div class="flex items-center">
    <div class="w-10 h-10 rounded-full bg-yellow-400 text-white flex items-center justify-center">✔</div>
    <div class="w-12 md:w-20 h-1 bg-yellow-400 mx-2"></div>
</div>
@endfor
<div class="w-10 h-10 rounded-full bg-rose-600 text-white flex items-center justify-center">4</div>
</div>

{{-- Card --}}
<div class="bg-white rounded-xl shadow-lg">
<div class="p-6 md:p-8">

<form method="POST" action="{{ route('leads.step4') }}">
@csrf

{{-- Title --}}
<div class="flex items-center gap-3 mb-6">
    <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg></div>
    <div>
        <h2 class="text-xl font-semibold">Your Contact Details</h2>
        <p class="text-sm text-gray-500">Boutiques will reach out to you directly</p>
    </div>
</div>

{{-- Name --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-2">Your Name *</label>
    <input type="text" name="name" required
        class="w-full h-12 border-2 rounded-lg px-4 focus:border-rose-500"
        placeholder="Enter your name">
</div>

{{-- Phone --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-2">WhatsApp / Phone Number *</label>
    <input type="tel" name="phone" required
        class="w-full h-12 border-2 rounded-lg px-4 focus:border-rose-500"
        placeholder="+91 98765 43210">
</div>

{{-- Event Date --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-2">Event Date (Optional)</label>
    <input type="date" name="event_date"
        class="w-full h-12 border-2 rounded-lg px-4 focus:border-rose-500">
</div>

{{-- Note --}}
<div class="bg-rose-50 rounded-lg p-4 text-sm mb-6">
    By submitting, you agree to receive calls and WhatsApp messages from our partner boutiques.
</div>

{{-- Footer --}}
<div class="flex items-center justify-between border-t pt-6">
    <a href="{{ route('leads.step3') }}" class="px-6 py-2 rounded-lg hover:bg-gray-100">← Back</a>

    <button type="submit"
        class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-xl font-semibold flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-message-circle"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 20l1.3 -3.9c-2.324 -3.437 -1.426 -7.872 2.1 -10.374c3.526 -2.501 8.59 -2.296 11.845 .48c3.255 2.777 3.695 7.266 1.029 10.501c-2.666 3.235 -7.615 4.215 -11.574 2.293l-4.7 1" /></svg> Submit & Get Connected
    </button>
</div>

</form>
</div>
</div>

{{-- Trust --}}
<div class="flex flex-wrap justify-center gap-6 mt-10 text-gray-500 text-sm">
                <span class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> 100% Free</span>
                <span class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> No Spam Calls</span>
                <span class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> Verified Boutiques</span>
            </div>

        </div>
    </div>
</main>
@include('components.footer')
@endsection
