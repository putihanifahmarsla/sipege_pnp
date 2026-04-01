@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Peminjaman Baru</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="gedung_id" class="form-label">Gedung</label>
                        <select name="gedung_id" id="gedung_id" class="form-control" required>
                            <option value="">Pilih Gedung</option>
                            @foreach($gedung as $g)
                                <option value="{{ $g->id }}">{{ $g->nama_ruangan }} (Kapasitas: {{ $g->kapasitas }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_peserta" class="form-label">Jumlah Peserta</label>
                        <input type="number" name="jumlah_peserta" id="jumlah_peserta" class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kegiatan" class="form-label">Jenis Kegiatan</label>
                        <select name="jenis_kegiatan" id="jenis_kegiatan" class="form-control" required>
                            <option value="">Pilih Jenis Kegiatan</option>
                            <option value="ujian">Ujian</option>
                            <option value="kuliah">Kuliah</option>
                            <option value="seminar akademik">Seminar Akademik</option>
                            <option value="organisasi mahasiswa">Organisasi Mahasiswa</option>
                            <option value="rapat koordinasi">Rapat Koordinasi</option>
                            <option value="workshop">Workshop</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="surat_permohonan" class="form-label">Surat Permohonan</label>
                        <textarea name="surat_permohonan" id="surat_permohonan" class="form-control" rows="3" placeholder="Nomor surat permohonan..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection