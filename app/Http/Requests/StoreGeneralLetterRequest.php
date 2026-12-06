<?php

namespace App\Http\Requests;

use App\Models\GeneralLetter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGeneralLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $letterId = $this->route('generalLetter')?->id;

        return [
            'nomor_surat' => ['required', 'string', 'max:100', Rule::unique('general_letters', 'nomor_surat')->ignore($letterId)],
            'jenis_surat' => ['required', Rule::in(GeneralLetter::JENIS)],
            'classification_id' => ['required', 'exists:letter_classifications,id'],
            'tanggal_surat' => ['required', 'date'],
            'pihak_terkait' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:255'],
            'isi_surat' => ['required', 'string', 'max:20000'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
            'scanned_temp_file' => ['nullable', 'string', 'regex:/^[0-9a-f\-]{36}\.png$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_surat.required' => 'Nomor surat umum wajib diisi.',
            'nomor_surat.unique' => 'Nomor surat umum sudah terdaftar.',
            'jenis_surat.required' => 'Jenis surat wajib dipilih.',
            'classification_id.required' => 'Klasifikasi surat wajib dipilih.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'pihak_terkait.required' => 'Pihak terkait / penerima wajib diisi.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'isi_surat.required' => 'Isi / redaksi surat wajib diisi.',
            'file.mimes' => 'Berkas harus berformat PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}

