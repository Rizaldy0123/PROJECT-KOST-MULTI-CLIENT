<?php

namespace App\Models;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use BelongsToClient;

    protected $table = 'properties';

    protected $fillable = [
        'client_id',
        'nama_properti',
        'alamat',
        'deskripsi',
        'status',
        'foto',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'property_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PropertyPhoto::class, 'property_id')
            ->orderByDesc('is_primary')
            ->orderBy('id');
    }

    // Mengambil URL foto cover properti (prioritas foto utama di property_photos, fallback ke kolom foto)
    public function getCoverPhotoUrlAttribute(): ?string
    {
        $firstPhoto = $this->photos->first();
        if ($firstPhoto) {
            return Room::resolvePhotoUrl($firstPhoto->photo_path);
        }

        return Room::resolvePhotoUrl($this->foto);
    }
}