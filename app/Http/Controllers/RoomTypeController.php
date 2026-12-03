<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->get();

        return view('admin.room_types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tipe'     => 'required|string|max:100',
            'harga_default' => 'required|numeric|min:0',
            'kapasitas'     => 'required|integer|min:1',
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_tipe.required' => 'Nama tipe kamar wajib diisi.',
            'nama_tipe.string'   => 'Nama tipe kamar harus berupa teks.',
            'nama_tipe.max'      => 'Nama tipe kamar maksimal 100 karakter.',

            'harga_default.required' => 'Harga bulanan wajib diisi.',
            'harga_default.numeric'  => 'Harga harus berupa angka.',
            'harga_default.min'      => 'Harga tidak boleh kurang dari 0.',

            'kapasitas.required' => 'Kapasitas kamar wajib diisi.',
            'kapasitas.integer'  => 'Kapasitas harus berupa bilangan bulat.',
            'kapasitas.min'      => 'Kapasitas minimal 1 orang.',

            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ]);

        RoomType::create($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan!');
    }

    public function edit(RoomType $roomType)
    {
        return view('admin.room_types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'nama_tipe'     => 'required|string|max:100',
            'harga_default' => 'required|numeric|min:0',
            'kapasitas'     => 'required|integer|min:1',
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_tipe.required' => 'Nama tipe kamar wajib diisi.',
            'nama_tipe.string'   => 'Nama tipe kamar harus berupa teks.',
            'nama_tipe.max'      => 'Nama tipe kamar maksimal 100 karakter.',

            'harga_default.required' => 'Harga bulanan wajib diisi.',
            'harga_default.numeric'  => 'Harga harus berupa angka.',
            'harga_default.min'      => 'Harga tidak boleh kurang dari 0.',

            'kapasitas.required' => 'Kapasitas kamar wajib diisi.',
            'kapasitas.integer'  => 'Kapasitas harus berupa bilangan bulat.',
            'kapasitas.min'      => 'Kapasitas minimal 1 orang.',

            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ]);

        $roomType->update($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe kamar berhasil diperbarui!');
    }

    public function destroy(RoomType $roomType)
    {
        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe kamar berhasil dihapus!');
    }
}
