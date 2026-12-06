<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $table = 'contracts';


    protected $fillable = [
        'room_id',
        'client_id',
        'client_user_id',
        'start_date',
        'end_date',
        'harga_sewa',
        'status',
    ];

    protected $casts = [
        'harga_sewa' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];


    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(ClientUser::class, 'client_user_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(
            Invoice::class,
            'room_assignment_id'
        );
    }

    public function extensions(): HasMany
    {
        return $this->hasMany(
            ContractExtension::class,
            'contract_id'
        );
    }

    /**
     * Kontrak hanya bisa diedit jika masih menunggu
     * dan belum ada pembayaran yang dikirim.
     */
    public function canBeEditedByTenant(): bool
    {
        if ($this->status !== 'menunggu') {
            return false;
        }

        return !$this->invoices()
            ->whereHas('payments', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'diverifikasi'
                ]);
            })
            ->exists();
    }

    /**
     * Kontrak bisa diperpanjang jika masih aktif
     * dan belum mencapai tanggal akhir.
     */
    public function canBeExtended(): bool
    {
        return $this->status === 'aktif'
            && today()->lt($this->end_date->startOfDay());
    }
}
