<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(): JsonResponse
    {
        $jadwal = Jadwal::with(['siswa', 'guru', 'mapel'])->get();

        return response()->json([
            'status' => true,
            'data' => $jadwal,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_siswa' => 'required|integer|exists:siswa,id_siswa',
            'id_guru' => 'required|integer|exists:guru,id_guru',
            'id_mapel' => 'required|integer|exists:mapel,id_mapel',
        ]);

        // Tanggal otomatis diisi saat data dibuat (abaikan input frontend)
        $validated['tanggal'] = now();

        $jadwal = Jadwal::create($validated);
        $jadwal->load(['siswa', 'guru', 'mapel']);

        return response()->json([
            'status' => true,
            'message' => 'Data Jadwal Berhasil Ditambahkan!',
            'data' => $jadwal,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $jadwal = Jadwal::with(['siswa', 'guru', 'mapel'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $jadwal,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate([
            'id_siswa' => 'required|integer|exists:siswa,id_siswa',
            'id_guru' => 'required|integer|exists:guru,id_guru',
            'id_mapel' => 'required|integer|exists:mapel,id_mapel',
        ]);

        // Tanggal otomatis diisi saat data diupdate (abaikan input frontend)
        $validated['tanggal'] = now();

        $jadwal->update($validated);
        $jadwal->load(['siswa', 'guru', 'mapel']);

        return response()->json([
            'status' => true,
            'message' => 'Data Jadwal Berhasil Diubah!',
            'data' => $jadwal,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Jadwal Berhasil Dihapus!',
        ]);
    }
}
