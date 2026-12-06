<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $table = 'rooms';

    protected $fillable = [
        'property_id',
        'tipe_kamar_id',
        'nomor_kamar',
        'lantai',
        'harga',
        'fasilitas',
        'status',
        'foto',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'tipe_kamar_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(RoomPhoto::class, 'room_id')
            ->orderByDesc('is_primary')
            ->orderBy('id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'room_id');
    }

    public function maintenanceTickets(): HasMany
    {
        return $this->hasMany(MaintenanceTicket::class, 'room_id');
    }

    // Helper untuk membentuk URL foto yang valid dari berbagai format path (URL, public/, atau storage/)
    public static function resolvePhotoUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');

        // Jika sudah diawali 'storage/'
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        // Jika file tersimpan langsung di folder public/ (misal: public/uploads/foto.jpg)
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        // Default: file tersimpan di storage/app/public/ (diakses via symlink public/storage/)
        return asset('storage/' . $cleanPath);
    }

    // Mengambil URL foto utama kamar:
    // 1. Prioritas foto dari tabel room_photos
    // 2. Fallback ke kolom rooms.foto (jika ada)
    // 3. Fallback ke foto properti induk (properties.foto / gambar / image)
    public function getCoverPhotoUrlAttribute(): ?string
    {
        $firstPhoto = $this->photos->first();
        if ($firstPhoto) {
            return self::resolvePhotoUrl($firstPhoto->photo_path);
        }

        if ($this->foto) {
            return self::resolvePhotoUrl($this->foto);
        }

        if ($this->property) {
            $propertyPhoto = $this->property->foto
                ?? $this->property->gambar
                ?? $this->property->image
                ?? null;

            if ($propertyPhoto) {
                return self::resolvePhotoUrl($propertyPhoto);
            }
        }

        return null;
    }

    // Sinkronisasi status kamar otomatis berdasarkan kontrak aktif
    public function syncStatusFromContracts(): void
    {
        if ($this->status === 'perbaikan') {
            return;
        }

        $hasActiveContract = $this->contracts()
            ->whereIn('status', ['menunggu', 'aktif'])
            ->exists();

        $this->update([
            'status' => $hasActiveContract ? 'terisi' : 'tersedia',
        ]);
    }
}
