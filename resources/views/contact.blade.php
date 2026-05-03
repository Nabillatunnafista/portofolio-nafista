@extends('layouts.app')

@section('title', 'Contact — Nafista')

@section('content')

<section class="contact-section">
    <div class="contact-container">

        <div class="contact-header" data-animate="fade-up">
            <span class="section-tag">Contact</span>
            <h1 class="contact-headline">Hubungi <span class="highlight">Saya</span></h1>
            <p class="contact-intro">Punya ide, pertanyaan, atau tawaran kerja sama? Saya selalu terbuka untuk berdiskusi kepada anda!</p>
        </div>

        <div class="contact-body">

            <div class="contact-links" data-animate="fade-left">
                <p class="links-label">Temukan saya di sini</p>

                <a href="mailto:{{ $profile['email'] }}" class="contact-link-card">
                    <div class="link-icon email-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="link-info">
                        <span class="link-platform">Email</span>
                        <span class="link-handle">{{ $profile['email'] }}</span>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square link-arrow"></i>
                </a>

                <a href="{{ $profile['instagram'] }}" target="_blank" class="contact-link-card">
                    <div class="link-icon ig-icon"><i class="fa-brands fa-instagram"></i></div>
                    <div class="link-info">
                        <span class="link-platform">Instagram</span>
                        <span class="link-handle">@_nnnfta</span>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square link-arrow"></i>
                </a>

                <a href="{{ $profile['github'] }}" target="_blank" class="contact-link-card">
                    <div class="link-icon gh-icon"><i class="fa-brands fa-github"></i></div>
                    <div class="link-info">
                        <span class="link-platform">GitHub</span>
                        <span class="link-handle">Nabillatunnafista</span>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square link-arrow"></i>
                </a>
            </div>

            <div class="contact-form-wrap" data-animate="fade-right">
                <div class="form-card">
                    <div class="form-card-header">
                        <h2>Mulai Diskusi Baru</h2>
                        <p>Isi form di bawah dan saya akan membalas secepatnya.</p>
                    </div>

                    <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                        @csrf

                        @if(session('success'))
                            <div class="alert-success">
                                <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Masukkan nama lengkap Anda" required>
                            @error('name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="email@contoh.com" required>
                            @error('email')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="subject">
                                Subjek <span class="label-note">Opsional</span>
                            </label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                   placeholder="Topik pesan Anda">
                        </div>

                        <div class="form-group">
                            <label for="message">Pesan Anda</label>
                            <textarea id="message" name="message" rows="5"
                                      placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
                            @error('message')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Pesan Sekarang
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection