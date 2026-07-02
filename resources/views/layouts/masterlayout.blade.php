<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel-@yield('title', 'App') </title>


    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')

</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar">
        <a href="/" class="logo">{{ config('app.name', 'MyApp') }}</a>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>

    </nav>

    @yield('content')

    {{-- Footer --}}
    <footer>
        <h1>Footer</h1>
    </footer>



</body>

</html>
