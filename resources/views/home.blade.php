@extends('layouts.app')

@section('title', 'Nafista — Home')

@section('content')

<section class="hero-section">
    <div class="hero-container">

        <div class="hero-photo-wrap" data-animate="fade-left">
            <div class="photo-frame">
                <img src="{{ asset('images/fista1.jpg') }}" alt="Foto Nafista" class="hero-photo">
            </div>
        </div>

        <div class="hero-text" data-animate="fade-right">
            <p class="hero-eyebrow">👋 Welcome to my portfolio</p>
            <h1 class="hero-headline">Hallo!</h1>
            <p class="hero-sub">
                Saya <strong>Nafista</strong>. Seorang Junior Developer yang fokus menciptakan
                produk digital fungsional dengan pengalaman pengguna yang optimal dan <em>aesthetic</em>.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('contact') }}" class="btn-primary">
                    <i class="fa-solid fa-paper-plane"></i> Contact Me
                </a>
                <a href="{{ route('about') }}" class="btn-ghost">
                    About Me <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="hero-socials">
                <a href="{{ $profile['instagram'] }}" target="_blank" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="{{ $profile['github'] }}" target="_blank" aria-label="GitHub">
                    <i class="fa-brands fa-github"></i>
                </a>
                <a href="mailto:{{ $profile['email'] }}" aria-label="Email">
                    <i class="fa-solid fa-envelope"></i>
                </a>
            </div>
        </div>

    </div>
</section>

@endsection