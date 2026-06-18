<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index(): JsonResponse
    {
        $mapel = Mapel::all();

        return response()->json([
            'status' => true,
            'data' => $mapel,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'biaya' => 'required|integer|min:0',
        ]);

        $mapel = Mapel::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data Mapel Berhasil Ditambahkan!',
            'data' => $mapel,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $mapel = Mapel::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $mapel,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $mapel = Mapel::findOrFail($id);

        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'biaya' => 'required|integer|min:0',
        ]);

        $mapel->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data Mapel Berhasil Diubah!',
            'data' => $mapel,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Mapel Berhasil Dihapus!',
        ]);
    }
}
