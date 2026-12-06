<?php

namespace App\Http\Requests;

use App\Models\IncomingLetter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIncomingLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $letterId = $this->route('incomingLetter')?->id;

        return [
            'nomor_agenda' => ['required', 'string', 'max:50', Rule::unique('incoming_letters', 'nomor_agenda')->ignore($letterId)],
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal_surat' => ['required', 'date'],
            'tanggal_diterima' => ['required', 'date'],
            'pengirim' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:255'],
            'classification_id' => ['required', 'exists:letter_classifications,id'],
            'sifat' => ['required', Rule::in(IncomingLetter::SIFAT)],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
            'scanned_temp_file' => ['nullable', 'string', 'regex:/^[0-9a-f\-]{36}\.png$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_agenda.required' => 'Nomor agenda wajib diisi.',
            'nomor_agenda.unique' => 'Nomor agenda sudah digunakan.',
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tanggal_diterima.required' => 'Tanggal diterima wajib diisi.',
            'pengirim.required' => 'Pengirim surat wajib diisi.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'classification_id.required' => 'Klasifikasi surat wajib dipilih.',
            'file.mimes' => 'Berkas pindaian harus berformat PDF, JPG, JPEG, atau PNG.',
            'file.mimetypes' => 'Tipe MIME berkas pindaian tidak valid.',
            'file.max' => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}

