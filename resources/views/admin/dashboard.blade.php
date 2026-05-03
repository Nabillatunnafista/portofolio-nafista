@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Selamat datang! Kelola konten portofolio Anda di sini.</p>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            <p class="stat-label">Pendidikan</p>
            <p class="stat-value">{{ $stats['educations'] }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-code"></i></div>
        <div>
            <p class="stat-label">Keahlian</p>
            <p class="stat-value">{{ $stats['skills'] }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-diagram-project"></i></div>
        <div>
            <p class="stat-label">Proyek</p>
            <p class="stat-value">{{ $stats['projects'] }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-envelope"></i></div>
        <div>
            <p class="stat-label">Pesan Masuk</p>
            <p class="stat-value">{{ $stats['messages'] }}</p>
        </div>
    </div>
</div>

{{-- PROFILE SUMMARY + RECENT MESSAGES --}}
<div style="display:grid;grid-template-columns:1fr 1.5fr;gap:1.5rem;align-items:start">

    {{-- Profile Card --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-user-circle" style="color:var(--orange)"></i> Profil Aktif</h2>
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-sm btn-ghost">Edit</a>
        </div>
        <div class="card-body" style="text-align:center">
            @if($profile)
                <div style="width:80px;height:80px;border-radius:50%;overflow:hidden;margin:0 auto 1rem;border:3px solid var(--border)">
                    <img src="{{ asset('storage/' . $profile->photo) }}" style="width:100%;height:100%;object-fit:cover" onerror="this.src='{{ asset('images/fista1.jpg') }}'">
                </div>
                <p style="font-family:var(--fhead);font-size:1rem;font-weight:700">{{ $profile->name }}</p>
                <p style="font-size:0.82rem;color:var(--muted);margin-top:0.2rem">{{ $profile->title }}</p>
                <p style="font-size:0.8rem;color:var(--gray);margin-top:0.5rem"><i class="fa-solid fa-location-dot" style="color:var(--orange)"></i> {{ $profile->location }}</p>
            @else
                <p style="color:var(--muted);font-size:0.85rem">Profil belum diisi. <a href="{{ route('admin.profile.edit') }}" style="color:var(--orange)">Isi sekarang →</a></p>
            @endif
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-inbox" style="color:var(--orange)"></i> Pesan Terbaru</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr>
                        <td>{{ $msg->name }}</td>
                        <td style="color:var(--gray)">{{ $msg->email }}</td>
                        <td style="color:var(--muted);font-size:0.78rem">{{ $msg->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="color:var(--muted);text-align:center">Belum ada pesan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- API INFO --}}
<div class="card" style="margin-top:1.5rem">
    <div class="card-header">
        <h2><i class="fa-solid fa-plug" style="color:var(--orange)"></i> API Endpoint untuk Flutter</h2>
    </div>
    <div class="card-body">
        <p style="font-size:0.82rem;color:var(--gray);margin-bottom:1rem">Endpoint ini digunakan oleh aplikasi Flutter untuk mengambil data secara real-time.</p>
        <div style="display:flex;flex-direction:column;gap:0.6rem">
            @foreach([
                ['GET', '/api/portfolio', 'Semua data (profil + about)'],
                ['GET', '/api/profile',   'Data profil saja'],
                ['GET', '/api/about',     'Pendidikan, keahlian, proyek'],
            ] as [$method, $path, $desc])
            <div style="display:flex;align-items:center;gap:0.75rem;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:0.65rem 1rem;font-size:0.83rem">
                <span style="background:var(--orange2);color:var(--orange);padding:0.2rem 0.6rem;border-radius:6px;font-weight:700;font-size:0.7rem;flex-shrink:0">{{ $method }}</span>
                <code style="color:#fb923c;flex:1">{{ url($path) }}</code>
                <span style="color:var(--muted)">{{ $desc }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection