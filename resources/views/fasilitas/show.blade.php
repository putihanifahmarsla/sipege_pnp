@extends('layouts.app')

@section('title', 'Detail Fasilitas')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Detail Fasilitas</h4>
                <div>
                    <a href="{{ route('fasilitas.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    <a href="{{ route('fasilitas.edit', $fasilitas->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('fasilitas.destroy', $fasilitas->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus fasilitas ini?')">Hapus</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Nama Fasilitas:</strong></td>
                        <td>{{ $fasilitas->nama_fasilitas }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection