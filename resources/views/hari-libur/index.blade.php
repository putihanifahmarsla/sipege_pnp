@extends('layouts.app')

@section('title', 'Daftar Hari Libur')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Daftar Hari Libur</h4>
                <a href="{{ route('hari-libur.create') }}" class="btn btn-primary">Tambah Hari Libur</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Diblokir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hariLibur as $h)
                            <tr>
                                <td>{{ $h->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $h->keterangan }}</td>
                                <td>
                                    <span class="badge bg-{{ $h->is_diblokir ? 'danger' : 'warning' }}">
                                        {{ $h->is_diblokir ? 'Ya' : 'Tidak' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('hari-libur.show', $h->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="{{ route('hari-libur.edit', $h->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('hari-libur.destroy', $h->id) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus hari libur ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data hari libur</td>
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