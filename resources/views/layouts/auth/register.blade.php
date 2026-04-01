@extends('layouts.app')

@section('title', 'Registrasi Akun SIPEGE PNP')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-lg-10">
        <div class="card shadow-lg border-0">
            <div class="row g-0">
                <div class="col-md-5 bg-success text-white p-4" style="border-top-left-radius: .5rem; border-bottom-left-radius: .5rem;">
                    <div class="text-center">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/Logo_Politeknik_Negeri_Padang.png" alt="Politeknik Negeri Padang" class="img-fluid" style="max-height: 120px;">
                    </div>
                    <h2 class="mt-3">SIPEGE PNP</h2>
                    <p>Sistem Informasi Peminjaman Gedung Politeknik Negeri Padang</p>
                    <hr class="border-light">
                    <p id="info-registrasi" class="mt-3">Pilih jenis pengguna untuk menampilkan form pendaftaran yang sesuai.</p>
                </div>
                <div class="col-md-7 p-4">
                    <h3 class="mb-3">Daftar Akun</h3>
                    <form method="POST" action="{{ route('register') }}" id="form-register">
                        @csrf

                        <div class="mb-3">
                            <label for="jenis_pengguna" class="form-label">Pilih jenis pengguna</label>
                            <select class="form-select" id="jenis_pengguna" name="jenis_pengguna" required>
                                <option value="" selected disabled>Pilih jenis pengguna</option>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="dosen">Dosen</option>
                                <option value="umum">Umum</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>

                        <div id="block-mahasiswa" class="user-block d-none">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim">
                            </div>
                            <div class="mb-3">
                                <label for="program_studi" class="form-label">Program Studi</label>
                                <select class="form-select" id="program_studi" name="program_studi">
                                    <option value="" selected disabled>Pilih Program Studi</option>
                                    <option value="teknik_informatika">Teknik Informatika</option>
                                    <option value="sistem_informasi">Sistem Informasi</option>
                                    <option value="teknik_industri">Teknik Industri</option>
                                </select>
                            </div>
                        </div>

                        <div id="block-dosen" class="user-block d-none">
                            <div class="mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip">
                            </div>
                            <div class="mb-3">
                                <label for="jurusan" class="form-label">Jurusan</label>
                                <select class="form-select" id="jurusan" name="jurusan">
                                    <option value="" selected disabled>Pilih Jurusan</option>
                                    <option value="teknik_informatika">Teknik Informatika</option>
                                    <option value="sistem_informasi">Sistem Informasi</option>
                                    <option value="teknik_industri">Teknik Industri</option>
                                </select>
                            </div>
                        </div>

                        <div id="block-umum" class="user-block d-none">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" class="form-control" id="nik" name="nik">
                            </div>
                            <div class="mb-3">
                                <label for="instansi" class="form-label">Instansi (opsional)</label>
                                <input type="text" class="form-control" id="instansi" name="instansi">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>

                    <div class="text-center mt-3">
                        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const jenis = document.getElementById('jenis_pengguna');
    const blocks = {
        mahasiswa: document.getElementById('block-mahasiswa'),
        dosen: document.getElementById('block-dosen'),
        umum: document.getElementById('block-umum')
    };
    const info = document.getElementById('info-registrasi');

    function hideAll() {
        Object.values(blocks).forEach(block => block.classList.add('d-none'));
    }

    function resetFields() {
        document.getElementById('nim').value = '';
        document.getElementById('program_studi').value = '';
        document.getElementById('nip').value = '';
        document.getElementById('jurusan').value = '';
        document.getElementById('nik').value = '';
        document.getElementById('instansi').value = '';
    }

    jenis.addEventListener('change', function() {
        hideAll();
        resetFields();

        const selected = this.value;
        if (!selected) {
            info.textContent = 'Pilih jenis pengguna untuk menampilkan form pendaftaran yang sesuai.';
            return;
        }

        blocks[selected].classList.remove('d-none');

        if (selected === 'mahasiswa') {
            info.textContent = 'Registrasi Mahasiswa - isi NIM dan Program Studi.';
        } else if (selected === 'dosen') {
            info.textContent = 'Registrasi Dosen - isi NIP dan Jurusan.';
        } else if (selected === 'umum') {
            info.textContent = 'Registrasi Umum - isi NIK dan Instansi jika ada.';
        }
    });
</script>
@endsection
