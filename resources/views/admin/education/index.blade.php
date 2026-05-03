@extends('admin.layouts.app')
@section('title', 'Pendidikan')

@section('content')
<div class="page-header">
    <div><h1>Pendidikan</h1><p>Kelola riwayat pendidikan yang tampil di halaman About.</p></div>
    <a href="{{ route('admin.education.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tahun</th>
                    <th>Institusi</th>
                    <th>Jurusan / Prodi</th>
                    <th>Urutan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($educations as $edu)
                <tr>
                    <td style="color:var(--muted)">{{ $loop->iteration }}</td>
                    <td><span class="badge">{{ $edu->year }}</span></td>
                    <td>{{ $edu->institution }}</td>
                    <td style="color:var(--gray)">{{ $edu->major }}</td>
                    <td style="color:var(--muted)">{{ $edu->sort_order }}</td>
                    <td>
                        <div style="display:flex;gap:0.5rem">
                            <a href="{{ route('admin.education.edit', $edu) }}" class="btn btn-sm btn-ghost"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.education.destroy', $edu) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="color:var(--muted);text-align:center;padding:2rem">Belum ada data pendidikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection