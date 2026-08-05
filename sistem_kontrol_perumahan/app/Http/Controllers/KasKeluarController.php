<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKasKeluarRequest;
use App\Models\AkunReferensi;
use App\Models\KasKeluar;
use App\Models\Material;
use App\Services\KasKeluarService;
use App\Models\Unit;
use Inertia\Inertia;

class KasKeluarController extends Controller
{
    public function __construct(protected KasKeluarService $service) {}

    public function index()
    {
        $kasKeluar = KasKeluar::with('akunReferensi')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($item) => [
                ...$item->toArray(),
                'lampiran_url' => $item->lampiran_path ? asset('storage/' . $item->lampiran_path) : null,
            ]);

        return Inertia::render('Finance/KasKeluar', [
            'kasKeluar' => $kasKeluar,
            'akunOptions' => AkunReferensi::keluar()->orderBy('kode_akun')->get(['id', 'kode_akun', 'nama_akun']),
            'unitOptions' => Unit::orderBy('nama_unit')->get(['id', 'nama_unit']),
        ]);
    }

    public function store(StoreKasKeluarRequest $request)
    {
        $this->service->create($request->validated(), $request->file('lampiran'));

        return redirect()->back()->with('success', 'Kas keluar berhasil dicatat.');
    }

    public function update(StoreKasKeluarRequest $request, KasKeluar $kasKeluar)
    {
        // Lempar request file ke service biar di-handle replace lampirannya
        $this->service->update($kasKeluar, $request->validated(), $request->file('lampiran'));

        return redirect()->back()->with('success', 'Kas keluar berhasil diperbarui.');
    }

    public function destroy(KasKeluar $kasKeluar)
    {
        // Hapus data dan file lampiran dari storage akan di-handle di service
        $this->service->delete($kasKeluar);

        return redirect()->back()->with('success', 'Kas keluar berhasil dihapus.');
    }
}