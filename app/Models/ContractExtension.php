<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractExtension extends Model
{
    protected $fillable = [
        'contract_id',
        'tanggal_akhir_lama',
        'tanggal_akhir_baru',
        'durasi_tambahan',
        'total_biaya',
        'status',
    ];

    protected $casts = [
        'tanggal_akhir_lama' => 'date',
        'tanggal_akhir_baru' => 'date',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
