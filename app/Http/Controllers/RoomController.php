<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Room;
use App\Models\RoomPhoto;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::whereHas('property')
            ->with(['property', 'roomType', 'photos'])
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
            'lantai'        => 'required|integer|min:1|max:50',
            'harga'         => 'required|numeric|min:0',
            'fasilitas'     => 'nullable|string|max:1000',
            'status'        => 'required|in:tersedia,terisi,perbaikan',
            'fotos'         => 'nullable|array|max:10',
            'fotos.*'       => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'fotos.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
            'fotos.*.max'   => 'Ukuran masing-masing foto maksimal 2 MB.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $room = Room::create([
                'property_id'   => $validated['property_id'],
                'tipe_kamar_id' => $validated['tipe_kamar_id'],
                'nomor_kamar'   => $validated['nomor_kamar'],
                'lantai'        => $validated['lantai'],
                'harga'         => $validated['harga'],
                'fasilitas'     => $validated['fasilitas'] ?? null,
                'status'        => $validated['status'],
            ]);

            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $file) {
                    $path = $file->store('rooms', 'public');
                    RoomPhoto::create([
                        'room_id'    => $room->id,
                        'photo_path' => $path,
                        'is_primary' => $index === 0,
                    ]);

                    if ($index === 0) {
                        $room->update(['foto' => $path]);
                    }
                }
            }
        });

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Unit kamar beserta foto berhasil ditambahkan!');
    }

    public function show(Room $room)
    {
        $room->load(['property', 'roomType', 'photos', 'contracts.user.user']);

        return view('admin.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $room->load('photos');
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
            'lantai'        => 'required|integer|min:1|max:50',
            'harga'         => 'required|numeric|min:0',
            'fasilitas'     => 'nullable|string|max:1000',
            'status'        => 'required|in:tersedia,terisi,perbaikan',
            'fotos'         => 'nullable|array|max:10',
            'fotos.*'       => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated, $room) {
            $room->update([
                'property_id'   => $validated['property_id'],
                'tipe_kamar_id' => $validated['tipe_kamar_id'],
                'nomor_kamar'   => $validated['nomor_kamar'],
                'lantai'        => $validated['lantai'],
                'harga'         => $validated['harga'],
                'fasilitas'     => $validated['fasilitas'] ?? null,
                'status'        => $validated['status'],
            ]);

            if ($request->hasFile('fotos')) {
                $hasPrimary = $room->photos()->where('is_primary', true)->exists();

                foreach ($request->file('fotos') as $index => $file) {
                    $path = $file->store('rooms', 'public');
                    $isFirstPrimary = !$hasPrimary && $index === 0;

                    RoomPhoto::create([
                        'room_id'    => $room->id,
                        'photo_path' => $path,
                        'is_primary' => $isFirstPrimary,
                    ]);

                    if ($isFirstPrimary) {
                        $room->update(['foto' => $path]);
                    }
                }
            }
        });

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data unit kamar berhasil diperbarui!');
    }

    public function destroyPhoto(RoomPhoto $photo)
    {
        $room = $photo->room;

        if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $wasPrimary = $photo->is_primary;
        $photo->delete();

        // Jika foto utama dihapus, jadikan foto berikutnya sebagai foto utama
        if ($wasPrimary && $room) {
            $nextPhoto = $room->photos()->first();
            if ($nextPhoto) {
                $nextPhoto->update(['is_primary' => true]);
                $room->update(['foto' => $nextPhoto->photo_path]);
            } else {
                $room->update(['foto' => null]);
            }
        }

        return back()->with('success', 'Foto kamar berhasil dihapus.');
    }

    public function destroy(Room $room)
    {
        foreach ($room->photos as $photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }
        }

        if ($room->foto && Storage::disk('public')->exists($room->foto)) {
            Storage::disk('public')->delete($room->foto);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Unit kamar berhasil dihapus!');
    }
}