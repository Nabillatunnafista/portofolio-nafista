@extends('admin.layouts.app')
@section('title', 'Keahlian')

@section('content')
<div class="page-header">
    <div><h1>Keahlian</h1><p>Daftar skill yang tampil di halaman About dan aplikasi Flutter.</p></div>
    <a href="{{ route('admin.skill.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Nama Keahlian</th><th>Urutan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($skills as $skill)
                <tr>
                    <td style="color:var(--muted)">{{ $loop->iteration }}</td>
                    <td><span class="badge">{{ $skill->name }}</span></td>
                    <td style="color:var(--muted)">{{ $skill->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:0.5rem">
                            <a href="{{ route('admin.skill.edit', $skill) }}" class="btn btn-sm btn-ghost"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.skill.destroy', $skill) }}" onsubmit="return confirm('Hapus keahlian ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="color:var(--muted);text-align:center;padding:2rem">Belum ada keahlian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection