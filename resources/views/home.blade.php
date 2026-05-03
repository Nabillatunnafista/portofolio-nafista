@extends('layouts.app')

@section('title', 'Nafista — Home')

@section('content')

{{-- Admin Login Button (top-right floating) --}}
<a href="{{ route('admin.login') }}"
   style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:200;
          display:inline-flex;align-items:center;gap:0.45rem;
          padding:0.55rem 1rem;background:rgba(9,12,18,0.85);
          border:1px solid rgba(255,255,255,0.1);border-radius:999px;
          font-size:0.72rem;font-family:'Syne',sans-serif;font-weight:700;
          color:#7a8494;backdrop-filter:blur(10px);transition:all 0.25s ease;"
   onmouseover="this.style.color='#f97316';this.style.borderColor='rgba(249,115,22,0.4)'"
   onmouseout="this.style.color='#7a8494';this.style.borderColor='rgba(255,255,255,0.1)'">
    <i class="fa-solid fa-lock" style="font-size:0.65rem"></i> Admin
</a>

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