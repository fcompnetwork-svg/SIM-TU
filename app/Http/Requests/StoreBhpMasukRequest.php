<?php

namespace App\Http\Requests;

use App\Models\BhpTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBhpMasukRequest extends FormRequest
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
            'pemasok' => ['required', 'string', 'max:255'],
            'sumber_dana' => ['required', Rule::in(BhpTransaction::SUMBER_DANA)],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'foto_nota' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'bhp_item_id.required' => 'Pilih barang terlebih dahulu.',
            'jumlah.required' => 'Jumlah barang masuk wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'tanggal.required' => 'Tanggal masuk wajib diisi.',
            'pemasok.required' => 'Nama pemasok/toko wajib diisi.',
            'sumber_dana.required' => 'Sumber dana wajib dipilih.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'foto_nota.image' => 'Foto nota harus berupa gambar.',
            'foto_nota.mimes' => 'Foto nota harus berupa JPG, JPEG, atau PNG.',
            'foto_nota.mimetypes' => 'Tipe MIME foto nota tidak valid.',
            'foto_nota.max' => 'Ukuran foto nota maksimal 2 MB.',
        ];
    }
}

