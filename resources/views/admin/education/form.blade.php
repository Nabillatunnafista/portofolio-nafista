@extends('admin.layouts.app')
@section('title', $education->exists ? 'Edit Pendidikan' : 'Tambah Pendidikan')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $education->exists ? 'Edit' : 'Tambah' }} Pendidikan</h1>
        <p>Riwayat pendidikan akan tampil di halaman About dan aplikasi Flutter.</p>
    </div>
</div>

<div class="card" style="max-width:560px">
    <div class="card-header">
        <h2><i class="fa-solid fa-graduation-cap" style="color:var(--orange)"></i> Form Pendidikan</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ $education->exists ? route('admin.education.update', $education) : route('admin.education.store') }}">
            @csrf
            @if($education->exists) @method('PUT') @endif

            <div class="form-group">
                <label>Tahun *</label>
                <input type="text" name="year" value="{{ old('year', $education->year) }}"
                       placeholder="2024 - Sekarang" required>
                @error('year')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Institusi *</label>
                <input type="text" name="institution" value="{{ old('institution', $education->institution) }}"
                       placeholder="Nama sekolah / universitas" required>
                @error('institution')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Jurusan / Program Studi *</label>
                <input type="text" name="major" value="{{ old('major', $education->major) }}"
                       placeholder="D3 Teknik Informatika" required>
                @error('major')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $education->sort_order ?? 0) }}"
                       placeholder="0" min="0">
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:1.25rem">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <a href="{{ route('admin.education.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection