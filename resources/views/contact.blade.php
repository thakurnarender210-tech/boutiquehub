@extends('layouts.app')

@section('content')

    {{-- HERO MUST BE FIRST --}}
    @include('components.contact-hero')

    {{-- Contact Info Cards --}}
    @include('components.contact-main')

    {{-- Contact Form + WhatsApp --}}
    @include('components.contact-form')

    @include('components.footer')

@endsection
