@extends('layouts.masterlayout')

@section('title')
    Contact Us
@endsection

@section('content')
    {{-- Contact Content --}}
    <section class="contact">
        <h1>Contact Us</h1>
        <p>If you have any questions or inquiries, feel free to reach out to us using the contact form below.</p>

    </section>
@endsection

@php
    $user = 'Dnyaneshwar';
    $alphabet = ['a', 'b', 'c', 'd'];
@endphp

<script>
    // let a = @json($alphabet);
    let a = {{ Js::from($alphabet) }};

    a.forEach(function(alpha) {
        console.log(alpha);
    });
</script>
