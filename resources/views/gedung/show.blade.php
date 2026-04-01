@extends('layouts.app')

@section('title', 'Detail Gedung')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Detail Gedung</h4>
                <div>
                    <a href="{{ route('gedung.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    <a href="{{ route('gedung.edit', $gedung->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('gedung.destroy', $gedung->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus gedung ini?')">Hapus</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Gedung</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Nama Ruangan:</strong></td>
                                <td>{{ $gedung->nama_ruangan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Lokasi:</strong></td>
                                <td>{{ $gedung->lokasi_gedung }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Ruangan:</strong></td>
                                <td>{{ $gedung->jenis_ruangan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kapasitas:</strong></td>
                                <td>{{ $gedung->kapasitas }} orang</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $gedung->status == 'aktif' ? 'success' : 'danger' }}">
                                        {{ ucfirst($gedung->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        @if($gedung->keterangan)
                        <h6>Keterangan</h6>
                        <p>{{ $gedung->keterangan }}</p>
                        @endif
                    </div>
                </div>

                @if($gedung->fasilitas && $gedung->fasilitas->count() > 0)
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6>Fasilitas</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($gedung->fasilitas as $fasilitas)
                                <span class="badge bg-secondary">{{ $fasilitas->nama_fasilitas }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection