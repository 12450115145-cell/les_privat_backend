<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(): JsonResponse
    {
        $siswa = Siswa::all();

        return response()->json([
            'status' => true,
            'data' => $siswa,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data Siswa Berhasil Ditambahkan!',
            'data' => $siswa,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $siswa = Siswa::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $siswa,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        $siswa->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data Siswa Berhasil Diubah!',
            'data' => $siswa,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Siswa Berhasil Dihapus!',
        ]);
    }
}
