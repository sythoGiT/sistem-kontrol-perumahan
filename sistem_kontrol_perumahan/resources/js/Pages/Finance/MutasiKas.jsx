import { Head, useForm, router } from "@inertiajs/react";
import { useState } from "react";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Trash2 } from "lucide-react";

const MAX_NOMINAL = 1000000000000;

function formatRupiah(value) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(value ?? 0);
}

function formatRibuan(value) {
    if (value === "" || value === null || value === undefined) return "";
    const angka = String(value).replace(/\D/g, "");
    if (angka === "") return "";
    return new Intl.NumberFormat("id-ID").format(Number(angka));
}

function parseRibuan(value) {
    const angka = value.replace(/\D/g, "");
    if (angka === "") return "";
    const numeric = Number(angka);
    return String(Math.min(numeric, MAX_NOMINAL));
}

export default function MutasiKas({
    mutasiKas = [],
    rekeningOptions = [],
}) {
    const [showForm, setShowForm] = useState(false);
    const [deletingItem, setDeletingItem] = useState(null);

    const { data, setData, post, processing, errors, reset, clearErrors } =
        useForm({
            tanggal: "",
            rekening_asal_id: "",
            rekening_tujuan_id: "",
            nominal: "",
            keterangan: "",
        });

    function openCreateForm() {
        reset();
        clearErrors();
        setShowForm(true);
    }

    function closeForm() {
        setShowForm(false);
        reset();
        clearErrors();
    }

    function submit(e) {
        e.preventDefault();
        post(route("finance.mutasi-kas.store"), {
            onSuccess: () => closeForm(),
        });
    }

    function handleDelete() {
        if (!deletingItem) return;
        router.delete(route("finance.mutasi-kas.destroy", deletingItem.id), {
            onSuccess: () => setDeletingItem(null),
        });
    }

    return (
        <AuthenticatedLayout>
            <Head title="Mutasi Kas / Transfer" />

            <div className="space-y-6">
                <div>
                    <h1 className="text-2xl font-bold">Mutasi Kas / Transfer</h1>
                    <p className="text-sm text-muted-foreground">
                        Pindah dana antar rekening / kas tanpa mempengaruhi laba rugi.
                    </p>
                </div>

                <div className="rounded-2xl border border-border bg-card shadow-sm">
                    <div className="flex items-center justify-between p-6 pb-4">
                        <h2 className="text-lg font-bold">Riwayat Transfer</h2>
                        <button
                            onClick={openCreateForm}
                            className="cursor-pointer rounded-xl bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors"
                        >
                            + Catat Transfer
                        </button>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b border-border text-left text-xs uppercase text-muted-foreground">
                                    <th className="px-6 py-3">Tanggal</th>
                                    <th className="px-6 py-3">Rekening Asal</th>
                                    <th className="px-6 py-3">Rekening Tujuan</th>
                                    <th className="px-6 py-3">Keterangan</th>
                                    <th className="px-6 py-3">Nominal</th>
                                    <th className="px-6 py-3 text-right">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {mutasiKas.map((item) => (
                                    <tr
                                        key={item.id}
                                        className="border-b border-border last:border-0 hover:bg-muted/50 transition-colors"
                                    >
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            {new Date(
                                                item.tanggal,
                                            ).toLocaleDateString("id-ID", {
                                                day: "2-digit",
                                                month: "long",
                                                year: "numeric",
                                            })}
                                        </td>
                                        <td className="px-6 py-4 font-medium whitespace-nowrap text-red-600">
                                            {item.rekening_asal?.nama_akun || "-"}
                                        </td>
                                        <td className="px-6 py-4 font-medium whitespace-nowrap text-emerald-600">
                                            {item.rekening_tujuan?.nama_akun || "-"}
                                        </td>
                                        <td className="px-6 py-4 text-muted-foreground min-w-[200px]">
                                            {item.keterangan || "-"}
                                        </td>
                                        <td className="px-6 py-4 font-semibold whitespace-nowrap">
                                            {formatRupiah(item.nominal)}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-right">
                                            <div className="flex justify-end gap-2">
                                                <button
                                                    type="button"
                                                    aria-label={`Hapus catatan transfer ${item.keterangan || item.id}`}
                                                    onClick={() => setDeletingItem(item)}
                                                    title="Hapus"
                                                    className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-red-600 hover:bg-red-50 transition-colors"
                                                >
                                                    <Trash2 size={15} />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                                {mutasiKas.length === 0 && (
                                    <tr>
                                        <td
                                            colSpan={6}
                                            className="px-6 py-8 text-center text-muted-foreground"
                                        >
                                            Belum ada riwayat transfer antar kas.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {/* MODAL FORM: TAMBAH */}
            {showForm && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
                    {/* backdrop */}
                    <div
                        className="absolute inset-0 bg-black/40 backdrop-blur-sm"
                        onClick={closeForm}
                    />

                    {/* modal content */}
                    <div className="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-border bg-card p-6 shadow-lg">
                        <div className="flex items-center justify-between">
                            <h2 className="text-lg font-bold">
                                Catat Transfer Kas
                            </h2>
                            <button
                                type="button"
                                aria-label="Tutup form"
                                onClick={closeForm}
                                className="cursor-pointer rounded-full p-2 hover:bg-muted text-muted-foreground transition-colors"
                            >
                                ✕
                            </button>
                        </div>

                        <form onSubmit={submit} className="mt-4 space-y-4">
                            <div>
                                <label className="text-sm font-medium">
                                    Tanggal
                                </label>
                                <input
                                    type="date"
                                    className="mt-1 w-full rounded-xl border border-border px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                    value={data.tanggal}
                                    onChange={(e) =>
                                        setData("tanggal", e.target.value)
                                    }
                                />
                                {errors.tanggal && (
                                    <p className="text-xs text-red-500 mt-1">
                                        {errors.tanggal}
                                    </p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="rekening-asal-select" className="text-sm font-medium">
                                    Dari Rekening / Kas Asal
                                </label>
                                <select
                                    id="rekening-asal-select"
                                    className="mt-1 w-full rounded-xl border border-border px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                    value={data.rekening_asal_id}
                                    onChange={(e) =>
                                        setData(
                                            "rekening_asal_id",
                                            e.target.value,
                                        )
                                    }
                                >
                                    <option value="">
                                        Pilih sumber dana
                                    </option>
                                    {rekeningOptions.map((rek) => (
                                        <option key={rek.id} value={rek.id}>
                                            {rek.nama_akun}
                                        </option>
                                    ))}
                                </select>
                                {errors.rekening_asal_id && (
                                    <p className="text-xs text-red-500 mt-1">
                                        {errors.rekening_asal_id}
                                    </p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="rekening-tujuan-select" className="text-sm font-medium">
                                    Ke Rekening / Kas Tujuan
                                </label>
                                <select
                                    id="rekening-tujuan-select"
                                    className="mt-1 w-full rounded-xl border border-border px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                    value={data.rekening_tujuan_id}
                                    onChange={(e) =>
                                        setData("rekening_tujuan_id", e.target.value)
                                    }
                                >
                                    <option value="">Pilih rekening tujuan</option>
                                    {rekeningOptions.map((rek) => (
                                        <option key={rek.id} value={rek.id}>
                                            {rek.nama_akun}
                                        </option>
                                    ))}
                                </select>
                                {errors.rekening_tujuan_id && (
                                    <p className="text-xs text-red-500 mt-1">
                                        {errors.rekening_tujuan_id}
                                    </p>
                                )}
                            </div>

                            <div>
                                <label className="text-sm font-medium">
                                    Nominal Transfer
                                </label>
                                <div className="relative mt-1">
                                    <span className="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-muted-foreground">
                                        Rp
                                    </span>
                                    <input
                                        type="text"
                                        inputMode="numeric"
                                        placeholder="0"
                                        className="w-full rounded-xl border border-border py-2 pl-9 pr-3 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                        value={formatRibuan(data.nominal)}
                                        onChange={(e) =>
                                            setData(
                                                "nominal",
                                                parseRibuan(e.target.value),
                                            )
                                        }
                                    />
                                </div>
                                {errors.nominal && (
                                    <p className="text-xs text-red-500 mt-1">
                                        {errors.nominal}
                                    </p>
                                )}
                            </div>

                            <div>
                                <label className="text-sm font-medium">
                                    Keterangan{" "}
                                    <span className="text-xs text-muted-foreground font-normal">
                                        (Opsional)
                                    </span>
                                </label>
                                <textarea
                                    rows={3}
                                    className="mt-1 w-full rounded-xl border border-border px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                    value={data.keterangan}
                                    onChange={(e) =>
                                        setData("keterangan", e.target.value)
                                    }
                                    placeholder="Tulis detail jika diperlukan..."
                                />
                                {errors.keterangan && (
                                    <p className="text-xs text-red-500 mt-1">
                                        {errors.keterangan}
                                    </p>
                                )}
                            </div>

                            <div className="flex justify-end gap-2 pt-2">
                                <button
                                    type="button"
                                    onClick={closeForm}
                                    className="cursor-pointer rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="cursor-pointer rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-white hover:bg-primary/90 transition-colors disabled:opacity-70"
                                >
                                    {processing ? "Menyimpan..." : "Simpan"}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* MODAL KONFIRMASI HAPUS */}
            {deletingItem && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div
                        className="absolute inset-0 bg-black/40 backdrop-blur-sm"
                        onClick={() => setDeletingItem(null)}
                    />
                    <div className="relative z-10 w-full max-w-md rounded-2xl border border-border bg-card p-6 shadow-lg text-center">
                        <div className="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                            <span className="text-xl text-red-600">!</span>
                        </div>
                        <h3 className="text-lg font-bold">Hapus Data Transfer?</h3>
                        <p className="mt-2 text-sm text-muted-foreground">
                            Apakah Anda yakin ingin menghapus catatan transfer kas sebesar{" "}
                            <span className="font-bold text-foreground">
                                {formatRupiah(deletingItem.nominal)}
                            </span>
                            ? Data yang sudah dihapus tidak dapat dikembalikan dan saldo akan otomatis disesuaikan.
                        </p>

                        <div className="mt-6 flex justify-center gap-3">
                            <button
                                onClick={() => setDeletingItem(null)}
                                className="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors"
                            >
                                Batal
                            </button>
                            <button
                                onClick={handleDelete}
                                className="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition-colors"
                            >
                                Ya, Hapus Data
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
