<?php

namespace App\Services;

use App\Models\KasKeluar;
use App\Models\LogMasukGudang;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasKeluarService
{
    public function create(array $data, ?UploadedFile $lampiran = null): KasKeluar
    {
        return DB::transaction(function () use ($data, $lampiran) {
            $qty = (float) $data['qty'];
            $nominalPerUnit = (float) $data['nominal_per_unit'];
            $isPembelianMaterial = (bool) ($data['is_pembelian_material'] ?? false);

            $lampiranPath = null;
            if ($lampiran) {
                $lampiranPath = $lampiran->store('lampiran-kas-keluar', 'public');
            }

            $kasKeluar = KasKeluar::create([
                'tanggal' => $data['tanggal'],
                'akun_referensi_id' => $data['akun_referensi_id'],
                'unit' => $data['unit'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
                'qty' => $qty,
                'satuan' => $data['satuan'] ?? null,
                'nominal_per_unit' => $nominalPerUnit,
                'total' => $qty * $nominalPerUnit,
                'metode_bayar' => $data['metode_bayar'],
                'penerima' => $data['penerima'] ?? null,
                'lampiran_path' => $lampiranPath,
                'is_pembelian_material' => $isPembelianMaterial,
                'material_id' => $isPembelianMaterial ? $data['material_id'] : null,
                'created_by' => Auth::id(),
            ]);

            // Kalau ditandai sebagai pembelian material, otomatis catat juga
            // di Log Masuk Gudang supaya stok gudang ikut ke-update.
            if ($isPembelianMaterial) {
                LogMasukGudang::create([
                    'tanggal' => $data['tanggal'],
                    'supplier' => $data['penerima'] ?: 'Pembelian via Kas Keluar',
                    'material_id' => $data['material_id'],
                    'qty' => $qty,
                    'harga_satuan' => $nominalPerUnit,
                    'total_harga' => round($qty * $nominalPerUnit, 2),
                    'keterangan' => 'Otomatis dari Kas Keluar #' . $kasKeluar->id
                        . (!empty($data['keterangan']) ? ' — ' . $data['keterangan'] : ''),
                    'created_by' => Auth::id(),
                    'kas_keluar_id' => $kasKeluar->id,
                ]);
            }

            return $kasKeluar;
        });
    }
}