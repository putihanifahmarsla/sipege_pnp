@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Daftar Peminjaman</h4>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Tambah Peminjaman</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Gedung</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Jumlah Peserta</th>
                                <th>Jenis Kegiatan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->gedung->nama_ruangan ?? 'N/A' }}</td>
                                <td>{{ $p->tanggal_mulai }} - {{ $p->tanggal_selesai }}</td>
                                <td>{{ $p->jam_mulai }} - {{ $p->jam_selesai }}</td>
                                <td>{{ $p->jumlah_peserta }}</td>
                                <td>{{ $p->jenis_kegiatan }}</td>
                                <td>
                                    <span class="badge bg-{{ $p->status == 'disetujui' ? 'success' : ($p->status == 'ditolak' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    @if($p->status == 'pending')
                                        <form method="POST" action="{{ route('peminjaman.approve', $p->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve peminjaman ini?')">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('peminjaman.reject', $p->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data peminjaman</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection