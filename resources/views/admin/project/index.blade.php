@extends('admin.layouts.app')
@section('title', 'Proyek Aktif')

@section('content')
<div class="page-header">
    <div><h1>Proyek Aktif</h1><p>Kelola daftar proyek yang tampil di halaman About dan aplikasi Flutter.</p></div>
    <a href="{{ route('admin.project.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Judul Proyek</th><th>Deskripsi</th><th>Urutan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td style="color:var(--muted)">{{ $loop->iteration }}</td>
                    <td style="font-weight:600">{{ $project->title }}</td>
                    <td style="color:var(--gray);max-width:300px">{{ Str::limit($project->description, 80) }}</td>
                    <td style="color:var(--muted)">{{ $project->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:0.5rem">
                            <a href="{{ route('admin.project.edit', $project) }}" class="btn btn-sm btn-ghost"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.project.destroy', $project) }}" onsubmit="return confirm('Hapus proyek ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="color:var(--muted);text-align:center;padding:2rem">Belum ada proyek.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection