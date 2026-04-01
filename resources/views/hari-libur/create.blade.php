@extends('layouts.app')

@section('title', 'Tambah Hari Libur')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Hari Libur Baru</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('hari-libur.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control" required placeholder="Contoh: Hari Raya Idul Fitri">
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_diblokir" id="is_diblokir" class="form-check-input" value="1">
                            <label for="is_diblokir" class="form-check-label">
                                Hari ini diblokir untuk peminjaman
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('hari-libur.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection