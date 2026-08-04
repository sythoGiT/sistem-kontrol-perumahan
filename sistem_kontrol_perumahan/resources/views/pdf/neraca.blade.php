@extends('pdf.layout')

@section('content')
    <h2 style="text-align:center; margin-bottom:6px;">Neraca (Balance Sheet)</h2>

    <table class="report-table avoid-break">
        <thead>
            <tr><th>Akun</th><th class="text-right">Nilai</th></tr>
        </thead>
        <tbody>
            @foreach($neraca['assets'] ?? [] as $akun => $nilai)
                <tr>
                    <td>{{ $akun }}</td>
                    <td class="text-right">{{ number_format($nilai,0,',','.') }}</td>
                </tr>
            @endforeach
            <tr>
                <th>Total Aktiva</th>
                <th class="text-right">{{ number_format($neraca['total_assets'] ?? 0,0,',','.') }}</th>
            </tr>
        </tbody>
    </table>

    <h3 style="margin-top:12px;">Kewajiban & Ekuitas</h3>
    <table class="report-table avoid-break">
        <thead>
            <tr><th>Akun</th><th class="text-right">Nilai</th></tr>
        </thead>
        <tbody>
            @foreach($neraca['liabilities'] ?? [] as $akun => $nilai)
                <tr>
                    <td>{{ $akun }}</td>
                    <td class="text-right">{{ number_format($nilai,0,',','.') }}</td>
                </tr>
            @endforeach
            <tr>
                <th>Total Kewajiban & Ekuitas</th>
                <th class="text-right">{{ number_format($neraca['total_liabilities'] ?? 0,0,',','.') }}</th>
            </tr>
        </tbody>
    </table>
@endsection
