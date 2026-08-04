@extends('pdf.layout')

@section('content')
    <h2 style="text-align:center; margin-bottom:6px;">Laporan Laba Rugi</h2>

    <h3>Pendapatan</h3>
    <table class="report-table avoid-break">
        <thead>
            <tr><th>Uraian</th><th>Keterangan</th><th class="text-right">Nominal</th></tr>
        </thead>
        <tbody>
            @foreach($pendapatan as $row)
                <tr>
                    <td>{{ $row['uraian'] ?? '-' }}</td>
                    <td>{{ $row['keterangan'] ?? '' }}</td>
                    <td class="text-right">{{ number_format($row['nominal'] ?? 0, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="2">Total Pendapatan</th>
                <th class="text-right">{{ number_format($summary['totalPendapatan'] ?? 0, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <h3 style="margin-top:14px;">Beban</h3>
    <table class="report-table avoid-break">
        <thead>
            <tr><th>Akun</th><th>Transaksi</th><th class="text-right">Nominal</th></tr>
        </thead>
        <tbody>
            @foreach($beban as $row)
                <tr>
                    <td>{{ $row['akun'] ?? '-' }}</td>
                    <td>{{ $row['transaksi'] ?? '' }}</td>
                    <td class="text-right">{{ number_format($row['nominal'] ?? 0, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="2">Total Beban</th>
                <th class="text-right">{{ number_format($summary['totalBeban'] ?? 0, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:16px;">
        <strong>Laba Kotor: </strong> {{ number_format($summary['labaKotor'] ?? 0, 0, ',', '.') }}
    </div>
@endsection
