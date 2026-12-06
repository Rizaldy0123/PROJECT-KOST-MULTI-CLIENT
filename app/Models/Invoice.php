<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $table = 'invoices';

    protected $fillable = [
        'client_id',
        'room_assignment_id',
        'contract_extension_id',
        'jenis_tagihan',
        'jumlah',
        'tanggal_jatuh_tempo',
        'status',
    ];

    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
        'jumlah' => 'decimal:2',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(
            Contract::class,
            'room_assignment_id'
        );
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'invoice_id'
        );
    }

    public function extension(): BelongsTo
    {
        return $this->belongsTo(
            ContractExtension::class,
            'contract_extension_id'
        );
    }

    public function getTotalDibayarAttribute(): float
    {
        return (float) $this->payments()
            ->where('status', 'diverifikasi')
            ->sum('jumlah');
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(
            0,
            (float) $this->jumlah - $this->total_dibayar
        );
    }
}
