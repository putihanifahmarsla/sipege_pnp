<?php

namespace App\Http\Controllers\Api;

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
        return response()->json($hariLibur);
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
        return response()->json($hariLibur, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        return response()->json($hariLibur);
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
        return response()->json($hariLibur);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hariLibur = HariLibur::findOrFail($id);
        $hariLibur->delete();
        return response()->json(['message' => 'Hari Libur deleted']);
    }
}
