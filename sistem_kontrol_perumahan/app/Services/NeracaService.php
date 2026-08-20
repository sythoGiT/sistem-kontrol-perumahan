<?php
namespace App\Services;

use App\Models\LogMasukGudang;
use App\Models\LogKeluarHarian;
use App\Models\AkunReferensi;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;

class NeracaService
{
    private function getAccountBalance($akun, $perTanggal, $startDate = null)
    {
        // Tentukan normal balance
        $isDebitNormal = in_array($akun->tipe_akun, [
            'kas_dan_setara_kas', 'piutang_usaha', 'piutang_karyawan',
            'persediaan', 'asset_lancar', 'asset_tetap',
            'beban_operasional', 'beban_non_operasional'
        ]);

        $qKasMasuk = DB::table('kas_masuks')->where('akun_referensi_id', $akun->id);
        $qKasKeluar = DB::table('kas_keluars')->where('akun_referensi_id', $akun->id);
        $qJurnal = JournalEntry::where('account_id', $akun->id);

        if ($startDate) {
            $qKasMasuk->whereBetween('tanggal', [$startDate, $perTanggal]);
            $qKasKeluar->whereBetween('tanggal', [$startDate, $perTanggal]);
            $qJurnal->whereBetween('tanggal', [$startDate, $perTanggal]);
        } else {
            $qKasMasuk->where('tanggal', '<=', $perTanggal);
            $qKasKeluar->where('tanggal', '<=', $perTanggal);
            $qJurnal->where('tanggal', '<=', $perTanggal);
        }

        $totalKasMasuk = (float) $qKasMasuk->sum('nominal'); // Kas masuk -> akun di Kredit
        $totalKasKeluar = (float) $qKasKeluar->sum('total'); // Kas keluar -> akun di Debit
        
        $jurnalDebit = (float) $qJurnal->sum('debit');
        $jurnalCredit = (float) $qJurnal->sum('credit');

        $totalDebit = $totalKasKeluar + $jurnalDebit;
        $totalCredit = $totalKasMasuk + $jurnalCredit;

        return $isDebitNormal ? ($totalDebit - $totalCredit) : ($totalCredit - $totalDebit);
    }

    private function generateReport(string $endDate, ?string $startDate = null): array
    {
        // ===== KAS & SETARA KAS =====
        $kasAccounts = AkunReferensi::where('tipe_akun', 'kas_dan_setara_kas')->get();
        $kasSetaraKasDetails = [];
        $kasSetaraKas = 0;

        foreach ($kasAccounts as $akun) {
            $qKasMasuk = DB::table('kas_masuks')->where('rekening_id', $akun->id);
            $qKasKeluar = DB::table('kas_keluars')->where('rekening_id', $akun->id);
            $qMutasiMasuk = DB::table('mutasi_kas')->where('rekening_tujuan_id', $akun->id);
            $qMutasiKeluar = DB::table('mutasi_kas')->where('rekening_asal_id', $akun->id);

            if ($startDate) {
                $qKasMasuk->whereBetween('tanggal', [$startDate, $endDate]);
                $qKasKeluar->whereBetween('tanggal', [$startDate, $endDate]);
                $qMutasiMasuk->whereBetween('tanggal', [$startDate, $endDate]);
                $qMutasiKeluar->whereBetween('tanggal', [$startDate, $endDate]);
            } else {
                $qKasMasuk->where('tanggal', '<=', $endDate);
                $qKasKeluar->where('tanggal', '<=', $endDate);
                $qMutasiMasuk->where('tanggal', '<=', $endDate);
                $qMutasiKeluar->where('tanggal', '<=', $endDate);
            }

            $saldo = (float) $qKasMasuk->sum('nominal') 
                   - (float) $qKasKeluar->sum('total') 
                   + (float) $qMutasiMasuk->sum('nominal') 
                   - (float) $qMutasiKeluar->sum('nominal');

            if ($saldo != 0 || true) { // Always show Kas accounts even if 0, or just if != 0. Let's do if != 0
                if (abs($saldo) > 0.001) {
                    $kasSetaraKasDetails[] = [
                        'kode_akun' => $akun->kode_akun,
                        'nama_akun' => $akun->nama_akun,
                        'saldo' => $saldo,
                    ];
                }
            }
            $kasSetaraKas += $saldo;
        }

        // ===== PERSEDIAAN MATERIAL (Gudang) =====
        $qGudangMasuk = DB::table('log_masuk_gudang');
        $qGudangKeluar = DB::table('log_keluar_harian');
        if ($startDate) {
            $qGudangMasuk->whereBetween('tanggal', [$startDate, $endDate]);
            $qGudangKeluar->whereBetween('tanggal', [$startDate, $endDate]);
        } else {
            $qGudangMasuk->where('tanggal', '<=', $endDate);
            $qGudangKeluar->where('tanggal', '<=', $endDate);
        }
        $persediaanMaterial = (float) $qGudangMasuk->sum(DB::raw('qty * harga_satuan')) - (float) $qGudangKeluar->sum(DB::raw('qty * harga'));

        // ===== ASET LAINNYA =====
        $asetLainnya = 0;
        $asetAccounts = AkunReferensi::whereIn('tipe_akun', ['piutang_usaha', 'piutang_karyawan', 'asset_lancar', 'asset_tetap'])->get();
        foreach ($asetAccounts as $akun) {
            $asetLainnya += $this->getAccountBalance($akun, $endDate, $startDate);
        }

        $totalAset = $kasSetaraKas + $persediaanMaterial + $asetLainnya;

        // ===== LIABILITAS =====
        $liabilitasAccounts = AkunReferensi::whereIn('tipe_akun', ['utang_usaha', 'utang_karyawan'])->get();
        $liabilitasDetails = [];
        $totalLiabilitas = 0;
        foreach ($liabilitasAccounts as $akun) {
            $saldo = $this->getAccountBalance($akun, $endDate, $startDate);
            if ($saldo != 0) {
                $liabilitasDetails[] = [
                    'kode_akun' => $akun->kode_akun,
                    'nama_akun' => $akun->nama_akun,
                    'saldo' => $saldo,
                ];
                $totalLiabilitas += $saldo;
            }
        }

        // ===== MODAL =====
        $modalAccounts = AkunReferensi::where('tipe_akun', 'modal')->get();
        $modalDisetor = 0;
        foreach ($modalAccounts as $akun) {
            $modalDisetor += $this->getAccountBalance($akun, $endDate, $startDate);
        }

        // ===== LABA/RUGI =====
        $pendapatanAccounts = AkunReferensi::where('tipe_akun', 'pendapatan')->get();
        $totalPendapatan = 0;
        foreach ($pendapatanAccounts as $akun) {
            $totalPendapatan += $this->getAccountBalance($akun, $endDate, $startDate);
        }

        $bebanAccounts = AkunReferensi::whereIn('tipe_akun', ['beban_operasional', 'beban_non_operasional'])->get();
        $totalBeban = 0;
        foreach ($bebanAccounts as $akun) {
            $totalBeban += $this->getAccountBalance($akun, $endDate, $startDate);
        }

        $labaRugiBerjalan = $totalPendapatan - $totalBeban;
        $totalModal = $modalDisetor + $labaRugiBerjalan;
        $totalLiabilitasModal = $totalLiabilitas + $totalModal;

        // Balance check
        $isBalanced = abs($totalAset - $totalLiabilitasModal) < 0.01;

        return [
            'per_tanggal' => $endDate,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_balanced' => $isBalanced,

            'aset' => [
                'kas_setara_kas' => $kasSetaraKas,
                'kas_setara_kas_details' => $kasSetaraKasDetails,
                'persediaan_material' => $persediaanMaterial,
                'aset_lainnya' => $asetLainnya,
                'total' => $totalAset,
            ],

            'liabilitas' => [
                'details' => $liabilitasDetails,
                'total' => $totalLiabilitas,
            ],

            'modal' => [
                'modal_disetor' => $modalDisetor,
                'laba_rugi_berjalan' => $labaRugiBerjalan,
                'total' => $totalModal,
            ],

            'total_liabilitas_modal' => $totalLiabilitasModal,
        ];
    }

    public function calculate(?string $perTanggal = null): array
    {
        $perTanggal = $perTanggal ?? now()->format('Y-m-d');
        return $this->generateReport($perTanggal, null);
    }

    public function calculateRange(string $startDate, string $endDate): array
    {
        $startDate = $startDate ?: now()->format('Y-m-d');
        $endDate = $endDate ?: now()->format('Y-m-d');
        return $this->generateReport($endDate, $startDate);
    }
}
