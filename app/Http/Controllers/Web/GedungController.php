<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Gedung;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gedung = Gedung::with('fasilitas')->get();
        return view('gedung.index', compact('gedung'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fasilitas = \App\Models\Fasilitas::all();
        return view('gedung.create', compact('fasilitas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string',
            'lokasi_gedung' => 'required|string',
            'jenis_ruangan' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        $gedung = Gedung::create($request->all());
        return redirect()->route('gedung.show', $gedung->id)->with('success', 'Gedung berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $gedung = Gedung::with('fasilitas')->findOrFail($id);
        return view('gedung.show', compact('gedung'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gedung = Gedung::findOrFail($id);
        $fasilitas = \App\Models\Fasilitas::all();
        return view('gedung.edit', compact('gedung', 'fasilitas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gedung = Gedung::findOrFail($id);
        $request->validate([
            'nama_ruangan' => 'sometimes|required|string',
            'lokasi_gedung' => 'sometimes|required|string',
            'jenis_ruangan' => 'sometimes|required|string',
            'kapasitas' => 'sometimes|required|integer|min:1',
            'keterangan' => 'nullable|string',
            'status' => 'sometimes|required|in:aktif,tidak aktif',
        ]);

        $gedung->update($request->all());
        return redirect()->route('gedung.show', $id)->with('success', 'Gedung berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gedung = Gedung::findOrFail($id);
        $gedung->delete();
        return redirect()->route('gedung.index')->with('success', 'Gedung berhasil dihapus');
    }
}
