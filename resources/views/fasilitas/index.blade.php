@extends('layouts.app')

@section('title', 'Daftar Fasilitas')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Daftar Fasilitas</h4>
                <a href="{{ route('fasilitas.create') }}" class="btn btn-primary">Tambah Fasilitas</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Fasilitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fasilitas as $f)
                            <tr>
                                <td>{{ $f->nama_fasilitas }}</td>
                                <td>
                                    <a href="{{ route('fasilitas.show', $f->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="{{ route('fasilitas.edit', $f->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('fasilitas.destroy', $f->id) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus fasilitas ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center">Belum ada data fasilitas</td>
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