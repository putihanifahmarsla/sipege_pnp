@extends('layouts.app')

@section('title', 'Tambah Gedung')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Gedung Baru</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('gedung.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
                        <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="lokasi_gedung" class="form-label">Lokasi Gedung</label>
                        <input type="text" name="lokasi_gedung" id="lokasi_gedung" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_ruangan" class="form-label">Jenis Ruangan</label>
                        <select name="jenis_ruangan" id="jenis_ruangan" class="form-control" required>
                            <option value="">Pilih Jenis Ruangan</option>
                            <option value="aula">Aula</option>
                            <option value="kelas">Kelas</option>
                            <option value="laboratorium">Laboratorium</option>
                            <option value="ruang rapat">Ruang Rapat</option>
                            <option value="auditorium">Auditorium</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas</label>
                        <input type="number" name="kapasitas" id="kapasitas" class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="aktif">Aktif</option>
                            <option value="tidak aktif">Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('gedung.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection