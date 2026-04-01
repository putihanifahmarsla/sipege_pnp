<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'jenis_pengguna' => 'required|in:mahasiswa,dosen,umum',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nim' => 'nullable|string|max:50',
            'program_studi' => 'nullable|string|max:100',
            'nip' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'nik' => 'nullable|string|max:50',
            'instansi' => 'nullable|string|max:150',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->jenis_pengguna,
            'nim' => $request->jenis_pengguna == 'mahasiswa' ? $request->nim : null,
            'program_studi' => $request->jenis_pengguna == 'mahasiswa' ? $request->program_studi : null,
            'nip' => $request->jenis_pengguna == 'dosen' ? $request->nip : null,
            'jurusan' => $request->jenis_pengguna == 'dosen' ? $request->jurusan : null,
            'nik' => $request->jenis_pengguna == 'umum' ? $request->nik : null,
            'unit_organisasi' => $request->jenis_pengguna == 'umum' ? $request->instansi : null,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil.');
    }
}
