@extends('admin.layouts.app')
@section('title', $skill->exists ? 'Edit Keahlian' : 'Tambah Keahlian')

@section('content')
<div class="page-header">
    <div><h1>{{ $skill->exists ? 'Edit' : 'Tambah' }} Keahlian</h1></div>
</div>

<div class="card" style="max-width:420px">
    <div class="card-header"><h2><i class="fa-solid fa-code" style="color:var(--orange)"></i> Form Keahlian</h2></div>
    <div class="card-body">
        <form method="POST" action="{{ $skill->exists ? route('admin.skill.update', $skill) : route('admin.skill.store') }}">
            @csrf
            @if($skill->exists) @method('PUT') @endif

            <div class="form-group">
                <label>Nama Keahlian *</label>
                <input type="text" name="name" value="{{ old('name', $skill->name) }}"
                       placeholder="cth: Flutter, Laravel, MySQL" required>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $skill->sort_order ?? 0) }}" min="0">
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:1.25rem">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <a href="{{ route('admin.skill.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection