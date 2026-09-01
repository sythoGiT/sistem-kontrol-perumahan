<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'akun_referensi_id',
        'keterangan',
        'nominal',
        'dari',
        'untuk',
        'minggu_ke',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function akunReferensi()
    {
        return $this->belongsTo(AkunReferensi::class);
    }

    public function rekening(): BelongsTo
    {
        return $this->belongsTo(AkunReferensi::class, 'rekening_id');
    }

    public function creator(): BelongsTo   {
        return $this->belongsTo(User::class, 'created_by');
    }
}