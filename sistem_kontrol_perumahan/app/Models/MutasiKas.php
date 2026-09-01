<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiKas extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function rekeningAsal(): BelongsTo
    {
        return $this->belongsTo(AkunReferensi::class, 'rekening_asal_id');
    }

    public function rekeningTujuan(): BelongsTo
    {
        return $this->belongsTo(AkunReferensi::class, 'rekening_tujuan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
