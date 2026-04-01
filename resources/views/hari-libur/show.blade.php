@extends('layouts.app')

@section('title', 'Detail Hari Libur')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Detail Hari Libur</h4>
                <div>
                    <a href="{{ route('hari-libur.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    <a href="{{ route('hari-libur.edit', $hariLibur->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('hari-libur.destroy', $hariLibur->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus hari libur ini?')">Hapus</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td>{{ $hariLibur->tanggal->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan:</strong></td>
                        <td>{{ $hariLibur->keterangan }}</td>
                    </tr>
                    <tr>
                        <td><strong>Diblokir:</strong></td>
                        <td>
                            <span class="badge bg-{{ $hariLibur->is_diblokir ? 'danger' : 'warning' }}">
                                {{ $hariLibur->is_diblokir ? 'Ya' : 'Tidak' }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection