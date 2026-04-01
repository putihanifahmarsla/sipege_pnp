@extends('layouts.app')

@section('title', 'Daftar Gedung')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Daftar Gedung</h4>
                <a href="{{ route('gedung.create') }}" class="btn btn-primary">Tambah Gedung</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Ruangan</th>
                                <th>Lokasi</th>
                                <th>Jenis</th>
                                <th>Kapasitas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gedung as $g)
                            <tr>
                                <td>{{ $g->nama_ruangan }}</td>
                                <td>{{ $g->lokasi_gedung }}</td>
                                <td>{{ $g->jenis_ruangan }}</td>
                                <td>{{ $g->kapasitas }}</td>
                                <td>
                                    <span class="badge bg-{{ $g->status == 'aktif' ? 'success' : 'danger' }}">
                                        {{ ucfirst($g->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('gedung.show', $g->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="{{ route('gedung.edit', $g->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('gedung.destroy', $g->id) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus gedung ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data gedung</td>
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