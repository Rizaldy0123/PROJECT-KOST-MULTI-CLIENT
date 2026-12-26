<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeApiController extends Controller
{
    // Memeriksa hak akses admin tenant
    private function getAdminClient(Request $request)
    {
        return $request->user()
            ->clientUsers()
            ->where('is_active', 1)
            ->where('role', 'admin_client')
            ->first();
    }

    // READ - Menampilkan semua tipe kamar
    public function index(Request $request)
    {
        $clientUser = $this->getAdminClient($request);

        if (!$clientUser) {
            return response()->json([
                'message' => 'Akses hanya untuk admin tenant.'
            ], 403);
        }

        $data = RoomType::withoutGlobalScope('client_id')
            ->where('client_id', $clientUser->client_id)
            ->withCount('rooms')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data tipe kamar berhasil ditampilkan.',
            'data' => $data
        ], 200);
    }

    // CREATE - Menambahkan tipe kamar
    public function store(Request $request)
    {
        $clientUser = $this->getAdminClient($request);

        if (!$clientUser) {
            return response()->json([
                'message' => 'Akses hanya untuk admin tenant.'
            ], 403);
        }

        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:100',
            'harga_default' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $roomType = RoomType::create([
            'client_id' => $clientUser->client_id,
            ...$validated
        ]);

        return response()->json([
            'message' => 'Tipe kamar berhasil ditambahkan.',
            'data' => $roomType
        ], 201);
    }

    // DETAIL - Menampilkan satu tipe kamar
    public function show(Request $request, $id)
    {
        $clientUser = $this->getAdminClient($request);

        if (!$clientUser) {
            return response()->json([
                'message' => 'Akses hanya untuk admin tenant.'
            ], 403);
        }

        $roomType = RoomType::withoutGlobalScope('client_id')
            ->where('client_id', $clientUser->client_id)
            ->withCount('rooms')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail tipe kamar berhasil ditampilkan.',
            'data' => $roomType
        ], 200);
    }

    // UPDATE - Mengubah tipe kamar
    public function update(Request $request, $id)
    {
        $clientUser = $this->getAdminClient($request);

        if (!$clientUser) {
            return response()->json([
                'message' => 'Akses hanya untuk admin tenant.'
            ], 403);
        }

        $roomType = RoomType::withoutGlobalScope('client_id')
            ->where('client_id', $clientUser->client_id)
            ->findOrFail($id);

        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:100',
            'harga_default' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $roomType->update($validated);

        return response()->json([
            'message' => 'Tipe kamar berhasil diperbarui.',
            'data' => $roomType
        ], 200);
    }

    // DELETE - Menghapus tipe kamar
    public function destroy(Request $request, $id)
    {
        $clientUser = $this->getAdminClient($request);

        if (!$clientUser) {
            return response()->json([
                'message' => 'Akses hanya untuk admin tenant.'
            ], 403);
        }

        $roomType = RoomType::withoutGlobalScope('client_id')
            ->where('client_id', $clientUser->client_id)
            ->findOrFail($id);

        if ($roomType->rooms()->exists()) {
            return response()->json([
                'message' => 'Tipe kamar tidak dapat dihapus karena masih digunakan oleh kamar.'
            ], 422);
        }

        $roomType->delete();

        return response()->json([
            'message' => 'Tipe kamar berhasil dihapus.'
        ], 200);
    }
}
