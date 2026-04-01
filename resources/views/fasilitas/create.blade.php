@extends('layouts.app')

@section('title', 'Tambah Fasilitas')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Fasilitas Baru</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('fasilitas.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" id="nama_fasilitas" class="form-control" required placeholder="Contoh: Proyektor, Whiteboard, Sound System">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('fasilitas.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection