@extends('layouts.app')

@section('content')

    {{-- Hero Section --}}
    @include('components.for-boutiques-hero')

    {{-- Partner Benefits --}}
    @include('components.partner-benefits')

    {{-- Pricing Section --}}
    @include('components.pricing-section')

    {{-- Conversion Banner --}}
    @include('components.conversion-banner')

    {{-- Footer --}}
    @include('components.footer')

@endsection
