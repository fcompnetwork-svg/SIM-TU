<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\GeneralLetter;
use App\Models\IncomingLetter;
use App\Models\LetterClassification;
use App\Models\OutgoingLetter;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class IndonesianDateFormatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_indonesian_locale_and_dd_mm_yyyy_submission_and_display(): void
    {
        $this->assertSame('id', config('app.locale'));

        $staf = User::where('role', 'staf_tu')->firstOrFail();
        $cls = LetterClassification::firstOrFail();

        // Submit Surat Masuk using dd/mm/yyyy format (unambiguous day > 12 and day <= 12)
        $this->actingAs($staf)->post(route('surat-masuk.store'), [
            'nomor_agenda' => 'SM/2026/777',
            'nomor_surat' => '421/777/TEST/2026',
            'tanggal_surat' => '05/12/2026',
            'tanggal_diterima' => '31/12/2026',
            'pengirim' => 'Dinas Pendidikan',
            'perihal' => 'Uji Format Tanggal Indonesia',
            'classification_id' => $cls->id,
            'sifat' => 'Biasa',
        ])->assertRedirect();

        $incoming = IncomingLetter::where('nomor_agenda', 'SM/2026/777')->firstOrFail();
        $this->assertSame('2026-12-05', $incoming->tanggal_surat->format('Y-m-d'));
        $this->assertSame('2026-12-31', $incoming->tanggal_diterima->format('Y-m-d'));

        // Detail & index views display dd/mm/yyyy and include the datepicker script
        $this->actingAs($staf)->get(route('surat-masuk.show', $incoming))
            ->assertStatus(200)
            ->assertSee('05/12/2026')
            ->assertSee('31/12/2026')
            ->assertSee('initIndonesianDateInputs', false);

        $this->actingAs($staf)->get(route('surat-masuk.index', [
            'tanggal_dari' => '01/12/2026',
            'tanggal_sampai' => '31/12/2026',
        ]))
            ->assertStatus(200)
            ->assertSee('SM/2026/777')
            ->assertSee('31/12/2026');

        // Surat Keluar & Surat Umum detail views also display dd/mm/yyyy
        $outgoing = OutgoingLetter::firstOrFail();
        $this->actingAs($staf)->get(route('surat-keluar.show', $outgoing))
            ->assertStatus(200)
            ->assertSee($outgoing->tanggal_surat->format('d/m/Y'));

        $general = GeneralLetter::firstOrFail();
        $this->actingAs($staf)->get(route('surat-umum.show', $general))
            ->assertStatus(200)
            ->assertSee($general->tanggal_surat->format('d/m/Y'));
    }

    public function test_invalid_indonesian_date_is_rejected_and_csv_import_supports_dd_mm_yyyy(): void
    {
        $staf = User::where('role', 'staf_tu')->firstOrFail();
        $cls = LetterClassification::firstOrFail();

        // 31/02/2026 must be rejected rather than rolled over to March
        $this->actingAs($staf)->post(route('surat-masuk.store'), [
            'nomor_agenda' => 'SM/2026/778',
            'nomor_surat' => '421/778/TEST/2026',
            'tanggal_surat' => '31/02/2026',
            'tanggal_diterima' => '01/03/2026',
            'pengirim' => 'Dinas Pendidikan',
            'perihal' => 'Tanggal Tidak Valid',
            'classification_id' => $cls->id,
            'sifat' => 'Biasa',
        ])->assertSessionHasErrors('tanggal_surat');

        // CSV import supports dd/mm/yyyy birth dates
        $csv = implode("\n", [
            'Nama Lengkap & Gelar,NIP,Pangkat / Golongan,Jabatan Kedinasan,Peran,Status Kepegawaian,Tempat Lahir,Tanggal Lahir,Nomor HP',
            '"CITRA DEWI, S.Pd.",199012252020122001,Penata Muda / III-a,Guru IPA,guru,PNS,Cilacap,25/12/1990,081399998888',
        ]);
        $file = UploadedFile::fake()->createWithContent('pegawai-id.csv', $csv);

        $this->actingAs($staf)->post(route('pegawai.import'), [
            'file_import' => $file,
        ])->assertRedirect(route('pegawai.index'));

        $employee = Employee::where('nip', '199012252020122001')->firstOrFail();
        $this->assertSame('CITRA DEWI, S.Pd.', $employee->nama_lengkap);
        $this->assertSame('1990-12-25', $employee->tanggal_lahir?->format('Y-m-d'));
    }
}
