<?php

namespace App\Http\Controllers;

use App\Models\ProgressUnit;
use App\Http\Requests\StoreLogKeluarRequest;
use App\Http\Requests\StoreLogMasukRequest;
use App\Models\LogKeluarHarian;
use App\Models\LogMasukGudang;
use App\Models\Material;
use App\Models\Unit;
use App\Services\StokGudangService;
use App\Services\MaterialConsumptionService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Http\Requests\UpdateLogKeluarRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LogGudangController extends Controller
{
    public function index(Request $request)
    {
        $stokService = new StokGudangService();
        $isSuperAdmin = Auth::user()?->hasRole('Super Admin') ?? false;
        $canEdit = Auth::user()?->hasAnyRole(['Super Admin', 'Admin']) ?? false;
        $tab = $request->input('tab', 'masuk');

        $buildLog = function (string $jenis) use ($request, $isSuperAdmin) {
            $isMasuk = $jenis === 'masuk';
            $perPage = $request->input($isMasuk ? 'per_page_masuk' : 'per_page_keluar', 10);
            $search  = $request->input($isMasuk ? 'search_masuk' : 'search_keluar');

            $query = $isMasuk
                ? LogMasukGudang::with('material')
                : LogKeluarHarian::with(['material', 'unit']);

            if ($isSuperAdmin) {
                $query = $query->withTrashed()->with('latestHistory.user');
            }

            if ($search) {
                $query->where(function ($q) use ($search, $isMasuk) {
                    if ($isMasuk) {
                        $q->where('supplier', 'like', "%{$search}%");
                    } else {
                        $q->whereHas('unit', fn ($q2) => $q2->where('nama_unit', 'like', "%{$search}%"));
                    }

                    $q->orWhereHas('material', fn ($q2) => $q2->where('nama_material', 'like', "%{$search}%"));
                });
            }

            $pageName  = $isMasuk ? 'page_masuk' : 'page_keluar';
            $paginated = $query->orderByDesc('tanggal')->paginate((int) $perPage, ['*'], $pageName)->withQueryString();

            $items = collect($paginated->items())->map(function ($log) use ($isSuperAdmin) {
                $row = $log->toArray();

                if ($isSuperAdmin) {
                    $latestHistory = $log->latestHistory;
                    $row['row_status'] = $log->deleted_at
                        ? 'deleted'
                        : ($latestHistory && $latestHistory->action === 'update' ? 'edited' : null);
                    $row['row_status_label'] = $row['row_status'] === 'deleted'
                        ? 'Dihapus'
                        : ($row['row_status'] === 'edited' ? 'Diedit' : null);
                    $row['row_status_by'] = $latestHistory?->user?->name;
                    $row['row_status_at'] = $latestHistory?->created_at
                        ?->setTimezone('Asia/Jakarta')
                        ?->format('Y-m-d H:i:s');
                }

                return $row;
            });

            return [
                'items'      => $items,
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page'    => $paginated->lastPage(),
                    'total'        => $paginated->total(),
                ],
                'filters' => [
                    'per_page' => $perPage,
                    'search'   => $search,
                ],
            ];
        };

        return Inertia::render('LogGudang/Index', [
            'masuk' => $tab === 'masuk'
                ? fn () => $buildLog('masuk')
                : Inertia::lazy(fn () => $buildLog('masuk')),
            'keluar' => $tab === 'keluar'
                ? fn () => $buildLog('keluar')
                : Inertia::lazy(fn () => $buildLog('keluar')),
           'materials' => fn () => (function () use ($stokService) {
                $movingAvg = $stokService->hitungMovingAverage(); // panggil SEKALI di luar loop

                return Material::orderBy('nama_material')
                    ->get(['id', 'kode_material as kode', 'nama_material as nama', 'satuan'])
                    ->map(function ($m) use ($movingAvg) {
                        $data = $movingAvg->get($m->id, ['sisa_stok' => 0, 'harga_rata_rata' => 0]);

                        return [
                            'id'             => $m->id,
                            'kode'           => $m->kode,
                            'nama'           => $m->nama,
                            'satuan'         => $m->satuan,
                            'harga_terakhir' => $data['harga_rata_rata'],
                        ];
                    });
            })(),
            'units'   => fn () => Unit::orderBy('nama_unit')->get(['id', 'nama_unit', 'zona']),
            'stok'    => fn () => $stokService->stokSemuaMaterial(),
            'canEdit' => $canEdit,
            'tab'     => $tab,
        ]);
    }

    public function history()
    {
        $histories = \App\Models\LogGudangHistory::with('user.roles')
            ->orderByDesc('created_at')
            ->take(100)
            ->get();

        $materials = Material::pluck('nama_material', 'id')->toArray();
        $units = Unit::pluck('nama_unit', 'id')->toArray();

        $formatted = $histories->map(function ($h) use ($materials, $units) {
            $details = [];
            $actionWord = '';
            
            switch ($h->action) {
                case 'create':
                    $actionWord = 'Menambahkan';
                    break;
                case 'update':
                    $actionWord = 'Mengubah';
                    break;
                case 'delete':
                    $actionWord = 'Menghapus';
                    break;
            }

            $logTypeWord = $h->tipe_log === 'masuk' ? 'Log Masuk' : 'Log Keluar';
            
            $data = $h->action === 'delete' ? $h->data_lama : $h->data_baru;
            $materialName = $materials[$data['material_id'] ?? null] ?? 'Material Tidak Diketahui';
            
            $summary = "{$actionWord} {$logTypeWord} - {$materialName}";

            if ($h->action === 'update') {
                $diff = [];
                $keysToCompare = [
                    'tanggal' => 'Tanggal',
                    'supplier' => 'Supplier',
                    'unit_id' => 'Unit',
                    'material_id' => 'Material',
                    'qty' => 'Qty',
                    'harga_satuan' => 'Harga Satuan',
                    'harga' => 'Harga',
                    'total_harga' => 'Total Harga',
                    'total' => 'Total',
                    'keterangan' => 'Keterangan'
                ];

                foreach ($keysToCompare as $key => $label) {
                    $oldVal = $h->data_lama[$key] ?? null;
                    $newVal = $h->data_baru[$key] ?? null;

                    // Normalisasi null & string kosong
                    $oldValClean = ($oldVal === null || $oldVal === '') ? null : $oldVal;
                    $newValClean = ($newVal === null || $newVal === '') ? null : $newVal;
                    if ($oldValClean === $newValClean) continue;

                    // Bandingkan tanggal (hanya format YYYY-MM-DD)
                    if ($key === 'tanggal') {
                        $oldDate = $oldVal ? substr($oldVal, 0, 10) : null;
                        $newDate = $newVal ? substr($newVal, 0, 10) : null;
                        if ($oldDate === $newDate) continue;
                    }

                    // Bandingkan numerik
                    if (is_numeric($oldVal) && is_numeric($newVal)) {
                        if (floatval($oldVal) === floatval($newVal)) continue;
                    } else {
                        if ($oldVal === $newVal) continue;
                    }

                    if ($key === 'material_id') {
                        $oldVal = $materials[$oldVal] ?? "ID $oldVal";
                        $newVal = $materials[$newVal] ?? "ID $newVal";
                    } elseif ($key === 'unit_id') {
                        $oldVal = $units[$oldVal] ?? "ID $oldVal";
                        $newVal = $units[$newVal] ?? "ID $newVal";
                    }

                    if (in_array($key, ['harga_satuan', 'harga', 'total_harga', 'total'])) {
                        $oldVal = 'Rp ' . number_format(floatval($oldVal ?? 0), 0, ',', '.');
                        $newVal = 'Rp ' . number_format(floatval($newVal ?? 0), 0, ',', '.');
                    }

                    if ($oldVal === null || $oldVal === '') {
                        $diff[] = "Mengisi {$label}: \"{$newVal}\"";
                    } elseif ($newVal === null || $newVal === '') {
                        $diff[] = "Menghapus {$label} (sebelumnya: \"{$oldVal}\")";
                    } else {
                        $diff[] = "Mengubah {$label} dari \"{$oldVal}\" menjadi \"{$newVal}\"";
                    }
                }
                $details = $diff;
            } else {
                $info = [];
                $info[] = "Tanggal: " . (is_array($data) && isset($data['tanggal']) ? substr($data['tanggal'], 0, 10) : '-');
                if ($h->tipe_log === 'masuk') {
                    $info[] = "Supplier: " . ($data['supplier'] ?? '-');
                } else {
                    $unitName = $units[$data['unit_id'] ?? null] ?? 'Unit Tidak Diketahui';
                    $info[] = "Unit: " . $unitName;
                }
                $info[] = "Qty: " . ($data['qty'] ?? 0);
                
                $hargaKey = $h->tipe_log === 'masuk' ? 'harga_satuan' : 'harga';
                $totalKey = $h->tipe_log === 'masuk' ? 'total_harga' : 'total';
                
                $hargaVal = 'Rp ' . number_format(floatval($data[$hargaKey] ?? 0), 0, ',', '.');
                $totalVal = 'Rp ' . number_format(floatval($data[$totalKey] ?? 0), 0, ',', '.');
                
                $info[] = "Harga: " . $hargaVal;
                $info[] = "Total: " . $totalVal;
                
                if (!empty($data['keterangan'])) {
                    $info[] = "Keterangan: " . $data['keterangan'];
                }
                $details = $info;
            }

            return [
                'id' => $h->id,
                'user_name' => $h->user->name ?? 'System/Deleted User',
                'user_role' => $h->user ? $h->user->roles->pluck('name')->first() : '-',
                'tipe_log' => $h->tipe_log,
                'action' => $h->action,
                'summary' => $summary,
                'details' => $details,
                'created_at' => $h->created_at->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json($formatted);
    }

    public function storeMasuk(StoreLogMasukRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $logMasuk = LogMasukGudang::create([...$data, 'created_by' => Auth::id()]);

            $akunPembelianAset = \App\Models\AkunReferensi::where('kode_akun', '201')->value('id');

            \App\Models\KasKeluar::create([
                'tanggal'           => $data['tanggal'],
                'akun_referensi_id' => $akunPembelianAset,
                'keterangan'        => 'Pembelian material: ' . ($data['supplier'] ?? '-'),
                'qty'               => $data['qty'],
                'nominal_per_unit'  => $data['harga_satuan'],
                'total'             => $data['total_harga'],
                'penerima'          => $data['supplier'] ?? null,
                'created_by'        => Auth::id(),
            ]);
        });

        return back()->with('success', 'Log masuk berhasil ditambahkan.');
    }

    public function updateMasuk(StoreLogMasukRequest $request, LogMasukGudang $logMasuk)
    {
        $logMasuk->update($request->validated());

        return back()->with('success', 'Log masuk berhasil diperbarui.');
    }

    public function destroyMasuk(LogMasukGudang $logMasuk)
    {
        $logMasuk->delete();

        return back()->with('success', 'Log masuk berhasil dihapus.');
    }

    public function storeKeluar(StoreLogKeluarRequest $request)
    {
        $data = $request->validated();

        $unitIds    = $data['unit_ids'];
        $jumlahUnit = count($unitIds);
        $qtyPerUnit = round($data['qty'] / $jumlahUnit, 4);
        $harga      = $data['harga'];

        DB::transaction(function () use ($unitIds, $data, $qtyPerUnit, $harga) {
            foreach ($unitIds as $unitId) {
                LogKeluarHarian::create([
                    'tanggal'     => $data['tanggal'],
                    'unit_id'     => $unitId,
                    'material_id' => $data['material_id'],
                    'qty'         => $qtyPerUnit,
                    'harga'       => $harga,
                    'total'       => round($qtyPerUnit * $harga, 2),
                    'keterangan'  => $data['keterangan'] ?? null,
                    'created_by'  => Auth::id(),
                ]);

                $this->syncProgressStatus($unitId);
            }
        });

        $pesan = $jumlahUnit > 1
            ? "Log keluar berhasil ditambahkan ke {$jumlahUnit} unit."
            : 'Log keluar berhasil ditambahkan.';

        return back()->with('success', $pesan);
    }

    public function updateKeluar(UpdateLogKeluarRequest $request, LogKeluarHarian $logKeluar)
    {
        $data = $request->validated();

        $logKeluar->update($data);

        $this->syncProgressStatus($data['unit_id']);

        return back()->with('success', 'Log keluar berhasil diperbarui.');
    }

    public function destroyKeluar(LogKeluarHarian $logKeluar)
    {
        $unitId = $logKeluar->unit_id;

        $logKeluar->delete();

        $this->syncProgressStatus($unitId);

        return back()->with('success', 'Log keluar berhasil dihapus.');
    }

    private function syncProgressStatus(int $unitId): void
    {
        $unit = Unit::findOrFail($unitId);

        $progressTerakhir = ProgressUnit::where('unit_id', $unit->id)
            ->latest('tanggal_update')
            ->first();

        if ($progressTerakhir) {
            $hasil = (new MaterialConsumptionService())->evaluasiUnit(
                $unit,
                $progressTerakhir->progress_percent
            );

            $progressTerakhir->update([
    'status_material' => $hasil['status'],
    'detail_material' => $hasil['detail'],
]);
        }
    }
}
