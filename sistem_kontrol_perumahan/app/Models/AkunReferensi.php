<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AkunReferensi extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'kategori',
        'jenis',
        'tipe_akun',
        'parent_id',
        'tipe_neraca',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function histories()
    {
        return $this->hasMany(AkunReferensiHistory::class)->latest();
    }

    public function parent()
    {
        return $this->belongsTo(AkunReferensi::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(AkunReferensi::class, 'parent_id')->orderBy('kode_akun');
    }

    public function scopeMasuk($query)
    {
        return $query->where('jenis', 'masuk');
    }

    public function scopeKeluar($query)
    {
        return $query->where('jenis', 'keluar');
    }
}