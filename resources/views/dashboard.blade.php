@extends('layouts.app')

@section('content')
<div class="pt-24 max-w-7xl mx-auto px-4">

    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    @php
        $sub = auth()->user()->activeSubscription;
    @endphp

    {{-- Subscription Status --}}
    @if($sub && $sub->ends_at)
        @php
            $expiry = \Carbon\Carbon::parse($sub->ends_at);
            $days = max(0, now()->diffInDays($expiry, false));
        @endphp

        <div class="bg-green-50 border border-green-200 p-6 rounded-xl shadow mb-6">
            <h2 class="text-lg font-semibold text-green-800 mb-2">
                Active Subscription
            </h2>

            <p class="text-green-700">
                Plan:
                <strong>{{ $sub->plan?->name ?? 'Plan' }}</strong>
            </p>

            <p class="text-green-700">
                Expires on:
                <strong>{{ $expiry->format('d M Y') }}</strong>
            </p>

            <p class="text-green-700">
                Remaining:
                <strong>{{ $days }} days</strong>
            </p>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-xl shadow mb-6">
            <h2 class="text-lg font-semibold text-yellow-800 mb-2">
                No Active Subscription
            </h2>

            <p class="text-yellow-700 mb-4">
                You don’t have an active plan yet.
            </p>

            <a href="{{ route('for.boutiques') }}"
               class="inline-flex items-center px-5 py-2 bg-[#8b1c3a] text-white rounded-lg hover:bg-[#74152f] transition">
                View Plans
            </a>
        </div>
    @endif


    {{-- Welcome Card --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-700">
            Welcome back, <strong>{{ auth()->user()->name }}</strong> 👋
        </p>
    </div>

</div>
@endsection