<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\MatrixProgress;
use App\Models\LogKeluarHarian;
use App\Models\LogMasukGudang;
use App\Models\KasMasuk;
use App\Models\KasKeluar;
use App\Models\AkunReferensi;
use App\Services\StokGudangService;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct(protected StokGudangService $stokService) {}

   public function index()
{
    $user = auth()->user();
    $canOperasional = $user->hasAnyRole(['Super Admin', 'Admin', 'Owner']);
    $canKeuangan    = $user->hasAnyRole(['Super Admin', 'Admin Keuangan', 'Owner']);

    $data = [
        'canOperasional' => $canOperasional,
        'canKeuangan'    => $canKeuangan,
    ];

    if ($canOperasional) {
        $data = array_merge($data, $this->dataOperasional());
    }

    if ($canKeuangan) {
        $data = array_merge($data, $this->dataKeuangan());
    }

    return Inertia::render('Dashboard/Index', $data);
}

private function dataOperasional(): array
{
    $units = Unit::with(['latestProgress'])->get();

    $matrixSorted = MatrixProgress::with('details')->orderBy('batas_atas')->get();

    $running = [];
    $cumulativeByBatasAtas = [];

    foreach ($matrixSorted as $m) {
        foreach ($m->details as $d) {
            $running[$d->material_id] = ($running[$d->material_id] ?? 0) + (float) $d->qty_standar;
        }
        $cumulativeByBatasAtas[$m->batas_atas] = $running;
    }

    $batasAtasList = $matrixSorted->pluck('batas_atas')->sort()->values();

    $aktualByUnit = LogKeluarHarian::selectRaw('unit_id, material_id, SUM(qty) as total_qty')
        ->groupBy('unit_id', 'material_id')
        ->get()
        ->groupBy('unit_id');

    $computeStatusMaterial = function (Unit $u) use ($cumulativeByBatasAtas, $batasAtasList, $aktualByUnit) {
        $progress = (float) ($u->latestProgress?->progress_percent ?? 0);

        if ($progress >= 100) {
            return 'Selesai';
        }

        if ($cumulativeByBatasAtas === []) {
            return 'Aman';
        }

        $currentBatasAtas = $batasAtasList->first(fn ($b) => $b >= $progress) ?? $batasAtasList->last();
        $standarMap = $cumulativeByBatasAtas[$currentBatasAtas] ?? [];

        if ($standarMap === []) {
            return 'Aman';
        }

        $aktualMap = ($aktualByUnit[$u->id] ?? collect())->keyBy('material_id');

        $maxRatio = 0;
        foreach ($standarMap as $materialId => $standarQty) {
            if ($standarQty <= 0) {
                continue;
            }
            $aktualQty = (float) ($aktualMap[$materialId]->total_qty ?? 0);
            $ratio = ($aktualQty / $standarQty) * 100;
            $maxRatio = max($maxRatio, $ratio);
        }

        if ($maxRatio > 120) {
            return 'Boros';
        }
        if ($maxRatio > 100) {
            return 'Warning';
        }
        return 'Aman';
    };

    $monitoring = $units->mapWithKeys(function (Unit $unit) {
        $detail = $unit->latestProgress?->detail_material ?? [];

        $rows = collect($detail)->map(fn ($d) => [
            'nama_material' => $d['material'],
            'standar'       => $d['qty_standar'],
            'aktual'        => $d['qty_aktual'],
            'analisa'       => strtoupper($d['status']),
        ])->all();

        return [$unit->id => $rows];
    });

    $rows = $units->map(function (Unit $u) use ($computeStatusMaterial) {
        $progress = (int) ($u->latestProgress?->progress_percent ?? 0);

        return [
            'id'             => $u->id,
            'nama_unit'      => $u->nama_unit,
            'zona'           => $u->zona,
            'tukang'         => $u->tukang,
            'progress'       => $progress,
            'status'         => $u->status,
            'statusMaterial' => $computeStatusMaterial($u),
        ];
    });

    return [
        'kpiOperasional' => [
            'totalUnit'   => $units->count(),
            'unitAktif'   => $units->where('status', 'Aktif')->count(),
            'unitDiinput' => $units->filter(fn ($u) => $u->latestProgress !== null)->count(),
            'unitSelesai' => $rows->where('statusMaterial', 'Selesai')->count(),
            'unitWarning' => $rows->where('statusMaterial', 'Warning')->count(),
            'unitBoros'   => $rows->where('statusMaterial', 'Boros')->count(),
        ],
        'rows'       => $rows,
        'monitoring' => $monitoring,
    ];
}

/**
 * Data keuangan untuk dashboard.
 *
 * PENTING: sumber data di sini HARUS sinkron dengan NeracaService, supaya
 * angka "Total Modal Masuk", "Total Pengeluaran", dan "Saldo Kas" di
 * dashboard selalu sama dengan halaman Neraca. Karena itu di sini kita
 * baca dari tabel kas_masuks & kas_keluars (bukan log gudang), dan pakai
 * akun_referensis.tipe_neraca untuk membedakan jenis akun — persis seperti
 * logika di App\Services\NeracaService::calculate().
 */
private function dataKeuangan(): array
{
    $today = now();
    $bulanIni = Carbon::now();

    // ===== Angka level proyek (mengikuti definisi NeracaService per hari ini) =====

    // Total seluruh kas masuk & kas keluar sampai hari ini (untuk Saldo Kas / kas_setara_kas)
    $totalKasMasukAll = (float) KasMasuk::where('tanggal', '<=', $today)->sum('nominal');
    $totalKasKeluarAll = (float) KasKeluar::where('tanggal', '<=', $today)->sum('total');
    $saldoKas = $totalKasMasukAll - $totalKasKeluarAll;

    // Total Modal Masuk = kas masuk yang akunnya bertipe 'modal' (sama seperti modal_disetor di Neraca)
    $modalAkunIds = AkunReferensi::where('tipe_neraca', 'modal')->pluck('id');
    $totalModalMasuk = (float) KasMasuk::whereIn('akun_referensi_id', $modalAkunIds)
        ->where('tanggal', '<=', $today)
        ->sum('nominal');

    // Total Pengeluaran = seluruh kas keluar proyek (bukan log gudang)
    $totalPengeluaran = $totalKasKeluarAll;

    // Pengeluaran bulan berjalan (kas keluar riil bulan ini, bukan log gudang)
    $pengeluaranBulanIni = (float) KasKeluar::whereMonth('tanggal', $bulanIni->month)
        ->whereYear('tanggal', $bulanIni->year)
        ->sum('total');

    // ===== Metrik material/gudang (tetap dari modul gudang, bukan kas) =====

    $nilaiMaterialMasuk = (float) LogMasukGudang::whereMonth('tanggal', $bulanIni->month)
        ->whereYear('tanggal', $bulanIni->year)
        ->sum(\DB::raw('qty * harga_satuan'));

    $totalMaterialKeluar = (float) LogKeluarHarian::sum('total');
    $sisaMaterialKeluar = collect($this->stokService->getStokGudang())
        ->sum(fn ($item) => (float) ($item['nilai_rupiah'] ?? 0));

    // ===== Tren Cashflow Mingguan (dari kas_masuks / kas_keluars, bulan berjalan) =====

    $startOfMonth = $bulanIni->copy()->startOfMonth();
    $endOfMonth = $bulanIni->copy()->endOfMonth();

    $masukPerWeek = KasMasuk::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
        ->get(['tanggal', 'nominal'])
        ->groupBy(function ($item) {
            return Carbon::parse($item->tanggal)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        })
        ->map(fn ($items) => $items->sum(fn ($item) => (float) $item->nominal))
        ->toArray();

    $keluarPerWeek = KasKeluar::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
        ->get(['tanggal', 'total'])
        ->groupBy(function ($item) {
            return Carbon::parse($item->tanggal)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        })
        ->map(fn ($items) => $items->sum(fn ($item) => (float) $item->total))
        ->toArray();

    $weekKeys = collect(array_keys($masukPerWeek))
        ->merge(array_keys($keluarPerWeek))
        ->unique()
        ->sort()
        ->values()
        ->all();

    $cashflowWeekly = array_map(function ($weekStart) use ($masukPerWeek, $keluarPerWeek) {
        $start = Carbon::parse($weekStart);
        $end = $start->copy()->endOfWeek(Carbon::MONDAY);
        $masuk = $masukPerWeek[$weekStart] ?? 0;
        $keluar = $keluarPerWeek[$weekStart] ?? 0;

        return [
            'weekLabel' => sprintf(
                'Minggu %s (%s - %s)',
                $start->weekOfYear,
                $start->translatedFormat('d M'),
                $end->translatedFormat('d M'),
            ),
            'masuk'  => $masuk,
            'keluar' => $keluar,
            'saldo'  => $masuk - $keluar,
        ];
    }, $weekKeys);

    // ===== Akun Pengeluaran Terbesar (group by akun referensi, bukan material) =====

    $topPengeluaran = KasKeluar::query()
        ->selectRaw('akun_referensi_id, SUM(total) as total_pengeluaran')
        ->with('akunReferensi')
        ->groupBy('akun_referensi_id')
        ->orderByDesc('total_pengeluaran')
        ->take(5)
        ->get()
        ->map(fn ($item) => [
            'nama'  => $item->akunReferensi?->nama_akun ?? 'Tidak diketahui',
            'total' => (float) $item->total_pengeluaran,
        ])
        ->all();

    return [
        'kpiKeuangan' => [
            'pengeluaranBulanIni' => $pengeluaranBulanIni,
            'saldoBulanIni'       => $saldoKas,
            'totalModalMasuk'     => $totalModalMasuk,
            'totalPengeluaran'    => $totalPengeluaran,
            'saldoKas'            => $saldoKas,
            'nilaiMaterialMasuk'  => $nilaiMaterialMasuk,
            'totalMaterialKeluar' => $totalMaterialKeluar,
            'sisaMaterialKeluar'  => $sisaMaterialKeluar,
        ],
        'cashflowWeekly' => $cashflowWeekly,
        'topPengeluaran' => $topPengeluaran,
        'stokGudang'     => $this->stokService->getStokGudang(),
    ];
}
}