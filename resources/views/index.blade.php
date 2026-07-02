@extends('layouts.masterlayout')

@section('title')
    Home
@endsection

@push('styles')
    <link rel="stylesheet" href="css/bootstrap.min.css">
@endpush

@prepend('styles')
    <style>
        .hero {
            background-color: #d5ffff;
        }
    </style>
@endprepend

@section('content')
    {{-- Hero / Main Content --}}
    <section class="hero">
        <h1>Welcome to Laravel</h1>
        <p>You have successfully set up your Laravel project. Start building something amazing!</p>
        <a href="#">Get Started</a>
    </section>
@endsection
