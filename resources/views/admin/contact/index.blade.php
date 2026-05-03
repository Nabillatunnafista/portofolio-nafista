@extends('admin.layouts.app')
@section('title', 'Pesan Masuk')

@section('content')
<div class="page-header">
    <div>
        <h1>Pesan Masuk</h1>
        <p>Daftar pesan dari pengunjung website portofolio kamu.</p>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengirim</th>
                    <th>Subjek & Pesan</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr>
                    <td style="white-space:nowrap; font-size:0.75rem; color:var(--muted)">
                        {{ $msg->created_at->format('d M Y') }}<br>
                        {{ $msg->created_at->diffForHumans() }}
                    </td>
                    <td>
                        <div style="font-weight:700">{{ $msg->name }}</div>
                        <div style="font-size:0.75rem; color:var(--gray)">{{ $msg->email }}</div>
                    </td>
                    <td>
                        <div style="color:var(--orange); font-size:0.8rem; font-weight:600">{{ $msg->subject ?? 'Tanpa Subjek' }}</div>
                        <div style="font-size:0.85rem; margin-top:0.2rem; color:var(--white)">{{ $msg->message }}</div>
                    </td>
                    <td style="text-align:center">
                        <form action="{{ route('admin.contact.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:3rem; color:var(--muted)">Belum ada pesan yang masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($messages->hasPages())
    <div style="padding:1rem; border-top:1px solid var(--border)">
        {{ $messages->links() }}
    </div>
    @endif
</div>
@endsection