@extends('admin.layouts.app')
@section('title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')

@section('content')
<div class="page-header">
    <div><h1>{{ $project->exists ? 'Edit' : 'Tambah' }} Proyek</h1></div>
</div>

<div class="card" style="max-width:560px">
    <div class="card-header"><h2><i class="fa-solid fa-diagram-project" style="color:var(--orange)"></i> Form Proyek</h2></div>
    <div class="card-body">
        <form method="POST" action="{{ $project->exists ? route('admin.project.update', $project) : route('admin.project.store') }}">
            @csrf
            @if($project->exists) @method('PUT') @endif

            <div class="form-group">
                <label>Judul Proyek *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}"
                       placeholder="cth: LAkost, FocusFlow" required>
                @error('title')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat *</label>
                <textarea name="description" rows="3"
                          placeholder="Jelaskan proyek ini secara singkat...">{{ old('description', $project->description) }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0">
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:1.25rem">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <a href="{{ route('admin.project.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection