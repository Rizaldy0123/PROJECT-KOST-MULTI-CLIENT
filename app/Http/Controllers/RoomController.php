<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Property;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::whereHas('property')
            ->with(['property', 'roomType'])
            ->latest()
            ->get();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $properties = Property::where('status', 'aktif')->get();
        $roomTypes = RoomType::all();

        return view('admin.rooms.create', compact('properties', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'   => 'required|exists:properties,id',
            'tipe_kamar_id' => 'required|exists:room_types,id',
            'nomor_kamar'   => 'required|string|max:10',
            'lantai'        => 'required|integer|min:1',
            'harga'         => 'required|numeric|min:0',
            'status'        => 'required|in:tersedia,terisi,perbaikan',
        ], [
            'property_id.required'   => 'Properti kost wajib dipilih.',
            'property_id.exists'     => 'Properti kost yang dipilih tidak ditemukan.',

            'tipe_kamar_id.required' => 'Tipe kamar wajib dipilih.',
            'tipe_kamar_id.exists'   => 'Tipe kamar yang dipilih tidak ditemukan.',

            'nomor_kamar.required'   => 'Nomor kamar wajib diisi.',
            'nomor_kamar.string'     => 'Nomor kamar harus berupa teks.',
            'nomor_kamar.max'        => 'Nomor kamar maksimal 10 karakter.',

            'lantai.required'        => 'Nomor lantai wajib diisi.',
            'lantai.integer'         => 'Nomor lantai harus berupa angka bulat.',
            'lantai.min'             => 'Nomor lantai minimal 1.',

            'harga.required'         => 'Harga sewa bulanan wajib diisi.',
            'harga.numeric'          => 'Harga sewa harus berupa angka.',
            'harga.min'              => 'Harga sewa tidak boleh kurang dari 0.',

            'status.required'        => 'Status kamar wajib dipilih.',
            'status.in'              => 'Status kamar yang dipilih tidak valid.',
        ]);

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Unit kamar berhasil ditambahkan!');
    }

    public function edit(Room $room)
    {
        $properties = Property::where('status', 'aktif')->get();
        $roomTypes = RoomType::all();

        return view('admin.rooms.edit', compact('room', 'properties', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'property_id'   => 'required|exists:properties,id',
            'tipe_kamar_id' => 'required|exists:room_types,id',
            'nomor_kamar'   => 'required|string|max:10',
            'lantai'        => 'required|integer|min:1',
            'harga'         => 'required|numeric|min:0',
            'status'        => 'required|in:tersedia,terisi,perbaikan',
        ], [
            'property_id.required'   => 'Properti kost wajib dipilih.',
            'property_id.exists'     => 'Properti kost yang dipilih tidak ditemukan.',

            'tipe_kamar_id.required' => 'Tipe kamar wajib dipilih.',
            'tipe_kamar_id.exists'   => 'Tipe kamar yang dipilih tidak ditemukan.',

            'nomor_kamar.required'   => 'Nomor kamar wajib diisi.',
            'nomor_kamar.string'     => 'Nomor kamar harus berupa teks.',
            'nomor_kamar.max'        => 'Nomor kamar maksimal 10 karakter.',

            'lantai.required'        => 'Nomor lantai wajib diisi.',
            'lantai.integer'         => 'Nomor lantai harus berupa angka bulat.',
            'lantai.min'             => 'Nomor lantai minimal 1.',

            'harga.required'         => 'Harga sewa bulanan wajib diisi.',
            'harga.numeric'          => 'Harga sewa harus berupa angka.',
            'harga.min'              => 'Harga sewa tidak boleh kurang dari 0.',

            'status.required'        => 'Status kamar wajib dipilih.',
            'status.in'              => 'Status kamar yang dipilih tidak valid.',
        ]);

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data unit kamar berhasil diperbarui!');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Unit kamar berhasil dihapus!');
    }
}