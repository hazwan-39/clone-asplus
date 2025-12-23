@extends('layouts.user')
@section('content')
<div class="container text-center">
    <div class="logo">
        <img class="mx-auto h-24 w-auto" src="{{ asset('logo/logo.png') }}" alt="Your Company">
    </div>
    <div class="message text-xl">
        We are almost ready to launch. Please check back soon!
    </div>

    <div class="social">
        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
    </div>
</div>
@endsection
