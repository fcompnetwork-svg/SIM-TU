<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBhpKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bhp_item_id' => ['required', 'exists:bhp_items,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'penerima' => ['required', 'string', 'max:255'],
            'keperluan' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'bhp_item_id.required' => 'Pilih barang terlebih dahulu.',
            'jumlah.required' => 'Jumlah barang keluar wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'tanggal.required' => 'Tanggal keluar wajib diisi.',
            'penerima.required' => 'Nama penerima wajib diisi.',
            'keperluan.required' => 'Keperluan pengambilan barang wajib diisi.',
        ];
    }
}

