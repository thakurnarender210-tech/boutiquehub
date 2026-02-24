@extends('layouts.app')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center text-center">
    <div>
        <h1 class="text-4xl font-bold text-green-600 mb-4">🎉 Thank You!</h1>
        <p class="text-gray-600 mb-6">
            Your request has been submitted successfully.  
            Our partner boutiques will contact you shortly.
        </p>
        <a href="{{ route('home') }}"
           class="bg-rose-600 text-white px-6 py-3 rounded-lg">
            Back to Home
        </a>
    </div>
</div>
@endsection
