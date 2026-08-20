<?php

namespace App\Http\Controllers;

use App\Models\AkunReferensi;
use App\Models\MutasiKas;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class MutasiKasController extends Controller
{
    public function index()
    {
        $mutasiKas = MutasiKas::with(['rekeningAsal', 'rekeningTujuan', 'creator'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $rekeningOptions = AkunReferensi::where('tipe_akun', 'kas_dan_setara_kas')->get(['id', 'nama_akun']);

        return Inertia::render('Finance/MutasiKas', [
            'mutasiKas' => $mutasiKas,
            'rekeningOptions' => $rekeningOptions,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'rekening_asal_id' => ['required', 'exists:akun_referensis,id', 'different:rekening_tujuan_id'],
            'rekening_tujuan_id' => ['required', 'exists:akun_referensis,id', 'different:rekening_asal_id'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'rekening_asal_id.different' => 'Rekening asal dan tujuan tidak boleh sama.',
            'rekening_tujuan_id.different' => 'Rekening asal dan tujuan tidak boleh sama.',
        ]);

        $validated['created_by'] = Auth::id();

        MutasiKas::create($validated);

        return redirect()->back()->with('success', 'Mutasi kas berhasil dicatat.');
    }

    public function destroy(MutasiKas $mutasiKas)
    {
        $mutasiKas->delete();
        return redirect()->back()->with('success', 'Mutasi kas berhasil dihapus.');
    }
}
