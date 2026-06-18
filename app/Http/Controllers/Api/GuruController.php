<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(): JsonResponse
    {
        $guru = Guru::all();

        return response()->json([
            'status' => true,
            'data' => $guru,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        $guru = Guru::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data Guru Berhasil Ditambahkan!',
            'data' => $guru,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $guru = Guru::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $guru,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        $guru->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data Guru Berhasil Diubah!',
            'data' => $guru,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Guru Berhasil Dihapus!',
        ]);
    }
}
