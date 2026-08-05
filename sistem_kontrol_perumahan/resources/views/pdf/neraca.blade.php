@extends('pdf.layout')

@push('pdf-style')
<style>
    .report-table th {
        background-color: #f3f4f6 !important;
        color: #374151;
        font-weight: bold;
    }
    .level-1 {
        font-weight: bold;
        padding-top: 10px;
    }
    .level-2 {
        padding-left: 20px !important;
    }
    .level-3 {
        padding-left: 40px !important;
    }
    .row-total {
        font-weight: bold;
        border-top: 1px solid #000 !important;
    }
    .row-grand-total {
        font-weight: bold;
        border-top: 3px double #000 !important;
    }
    .spacer-row td {
        border: none !important;
        height: 15px;
    }
    .text-center { text-align: center; }
    .uppercase { text-transform: uppercase; }
    .bold { font-weight: bold; }
</style>
@endpush

@section('content')
    @php
        function format_rupiah_pdf($angka) {
            if ($angka < 0) {
                return '(' . number_format(abs($angka), 2, ',', '.') . ')';
            }
            return number_format($angka, 2, ',', '.');
        }
        
        $start = \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y');
        $end = \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y');
    @endphp

    <div class="text-center" style="margin-bottom: 20px;">
        <div class="company uppercase bold" style="font-size: 16px;">{{ config('app.name') }}</div>
        <div class="bold" style="font-size: 14px; margin-top: 4px;">Laporan Neraca (BS)</div>
        <div style="margin-top: 4px;">Periode {{ $start }} s.d {{ $end }}</div>
        <div style="margin-top: 2px;">Klasifikasi: Semua</div>
    </div>

    <table class="report-table avoid-break">
        <thead>
            <tr>
                <th style="width: 70%;">Akun</th>
                <th class="text-right" style="width: 30%;">{{ $end }}</th>
            </tr>
        </thead>
        <tbody>
            <!-- ASET -->
            <tr>
                <td colspan="2" class="level-1">1.0.00 - ASET</td>
            </tr>
            <tr>
                <td colspan="2" class="level-2 bold">1.1.00 - ASET LANCAR</td>
            </tr>
            <tr>
                <td class="level-3">1.1.01 - Kas & Setara Kas</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['aset']['kas_setara_kas'] ?? 0) }}</td>
            </tr>
            <tr>
                <td class="level-3">1.1.02 - Persediaan Material</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['aset']['persediaan_material'] ?? 0) }}</td>
            </tr>
            <tr class="row-total">
                <td class="text-right">TOTAL ASET</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['aset']['total'] ?? 0) }}</td>
            </tr>

            <tr class="spacer-row"><td colspan="2"></td></tr>

            <!-- KEWAJIBAN -->
            <tr>
                <td colspan="2" class="level-1">2.0.00 - KEWAJIBAN</td>
            </tr>
            <tr>
                <td colspan="2" class="level-2 bold">2.1.00 - KEWAJIBAN LANCAR</td>
            </tr>
            @forelse($neraca['liabilitas']['details'] ?? [] as $idx => $detail)
                <tr>
                    <td class="level-3">2.1.{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }} - {{ $detail['nama_akun'] }}</td>
                    <td class="text-right">{{ format_rupiah_pdf($detail['saldo']) }}</td>
                </tr>
            @empty
                <tr>
                    <td class="level-3" style="color: #9ca3af; font-style: italic;">Tidak ada kewajiban</td>
                    <td class="text-right">{{ format_rupiah_pdf(0) }}</td>
                </tr>
            @endforelse
            <tr class="row-total">
                <td class="text-right">TOTAL KEWAJIBAN</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['liabilitas']['total'] ?? 0) }}</td>
            </tr>

            <tr class="spacer-row"><td colspan="2"></td></tr>

            <!-- EKUITAS -->
            <tr>
                <td colspan="2" class="level-1">3.0.00 - EKUITAS</td>
            </tr>
            <tr>
                <td colspan="2" class="level-2 bold">3.1.00 - MODAL</td>
            </tr>
            <tr>
                <td class="level-3">3.1.01 - Modal Disetor</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['modal']['modal_disetor'] ?? 0) }}</td>
            </tr>
            <tr>
                <td class="level-3">3.1.02 - Laba/Rugi Berjalan</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['modal']['laba_rugi_berjalan'] ?? 0) }}</td>
            </tr>
            <tr class="row-total">
                <td class="text-right">TOTAL EKUITAS</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['modal']['total'] ?? 0) }}</td>
            </tr>

            <tr class="spacer-row"><td colspan="2"></td></tr>

            <!-- TOTAL KEWAJIBAN DAN MODAL -->
            <tr class="row-grand-total">
                <td class="text-right">TOTAL KEWAJIBAN DAN MODAL</td>
                <td class="text-right">{{ format_rupiah_pdf($neraca['total_liabilitas_modal'] ?? 0) }}</td>
            </tr>
        </tbody>
    </table>
@endsection
