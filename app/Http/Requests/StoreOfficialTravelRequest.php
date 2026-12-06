<?php

namespace App\Http\Requests;

use App\Models\OfficialTravel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfficialTravelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sppdId = $this->route('officialTravel')?->id;

        return [
            'nomor_sppd' => ['required', 'string', 'max:80', Rule::unique('official_travels', 'nomor_sppd')->ignore($sppdId)],
            'nomor_surat_tugas' => ['nullable', 'string', 'max:80'],
            'dasar_surat' => ['nullable', 'string', 'max:1500'],
            'pegawai_nama' => ['required', 'string', 'max:255'],
            'pegawai_nip' => ['nullable', 'string', 'max:30'],
            'pangkat_gol' => ['nullable', 'string', 'max:80'],
            'jabatan' => ['required', 'string', 'max:120'],
            'maksud_perjalanan' => ['required', 'string', 'max:1500'],
            'tempat_berangkat' => ['required', 'string', 'max:120'],
            'tempat_tujuan' => ['required', 'string', 'max:255'],
            'tanggal_berangkat' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_berangkat'],
            'waktu_tugas' => ['nullable', 'string', 'max:100'],
            'alat_angkut' => ['required', 'string', 'max:100'],
            'sumber_dana' => ['required', Rule::in(OfficialTravel::SUMBER_DANA)],
            'estimasi_biaya' => ['required', 'numeric', 'min:0'],
            'file_laporan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
            'scanned_temp_file' => ['nullable', 'string', 'regex:/^[0-9a-f\-]{36}\.png$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_sppd.required' => 'Nomor SPPD wajib diisi.',
            'nomor_sppd.unique' => 'Nomor SPPD sudah terdaftar.',
            'pegawai_nama.required' => 'Nama pegawai yang ditugaskan wajib diisi.',
            'jabatan.required' => 'Jabatan pegawai wajib diisi.',
            'maksud_perjalanan.required' => 'Maksud perjalanan dinas wajib diisi.',
            'tempat_tujuan.required' => 'Tempat tujuan wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal berangkat.',
            'file_laporan.mimes' => 'Lampiran laporan harus berformat PDF, JPG, JPEG, atau PNG.',
            'file_laporan.max' => 'Ukuran lampiran maksimal 5 MB.',
        ];
    }
}

