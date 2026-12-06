<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOutgoingLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $letterId = $this->route('outgoingLetter')?->id;

        return [
            'nomor_surat' => ['required', 'string', 'max:100', Rule::unique('outgoing_letters', 'nomor_surat')->ignore($letterId)],
            'classification_id' => ['required', 'exists:letter_classifications,id'],
            'tanggal_surat' => ['required', 'date'],
            'tujuan' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
            'scanned_temp_file' => ['nullable', 'string', 'regex:/^[0-9a-f\-]{36}\.png$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_surat.required' => 'Nomor surat keluar wajib diisi.',
            'nomor_surat.unique' => 'Nomor surat keluar sudah terdaftar.',
            'classification_id.required' => 'Klasifikasi surat wajib dipilih.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tujuan.required' => 'Tujuan surat wajib diisi.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'file.mimes' => 'Berkas harus berformat PDF, JPG, JPEG, atau PNG.',
            'file.mimetypes' => 'Tipe MIME berkas surat keluar tidak valid.',
            'file.max' => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}

