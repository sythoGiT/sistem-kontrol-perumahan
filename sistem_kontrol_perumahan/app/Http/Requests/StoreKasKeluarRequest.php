<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKasKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'akun_referensi_id' => $this->input('akun_referensi_id', $this->input('akun_id')),
            'unit' => $this->input('unit', $this->input('unit_id')),
            'qty' => $this->input('qty', 1),
            'nominal_per_unit' => $this->input('nominal_per_unit', $this->input('nominal', 0)),
            'metode_bayar' => $this->input('metode_bayar', 'transfer'),
            'penerima' => $this->input('penerima', $this->input('no_spj')),
            'is_pembelian_material' => $this->boolean('is_pembelian_material'),
        ]);
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'akun_referensi_id' => ['required', 'exists:akun_referensis,id'],
            'unit' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'qty' => ['required', 'numeric', 'min:0.01'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'nominal_per_unit' => ['required', 'numeric', 'min:0'],
            'metode_bayar' => ['required', 'in:transfer,tunai'],
            'penerima' => ['nullable', 'string', 'max:255'],
            // max di sini satuannya KB -> 10MB = 10240 KB
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],

            // Toggle pembelian material
            'is_pembelian_material' => ['nullable', 'boolean'],
            'material_id' => ['nullable', 'required_if:is_pembelian_material,true', 'exists:materials,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'lampiran.max' => 'Ukuran lampiran maksimal 10MB.',
            'lampiran.mimes' => 'Lampiran harus berupa JPG, PNG, atau PDF.',
            'material_id.required_if' => 'Material wajib dipilih kalau ini pembelian material.',
        ];
    }
}