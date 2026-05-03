@extends('admin.layouts.app')
@section('title', 'Edit Profil')

@section('content')
<div class="page-header">
    <div><h1>Edit Profil</h1><p>Perbarui informasi profil utama Anda.</p></div>
</div>

<div class="card">
    <div class="card-header"><h2>Informasi Profil</h2></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $profile->name) }}" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Nama Panggilan *</label>
                    <input type="text" name="nickname" value="{{ old('nickname', $profile->nickname) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Judul / Program Studi *</label>
                    <input type="text" name="title" value="{{ old('title', $profile->title) }}" required>
                </div>
                <div class="form-group">
                    <label>Lokasi *</label>
                    <input type="text" name="location" value="{{ old('location', $profile->location) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>URL Instagram</label>
                    <input type="url" name="instagram" value="{{ old('instagram', $profile->instagram) }}" placeholder="https://instagram.com/username">
                </div>
                <div class="form-group">
                    <label>URL GitHub</label>
                    <input type="url" name="github" value="{{ old('github', $profile->github) }}" placeholder="https://github.com/username">
                </div>
            </div>

            <div class="form-group">
                <label>Bio / Deskripsi Diri</label>
                <textarea name="bio" rows="4" placeholder="Ceritakan tentang diri Anda...">{{ old('bio', $profile->bio) }}</textarea>
            </div>

            <div class="form-group">
                <label>Foto Profil <span style="color:var(--muted);font-weight:400;text-transform:none">(JPG/PNG, maks 2MB)</span></label>
                <input type="file" name="photo" accept="image/*">
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:1.25rem">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection