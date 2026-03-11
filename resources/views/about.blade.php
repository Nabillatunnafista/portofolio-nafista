@extends('layouts.app')

@section('title', 'About — Nafista')

@section('content')

<section class="about-section">
    <div class="about-container">

        <div class="about-header" data-animate="fade-up">
            <span class="section-tag">About Me</span>
            <h1 class="about-headline">Halo! Saya<br><span class="highlight">Nabillatun Nafista.</span></h1>
        </div>

        <div class="about-body" data-animate="fade-up">

            <p class="about-text">
                Saya adalah seorang <strong>Junior Developer</strong> dan mahasiswa Teknik Informatika dari
                <strong>Politeknik Elektronika Negeri Surabaya (PENS)</strong>. Saya memiliki antusiasme besar
                dalam membangun solusi digital yang tidak hanya fungsional, tetapi juga memberikan pengalaman
                pengguna yang baik.
            </p>
            <p class="about-text">
                Sebagai seorang pengembang di level awal, saya fokus pada <strong>adaptabilitas</strong>.
                Saya tidak membatasi diri pada satu sisi teknologi saja; bagi saya, yang terpenting adalah
                bagaimana menggunakan alat yang tepat untuk menyelesaikan masalah yang ada.
            </p>

            <div class="about-info-grid">
                <div class="info-card">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <p class="info-label">Lokasi</p>
                        <p class="info-value">{{ $profile['location'] }}</p>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <div>
                        <p class="info-label">Program Studi</p>
                        <p class="info-value">{{ $profile['title'] }}</p>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fa-solid fa-building-columns"></i>
                    <div>
                        <p class="info-label">Institusi</p>
                        <p class="info-value">PENS</p>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fa-solid fa-code"></i>
                    <div>
                        <p class="info-label">Status</p>
                        <p class="info-value">Open to Opportunities</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('contact') }}" class="btn-primary mt-inline">
                <i class="fa-solid fa-paper-plane"></i> Hubungi Saya
            </a>

        </div>

    </div>
</section>

@endsection