import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Calendar, Download, TrendingUp, TrendingDown, DollarSign, Minus } from 'lucide-react';

const LabaRugi = ({ pendapatan = [], beban = [], summary = {}, filters = {} }) => {
  const [startDate, setStartDate] = useState(filters.start_date || '');
  const [endDate, setEndDate] = useState(filters.end_date || '');

  const handleApplyFilter = (newStartDate, newEndDate) => {
    setStartDate(newStartDate);
    setEndDate(newEndDate);
    router.get(
      route('finance.laba-rugi'),
      { start_date: newStartDate, end_date: newEndDate },
      { preserveState: true, preserveScroll: true }
    );
  };

  const handleStartDateChange = (e) => {
    handleApplyFilter(e.target.value, endDate);
  };

  const handleEndDateChange = (e) => {
    handleApplyFilter(startDate, e.target.value);
  };

  const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
      maximumFractionDigits: 0
    }).format(value).replace('Rp', 'Rp ');
  };

  const formatTanggal = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    }).format(date);
  };

  const handleExportPDF = async () => {
    try {
        const url = route('finance.laba-rugi.export', {
            start_date: startDate,
            end_date: endDate,
        });
        const res = await fetch(url, { headers: { Accept: 'application/pdf' }, credentials: 'include' });
        if (!res.ok) throw new Error('Gagal mengunduh PDF');
        const blob = await res.blob();
        const filename = `LabaRugi-${startDate || 'all'}-${endDate || 'all'}.pdf`;
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(link.href);
    } catch (e) {
        console.error(e);
        alert('Gagal mengekspor PDF: ' + (e.message || e));
    }
  };

  const data = {
    summary: {
      totalPendapatan: summary.totalPendapatan ?? 0,
      sumberPendapatan: summary.sumberPendapatan ?? 0,
      totalBeban: summary.totalBeban ?? 0,
      akunBeban: summary.akunBeban ?? 0,
      labaKotor: summary.labaKotor ?? 0,
      margin: summary.margin ?? 0,
    },
    pendapatan,
    beban,
  };

  return (
    <AuthenticatedLayout>
      <Head title="Laba Rugi - Laporan Keuangan" />

      <div className="print:bg-white">
        {/* Header - Disembunyikan saat dicetak (print:hidden) */}
        <div className="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4 mb-6 print:hidden">
          <div>
            <h1 className="text-xl font-bold text-gray-900">Laporan Laba Rugi</h1>
            <p className="text-sm text-gray-500 mt-1">Pendapatan proyek dikurangi beban operasional</p>
          </div>

          {/* Action Buttons: Tanggal & Export */}
          <div className="flex flex-wrap items-center gap-3">
            <div className="flex items-center gap-2 bg-white border border-gray-300 rounded-md px-3 py-1.5 text-sm text-gray-700 shadow-sm focus-within:border-blue-500 focus-within:ring-1 focus-within:ring-blue-500">
              <Calendar size={16} className="text-gray-400" />
              <input 
                type="date" 
                value={startDate}
                onChange={handleStartDateChange}
                className="border-none bg-transparent p-0 text-sm focus:ring-0 text-gray-700 cursor-pointer"
                title="Tanggal Awal"
              />
              <span className="text-gray-400">-</span>
              <input 
                type="date" 
                value={endDate}
                onChange={handleEndDateChange}
                className="border-none bg-transparent p-0 text-sm focus:ring-0 text-gray-700 cursor-pointer"
                title="Tanggal Akhir"
              />
            </div>

            <button 
              onClick={handleExportPDF}
              className="flex items-center gap-2 bg-white border border-gray-300 rounded-md px-4 py-2 text-sm text-gray-700 shadow-sm hover:bg-gray-50 transition-colors"
            >
              <Download size={16} />
              Export PDF
            </button>
          </div>
        </div>

        {/* Summary Cards */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 print:break-inside-avoid">
          {/* Total Pendapatan */}
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6 print:border-gray-300">
            <div className="flex justify-between items-start">
              <div>
                <p className="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Total Pendapatan</p>
                <h3 className="text-2xl font-bold text-gray-900">{formatCurrency(data.summary.totalPendapatan)}</h3>
                <p className="text-sm text-gray-500 mt-1">{data.summary.sumberPendapatan} sumber pendapatan</p>
              </div>
              <div className="p-2 bg-green-50 rounded-full print:border print:border-green-200">
                <TrendingUp size={20} className="text-green-600" />
              </div>
            </div>
          </div>

          {/* Total Beban Operasional */}
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6 print:border-gray-300">
            <div className="flex justify-between items-start">
              <div>
                <p className="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Total Beban Operasional</p>
                <h3 className="text-2xl font-bold text-gray-900">{formatCurrency(data.summary.totalBeban)}</h3>
                <p className="text-sm text-gray-500 mt-1">{data.summary.akunBeban} akun beban</p>
              </div>
              <div className="p-2 bg-red-50 rounded-full print:border print:border-red-200">
                <TrendingDown size={20} className="text-red-500" />
              </div>
            </div>
          </div>

          {/* Laba Kotor */}
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6 print:border-gray-300">
            <div className="flex justify-between items-start">
              <div>
                <p className="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Laba Kotor</p>
                <h3 className="text-2xl font-bold text-gray-900">{formatCurrency(data.summary.labaKotor)}</h3>
                <p className="text-sm text-gray-500 mt-1">Margin +{data.summary.margin}% dari pendapatan</p>
              </div>
              <div className="p-2 bg-green-50 rounded-full print:border print:border-green-200">
                <DollarSign size={20} className="text-green-600" />
              </div>
            </div>
          </div>
        </div>

        {/* Main Report Container */}
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto print:shadow-none print:border-gray-300">
          {/* Report Header */}
          <div className="text-center py-6 border-b border-gray-200 min-w-[700px] print:min-w-full">
            <h2 className="text-lg font-bold text-gray-800">SiteFlow — Laporan Laba Rugi</h2>
            {/* Teks Periode Otomatis Mengikuti State Input Tanggal */}
            <p className="text-sm text-gray-500 mt-1">
              Periode: {formatTanggal(startDate)} s/d {formatTanggal(endDate)}
            </p>
          </div>

          <div className="p-6 min-w-[700px] print:min-w-full">
            {/* Pendapatan Section */}
            <div className="mb-2">
              <div className="flex items-center gap-2 mb-4">
                <div className="w-2 h-2 rounded-full bg-green-500 print:border print:border-green-600"></div>
                <h3 className="text-xs font-bold text-green-600 uppercase tracking-wider">Pendapatan</h3>
              </div>

              <table className="w-full text-sm">
                <thead>
                  <tr className="border-b border-gray-200 bg-gray-50 print:bg-white print:border-b-2 print:border-gray-300">
                    <th className="py-3 px-4 text-left font-semibold text-gray-600 w-32">KODE</th>
                    <th className="py-3 px-4 text-left font-semibold text-gray-600">URAIAN PENDAPATAN</th>
                    <th className="py-3 px-4 text-left font-semibold text-gray-600">KETERANGAN</th>
                    <th className="py-3 px-4 text-right font-semibold text-gray-600">NOMINAL</th>
                  </tr>
                </thead>
                <tbody>
                  {data.pendapatan.map((item, index) => (
                    <tr key={index} className="border-b border-gray-100 print:border-gray-200">
                      <td className="py-4 px-4 text-gray-600 font-mono text-xs">{item.id}</td>
                      <td className="py-4 px-4 font-medium text-gray-800">{item.uraian}</td>
                      <td className="py-4 px-4 text-gray-500">{item.keterangan}</td>
                      <td className="py-4 px-4 text-right font-bold text-green-600">{formatCurrency(item.nominal)}</td>
                    </tr>
                  ))}
                  <tr className="bg-green-50/50 border-t-2 border-green-100 print:bg-white print:border-gray-400">
                    <td colSpan="3" className="py-4 px-4 font-bold text-green-700">TOTAL PENDAPATAN</td>
                    <td className="py-4 px-4 text-right font-bold text-green-700 text-base">{formatCurrency(data.summary.totalPendapatan)}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            {/* Divider */}
            <div className="flex items-center justify-center py-6 relative">
              <div className="absolute inset-0 flex items-center">
                <div className="w-full border-t border-gray-200"></div>
              </div>
              <div className="relative bg-white border border-gray-200 rounded-full w-8 h-8 flex items-center justify-center text-gray-400 shadow-sm print:shadow-none">
                <Minus size={16} />
              </div>
            </div>

            {/* Beban Operasional Section */}
            <div className="print:break-inside-avoid">
              <div className="flex items-center gap-2 mb-4">
                <div className="w-2 h-2 rounded-full bg-red-500 print:border print:border-red-600"></div>
                <h3 className="text-xs font-bold text-red-600 uppercase tracking-wider flex gap-2">
                  Beban Operasional <span className="text-gray-400 normal-case font-normal">(Kas Keluar)</span>
                </h3>
              </div>

              <table className="w-full text-sm">
                <thead>
                  <tr className="border-b border-gray-200 bg-gray-50 print:bg-white print:border-b-2 print:border-gray-300">
                    <th className="py-3 px-4 text-left font-semibold text-gray-600">NAMA AKUN</th>
                    <th className="py-3 px-4 text-left font-semibold text-gray-600">TRANSAKSI</th>
                    <th className="py-3 px-4 text-left font-semibold text-gray-600">UNIT TERKAIT</th>
                    <th className="py-3 px-4 text-right font-semibold text-gray-600">TOTAL BEBAN</th>
                  </tr>
                </thead>
                <tbody>
                  {data.beban.map((item, index) => (
                    <tr key={index} className="border-b border-gray-100 print:border-gray-200">
                      <td className="py-4 px-4 font-medium text-gray-800">{item.akun}</td>
                      <td className="py-4 px-4 text-gray-500">{item.transaksi}</td>
                      <td className="py-4 px-4 text-blue-500">{item.unit}</td>
                      <td className="py-4 px-4 text-right font-bold text-red-500">{formatCurrency(item.nominal)}</td>
                    </tr>
                  ))}
                  <tr className="bg-red-50/30 border-t-2 border-red-100 print:bg-white print:border-gray-400">
                    <td colSpan="3" className="py-4 px-4 font-bold text-red-600">TOTAL BEBAN OPERASIONAL</td>
                    <td className="py-4 px-4 text-right font-bold text-red-600 text-base">{formatCurrency(data.summary.totalBeban)}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          {/* Bottom Summary (Laba Kotor) */}
          <div className="bg-green-50/60 p-6 flex justify-between items-end border-t border-green-200 min-w-[700px] print:min-w-full print:bg-white print:border-t-2 print:border-gray-400 print:break-inside-avoid">
            <div>
              <div className="flex items-center gap-2 mb-2">
                <div className="w-2 h-2 rounded-full bg-green-600 print:border print:border-green-800"></div>
                <span className="font-bold text-green-800 text-sm">LABA KOTOR</span>
                <span className="bg-green-200 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded print:border print:border-green-800">LABA</span>
              </div>
              <p className="text-sm text-gray-600">
                Pendapatan {formatCurrency(data.summary.totalPendapatan)} - Beban Operasional {formatCurrency(data.summary.totalBeban)}
              </p>
            </div>
            <div className="text-right">
              <h2 className="text-3xl font-bold text-green-600 mb-1">
                +{formatCurrency(data.summary.labaKotor)}
              </h2>
              <p className="text-sm text-green-700 font-medium">Margin +{data.summary.margin}%</p>
            </div>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
};

export default LabaRugi;