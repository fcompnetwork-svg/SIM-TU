<?php

namespace App\Http\Requests;

use App\Models\Guest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website_url' => ['nullable', 'max:0'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(Guest::KATEGORI)],
            'instansi_alamat' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'min:8', 'max:16', 'regex:/^[0-9+\-\s]+$/'],
            'pihak_dituju' => ['required', 'string', 'max:150'],
            'keperluan' => ['required', 'string', 'max:500'],
            'foto_base64' => ['nullable', 'string'],
            'ttd_base64' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'website_url.max' => 'Permintaan ditolak oleh sistem keamanan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
            'kategori.required' => 'Kategori tamu wajib dipilih.',
            'instansi_alamat.required' => 'Instansi atau alamat wajib diisi.',
            'instansi_alamat.max' => 'Instansi atau alamat maksimal 150 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.min' => 'Nomor HP minimal 8 karakter.',
            'no_hp.max' => 'Nomor HP maksimal 16 karakter.',
            'no_hp.regex' => 'Format nomor HP hanya boleh berisi angka, spasi, +, atau -.',
            'pihak_dituju.required' => 'Pihak yang dituju wajib diisi.',
            'keperluan.required' => 'Keperluan kunjungan wajib diisi.',
            'keperluan.max' => 'Keperluan kunjungan maksimal 500 karakter.',
            'ttd_base64.required' => 'Tanda tangan digital wajib diisi pada kotak yang tersedia.',
        ];
    }
}

