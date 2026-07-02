@extends('layouts.app')

@section('title', 'Admin Dashboard - Viyu Art Project')
@section('pageClass', 'page-admin')

@section('content')
    <div class="admin-dashboard">
        <div class="container py-4">
            <h1 class="mb-3">Daftar Semua Pendaftar</h1>
            @if(isset($pendaftar) && $pendaftar->count())
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Bidang Seni</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendaftar as $idx => $p)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        @if($p->foto)
                                            <img src="{{ asset('storage/' . $p->foto) }}" alt="foto" style="width:64px;height:48px;object-fit:cover;border-radius:6px;">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $p->nama_lengkap }}</td>
                                    <td>{{ $p->email }}</td>
                                    <td>{{ $p->no_hp }}</td>
                                    <td>{{ $p->bidang_seni }}</td>
                                    <td>{{ $p->created_at->format('Y-m-d') }}</td>
                                    <td style="white-space: nowrap;">
                                        <a href="{{ route('admin.pendaftar.edit', $p) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.pendaftar.destroy', $p) }}" method="POST" style="display:inline-block; margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pendaftar ini? Tindakan tidak dapat dibatalkan.')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p>Tidak ada pendaftar saat ini.</p>
            @endif
        </div>
    </div>
@endsection
