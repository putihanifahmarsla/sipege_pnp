<?php

namespace App\Http\Controllers\Api;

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
        return response()->json($gedung);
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
        return response()->json($gedung, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $gedung = Gedung::with('fasilitas')->findOrFail($id);
        return response()->json($gedung);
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
        return response()->json($gedung);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gedung = Gedung::findOrFail($id);
        $gedung->delete();
        return response()->json(['message' => 'Gedung deleted']);
    }
}
