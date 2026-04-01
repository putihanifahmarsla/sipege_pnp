<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use Illuminate\Http\Request;

class HariLiburController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hariLibur = HariLibur::all();
        return view('hari-libur.index', compact('hariLibur'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hari-libur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal',
            'keterangan' => 'required|string',
            'is_diblokir' => 'required|boolean',
        ]);

        $hariLibur = HariLibur::create($request->all());
        return redirect()->route('hari-libur.show', $hariLibur->id)->with('success', 'Hari Libur berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        return view('hari-libur.show', compact('hariLibur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        return view('hari-libur.edit', compact('hariLibur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        $request->validate([
            'tanggal' => 'sometimes|required|date|unique:hari_libur,tanggal,' . $id,
            'keterangan' => 'sometimes|required|string',
            'is_diblokir' => 'sometimes|required|boolean',
        ]);

        $hariLibur->update($request->all());
        return redirect()->route('hari-libur.show', $id)->with('success', 'Hari Libur berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        $hariLibur->delete();
        return redirect()->route('hari-libur.index')->with('success', 'Hari Libur berhasil dihapus');
    }
}
