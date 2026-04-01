@extends('layouts.app')

@section('title', 'Dashboard - SIPEGE PNP')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Dashboard SIPEGE PNP</h4>
            </div>
            <div class="card-body">
                <p>Sistem Informasi Peminjaman Gedung Politeknik Negeri Padang</p>

                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5>Peminjaman</h5>
                                <a href="{{ route('peminjaman.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5>Gedung</h5>
                                <a href="{{ route('gedung.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5>Fasilitas</h5>
                                <a href="{{ route('fasilitas.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h5>Hari Libur</h5>
                                <a href="{{ route('hari-libur.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection