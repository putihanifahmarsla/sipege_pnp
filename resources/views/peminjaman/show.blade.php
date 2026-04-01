@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Detail Peminjaman</h4>
                <div>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    @if($peminjaman->status == 'pending')
                        <form method="POST" action="{{ route('peminjaman.approve', $peminjaman->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve peminjaman ini?')">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('peminjaman.reject', $peminjaman->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Dasar</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>{{ $peminjaman->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Gedung:</strong></td>
                                <td>{{ $peminjaman->gedung->nama_ruangan ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Kegiatan:</strong></td>
                                <td>{{ $peminjaman->jenis_kegiatan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Peserta:</strong></td>
                                <td>{{ $peminjaman->jumlah_peserta }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $peminjaman->status == 'disetujui' ? 'success' : ($peminjaman->status == 'ditolak' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Jadwal</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Tanggal Mulai:</strong></td>
                                <td>{{ $peminjaman->tanggal_mulai->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Selesai:</strong></td>
                                <td>{{ $peminjaman->tanggal_selesai->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jam Mulai:</strong></td>
                                <td>{{ $peminjaman->jam_mulai }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jam Selesai:</strong></td>
                                <td>{{ $peminjaman->jam_selesai }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($peminjaman->surat_permohonan)
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6>Surat Permohonan</h6>
                        <p>{{ $peminjaman->surat_permohonan }}</p>
                    </div>
                </div>
                @endif

                @if($peminjaman->jadwalGedung && $peminjaman->jadwalGedung->count() > 0)
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6>Jadwal Gedung</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jam Mulai</th>
                                        <th>Jam Selesai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman->jadwalGedung as $jadwal)
                                    <tr>
                                        <td>{{ $jadwal->tanggal }}</td>
                                        <td>{{ $jadwal->jam_mulai }}</td>
                                        <td>{{ $jadwal->jam_selesai }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection