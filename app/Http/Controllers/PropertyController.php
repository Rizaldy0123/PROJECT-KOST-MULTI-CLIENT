<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with(['photos'])
            ->withCount('rooms')
            ->latest()
            ->get();

        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_properti' => 'required|string|max:100',
            'alamat'        => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'status'        => 'required|in:aktif,nonaktif',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'fotos'         => 'nullable|array',
            'fotos.*'       => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $clientId = session('active_client_id')
            ?? $request->user()?->client_id;

        abort_if(
            ! $clientId,
            403,
            'Client aktif belum ditentukan.'
        );

        DB::transaction(function () use ($request, $validated, $clientId) {
            $data = [
                'client_id'     => $clientId,
                'nama_properti' => $validated['nama_properti'],
                'alamat'        => $validated['alamat'],
                'deskripsi'     => $validated['deskripsi'] ?? null,
                'status'        => $validated['status'],
            ];

            // Upload foto utama (jika menggunakan input tunggal)
            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('properties', 'public');
            }

            $property = Property::create($data);

            // Simpan foto utama ke tabel property_photos jika ada
            if (!empty($data['foto'])) {
                $property->photos()->create([
                    'photo_path' => $data['foto'],
                    'is_primary' => true,
                ]);
            }

            // Simpan banyak foto tambahan (fotos[])
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $file) {
                    $path = $file->store('properties', 'public');
                    $isFirst = empty($data['foto']) && $index === 0;

                    $property->photos()->create([
                        'photo_path' => $path,
                        'is_primary' => $isFirst,
                    ]);

                    if ($isFirst) {
                        $property->update(['foto' => $path]);
                    }
                }
            }
        });

        return redirect()->route('admin.properties.index')
            ->with('success', 'Properti baru beserta foto-fotonya berhasil ditambahkan!');
    }

    public function edit(Property $property)
    {
        $property->load('photos');

        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'nama_properti' => 'required|string|max:100',
            'alamat'        => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'status'        => 'required|in:aktif,nonaktif',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'fotos'         => 'nullable|array',
            'fotos.*'       => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated, $property) {
            $data = [
                'nama_properti' => $validated['nama_properti'],
                'alamat'        => $validated['alamat'],
                'deskripsi'     => $validated['deskripsi'] ?? null,
                'status'        => $validated['status'],
            ];

            // Migrasi otomatis foto lama ke property_photos jika belum tercatat di tabel galeri
            if ($property->foto && !$property->photos()->where('photo_path', $property->foto)->exists()) {
                $property->photos()->create([
                    'photo_path' => $property->foto,
                    'is_primary' => true,
                ]);
            }

            // Jika mengganti foto utama tunggal
            if ($request->hasFile('foto')) {
                if ($property->foto) {
                    Storage::disk('public')->delete($property->foto);
                    $property->photos()->where('photo_path', $property->foto)->delete();
                }

                $newMainPath = $request->file('foto')->store('properties', 'public');
                $data['foto'] = $newMainPath;

                $property->photos()->update(['is_primary' => false]);
                $property->photos()->create([
                    'photo_path' => $newMainPath,
                    'is_primary' => true,
                ]);
            }

            // Tambahkan banyak foto baru sekaligus (fotos[])
            if ($request->hasFile('fotos')) {
                $hasPrimary = $property->photos()->where('is_primary', true)->exists();

                foreach ($request->file('fotos') as $index => $file) {
                    $path = $file->store('properties', 'public');
                    $setPrimary = !$hasPrimary && $index === 0;

                    $property->photos()->create([
                        'photo_path' => $path,
                        'is_primary' => $setPrimary,
                    ]);

                    if ($setPrimary || !$property->foto) {
                        $data['foto'] = $path;
                        $property->foto = $path;
                    }
                }
            }

            $property->update($data);
        });

        return redirect()->route('admin.properties.edit', $property->id)
            ->with('success', 'Data dan foto properti berhasil diperbarui!');
    }

    public function destroyPhoto(PropertyPhoto $photo)
    {
        $property = $photo->property;
        $deletedPath = $photo->photo_path;

        if ($deletedPath) {
            Storage::disk('public')->delete($deletedPath);
        }

        $photo->delete();

        // Jika yang dihapus adalah foto cover utama di kolom properties.foto, ganti ke foto berikutnya
        if ($property && $property->foto === $deletedPath) {
            $nextPhoto = $property->photos()->first();
            if ($nextPhoto) {
                $nextPhoto->update(['is_primary' => true]);
                $property->update(['foto' => $nextPhoto->photo_path]);
            } else {
                $property->update(['foto' => null]);
            }
        }

        return back()->with('success', 'Foto kost berhasil dihapus!');
    }

    public function destroy(Property $property)
    {
        foreach ($property->photos as $photo) {
            if ($photo->photo_path) {
                Storage::disk('public')->delete($photo->photo_path);
            }
        }

        if ($property->foto) {
            Storage::disk('public')->delete($property->foto);
        }

        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Properti berhasil dihapus!');
    }
}