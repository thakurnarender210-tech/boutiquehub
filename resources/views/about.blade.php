@extends('layouts.app')

@section('content')
    @include('components.about-hero')
    @include('components.about-story')
    @include('components.core-values')
    @include('components.cta-section')

    @include('components.footer')
@endsection
