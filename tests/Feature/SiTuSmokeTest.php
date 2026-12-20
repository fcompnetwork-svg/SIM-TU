<?php

namespace Tests\Feature;

use App\Models\BhpItem;
use App\Models\BhpRequest;
use App\Models\BhpStockOpname;
use App\Models\BhpTransaction;
use App\Models\GeneralLetter;
use App\Models\Guest;
use App\Models\IncomingLetter;
use App\Models\LetterClassification;
use App\Models\OfficialTravel;
use App\Models\OutgoingLetter;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiTuSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_kiosk_and_security_headers_work(): void
    {
        Storage::fake('private');

        $this->get('/login')
            ->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->get('/buku-tamu')->assertStatus(200);

        $pngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

        $this->post('/buku-tamu', [
            'nama_lengkap' => 'Tamu Uji Coba',
            'kategori' => 'Wali Murid',
            'instansi_alamat' => 'Sampang',
            'no_hp' => '08123456789',
            'pihak_dituju' => 'Kepala TU',
            'keperluan' => 'Legalisir surat',
            'ttd_base64' => $pngBase64,
        ])->assertRedirect(route('buku-tamu.kiosk'));

        $guest = Guest::where('nama_lengkap', 'Tamu Uji Coba')->firstOrFail();
        Storage::disk('private')->assertExists($guest->ttd_path);
    }

    public function test_persuratan_sppd_and_surat_umum_flows(): void
    {
        $staf = User::where('role', 'staf_tu')->firstOrFail();
        $kepsek = User::where('role', 'kepala_sekolah')->firstOrFail();
        $cls = LetterClassification::firstOrFail();

        // Surat Masuk Rahasia blocked for staf_tu
        $rahasia = IncomingLetter::where('sifat', 'Rahasia')->firstOrFail();
        $this->actingAs($staf)->get("/surat-masuk/{$rahasia->id}")->assertStatus(403);
        $this->actingAs($kepsek)->get("/surat-masuk/{$rahasia->id}")->assertStatus(200);

        // SPPD create, approve by kepsek, and print
        $this->actingAs($staf)->post('/surat-perjalanan-dinas', [
            'nomor_sppd' => 'SPPD/2026/999',
            'pegawai_nama' => 'Budi Santoso',
            'jabatan' => 'Staf TU',
            'maksud_perjalanan' => 'Rapat Koordinasi',
            'tempat_berangkat' => 'SMPN 1 Sampang',
            'tempat_tujuan' => 'Surabaya',
            'tanggal_berangkat' => '2026-12-05',
            'tanggal_kembali' => '2026-12-06',
            'alat_angkut' => 'Kereta Api',
            'sumber_dana' => 'BOS Reguler',
            'estimasi_biaya' => 500000,
        ])->assertRedirect();

        $sppd = OfficialTravel::where('nomor_sppd', 'SPPD/2026/999')->firstOrFail();
        $this->assertEquals(2, $sppd->lama_hari);

        $this->actingAs($kepsek)->post("/surat-perjalanan-dinas/{$sppd->id}/approve")->assertRedirect();
        $this->assertEquals('Disetujui', $sppd->fresh()->status);
        $this->actingAs($staf)->get("/surat-perjalanan-dinas/{$sppd->id}/cetak")->assertStatus(200);
        $this->actingAs($staf)->get("/surat-perjalanan-dinas/{$sppd->id}/cetak-spt")->assertStatus(200);

        $biasa = IncomingLetter::where('sifat', 'Biasa')->firstOrFail();
        $this->actingAs($staf)->get("/surat-masuk/{$biasa->id}/cetak-disposisi")->assertStatus(200);

        // Scanner detect endpoint & scanned_temp_file flow
        $piket = User::where('role', 'piket')->firstOrFail();
        $this->actingAs($piket)->getJson('/scanner/detect')->assertStatus(403);
        $this->actingAs($staf)->getJson('/scanner/detect')->assertStatus(200)->assertJsonStructure(['success', 'count', 'devices']);

        Storage::fake('private');
        $tempUuid = '11111111-1111-4111-8111-111111111111.png';
        Storage::disk('private')->put('temp-scans/'.$tempUuid, 'fake-png');
        $this->actingAs($staf)->post('/surat-masuk', [
            'nomor_agenda' => 'SM/2026/888',
            'nomor_surat' => '421/888/TEST/2026',
            'tanggal_surat' => '2026-12-06',
            'tanggal_diterima' => '2026-12-06',
            'pengirim' => 'Dinas Pendidikan',
            'perihal' => 'Test Scanner',
            'classification_id' => $cls->id,
            'sifat' => 'Biasa',
            'scanned_temp_file' => $tempUuid,
        ])->assertRedirect();

        $scannedLetter = IncomingLetter::where('nomor_agenda', 'SM/2026/888')->firstOrFail();
        $this->assertStringStartsWith('surat-masuk/', $scannedLetter->file_path);
        Storage::disk('private')->assertExists($scannedLetter->file_path);

        // Surat Umum create & print
        $this->actingAs($staf)->post('/surat-umum', [
            'nomor_surat' => '421/999/434.202.1/2026',
            'jenis_surat' => 'Surat Keterangan',
            'classification_id' => $cls->id,
            'tanggal_surat' => '2026-12-01',
            'pihak_terkait' => 'Siswa A',
            'perihal' => 'Keterangan Aktif',
            'isi_surat' => 'Menerangkan bahwa siswa tersebut aktif.',
        ])->assertRedirect();

        $umum = GeneralLetter::where('nomor_surat', '421/999/434.202.1/2026')->firstOrFail();
        $this->actingAs($staf)->get("/surat-umum/{$umum->id}/cetak")->assertStatus(200);
    }

    public function test_bhp_atomic_stock_and_audit_log(): void
    {
        $staf = User::where('role', 'staf_tu')->firstOrFail();
        $adminTu = User::where('role', 'admin_tu')->firstOrFail();
        $item = BhpItem::where('kode_barang', 'ATK-001')->firstOrFail();
        $initial = $item->stok_saat_ini;

        // Barang keluar melebihi stok ditolak
        $this->actingAs($staf)->post('/bhp/keluar', [
            'bhp_item_id' => $item->id,
            'jumlah' => $initial + 100,
            'tanggal' => '2026-12-01',
            'penerima' => 'Guru',
            'keperluan' => 'Uji',
        ])->assertSessionHasErrors('jumlah');

        // Barang keluar valid
        $this->actingAs($staf)->post('/bhp/keluar', [
            'bhp_item_id' => $item->id,
            'jumlah' => 3,
            'tanggal' => '2026-12-01',
            'penerima' => 'Guru',
            'keperluan' => 'Uji',
        ])->assertRedirect(route('bhp.keluar.index'));

        $this->assertEquals($initial - 3, $item->fresh()->stok_saat_ini);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'description' => "Mencatat barang keluar: {$item->nama_barang} (3 {$item->satuan})",
        ]);

        // Stock opname validation by admin_tu
        $draft = BhpStockOpname::where('status', 'Draft')->firstOrFail();
        $this->actingAs($adminTu)->post("/bhp/stock-opname/{$draft->id}/validasi")->assertRedirect();
        $this->assertEquals('Divalidasi', $draft->fresh()->status);

        // Print-friendly pages
        $this->actingAs($adminTu)->get('/dashboard')->assertStatus(200);
        $this->actingAs($adminTu)->get('/bhp/laporan/cetak')->assertStatus(200);
        $this->actingAs($adminTu)->get('/kunjungan/cetak')->assertStatus(200);
    }

    public function test_pegawai_crud_import_dan_autofill_form(): void
    {
        $staf = User::where('role', 'staf_tu')->firstOrFail();

        $this->actingAs($staf)->get('/pegawai')->assertStatus(200);
        $this->actingAs($staf)->get('/pegawai/template')->assertStatus(200);

        $this->actingAs($staf)->post('/pegawai', [
            'nama_lengkap' => 'BUDI SANTOSO, S.Pd.',
            'nip' => '198805102019031005',
            'pangkat_golongan' => 'Penata Muda Tk. I / III-b',
            'jabatan' => 'Guru Matematika',
            'peran' => 'guru',
            'status_kepegawaian' => 'PNS',
            'tempat_lahir' => 'Cilacap',
            'tanggal_lahir' => '1988-05-10',
            'no_hp' => '081234567899',
        ])->assertRedirect(route('pegawai.index'));

        $this->assertDatabaseHas('employees', [
            'nama_lengkap' => 'BUDI SANTOSO, S.Pd.',
            'nip' => '198805102019031005',
            'peran' => 'guru',
        ]);

        $csv = implode("\n", [
            'Nama Lengkap & Gelar,NIP,Pangkat / Golongan,Jabatan Kedinasan,Peran (guru / staf / pimpinan),Status Kepegawaian (PNS / PPPK / Honorer / GTT / PTT),Tempat Lahir,Tanggal Lahir (YYYY-MM-DD),Nomor HP / WhatsApp',
            '"ANI WIJAYA, S.Pd.",199203152020122004,Penata Muda / III-a,Guru Bahasa Inggris,guru,PNS,Sampang,1992-03-15,081322223333',
        ]);
        $file = UploadedFile::fake()->createWithContent('pegawai.csv', $csv);

        $this->actingAs($staf)->post('/pegawai/import', [
            'file_import' => $file,
        ])->assertRedirect(route('pegawai.index'));

        $this->assertDatabaseHas('employees', [
            'nama_lengkap' => 'ANI WIJAYA, S.Pd.',
            'nip' => '199203152020122004',
        ]);

        // Auto-fill dropdowns appear on SPPD, Surat Umum, and BHP Keluar forms
        $this->actingAs($staf)->get('/surat-perjalanan-dinas/create')
            ->assertStatus(200)
            ->assertSee('sppd_employee_picker')
            ->assertSee('BUDI SANTOSO, S.Pd.');

        $this->actingAs($staf)->get('/surat-umum/create')
            ->assertStatus(200)
            ->assertSee('surat_employee_picker')
            ->assertSee('BUDI SANTOSO, S.Pd.');

        $this->actingAs($staf)->get('/bhp/keluar/create')
            ->assertStatus(200)
            ->assertSee('bhp_employee_picker')
            ->assertSee('BUDI SANTOSO, S.Pd.');
    }

    public function test_permintaan_bhp_publik_tanpa_login_dan_persetujuan_tu(): void
    {
        $item = BhpItem::where('kode_barang', 'ATK-001')->firstOrFail();
        $initialStock = $item->stok_saat_ini;

        // Akses tanpa login berhasil
        $this->get('/permintaan-bhp')
            ->assertStatus(200)
            ->assertSee($item->nama_barang);

        $this->post('/permintaan-bhp', [
            'nama_pemohon' => 'SRI MULYANI, S.Pd.',
            'jabatan_unit' => 'Guru Matematika',
            'no_hp' => '081234567893',
            'bhp_item_id' => $item->id,
            'jumlah' => 2,
            'keperluan' => 'Keperluan ulangan harian',
        ])->assertRedirect(route('bhp.permintaan.public'));

        $req = BhpRequest::where('nama_pemohon', 'SRI MULYANI, S.Pd.')->firstOrFail();
        $this->assertEquals('Menunggu', $req->status);

        // Cek status tanpa login
        $this->get('/permintaan-bhp?kode='.$req->kode_permintaan)
            ->assertStatus(200)
            ->assertSee($req->kode_permintaan)
            ->assertSee('Menunggu');

        // Staf TU menyetujui dan stok otomatis berkurang
        $staf = User::where('role', 'staf_tu')->firstOrFail();

        // Notifikasi popup JSON mendeteksi permintaan barang yang menunggu
        $this->actingAs($staf)->getJson(route('notifications.summary'))
            ->assertStatus(200)
            ->assertJsonFragment(['category' => 'Permintaan BHP']);

        $this->actingAs($staf)->get('/bhp/permintaan')->assertStatus(200)->assertSee($req->kode_permintaan);
        $this->actingAs($staf)->post(route('bhp.permintaan.approve', $req))->assertRedirect();

        $this->assertEquals('Disetujui', $req->fresh()->status);
        $this->assertEquals($initialStock - 2, $item->fresh()->stok_saat_ini);
    }

    public function test_admin_tu_bisa_edit_dan_hapus_semua_modul_tambahan(): void
    {
        $adminTu = User::where('role', 'admin_tu')->firstOrFail();

        // 1. Kunjungan Index & Edit
        $this->actingAs($adminTu)->get(route('kunjungan.index'))
            ->assertStatus(200)
            ->assertSee('Dasbor Buku Tamu Digital');
        $guest = Guest::firstOrFail();
        $this->actingAs($adminTu)->get(route('kunjungan.edit', $guest))->assertStatus(200);
        $this->actingAs($adminTu)->put(route('kunjungan.update', $guest), [
            'nama_lengkap' => $guest->nama_lengkap.' (Edited)',
            'kategori' => $guest->kategori,
            'instansi_alamat' => $guest->instansi_alamat,
            'no_hp' => $guest->no_hp,
            'pihak_dituju' => $guest->pihak_dituju,
            'keperluan' => $guest->keperluan,
        ])->assertRedirect(route('kunjungan.index'));
        $this->assertStringContainsString('(Edited)', $guest->fresh()->nama_lengkap);

        // 2. BHP Masuk Edit & Delete
        $item = BhpItem::where('kode_barang', 'ATK-001')->firstOrFail();
        $trxMasuk = BhpTransaction::where('tipe', 'masuk')->where('bhp_item_id', $item->id)->firstOrFail();
        $this->actingAs($adminTu)->get(route('bhp.masuk.edit', $trxMasuk))->assertStatus(200);
        $this->actingAs($adminTu)->put(route('bhp.masuk.update', $trxMasuk), [
            'jumlah' => $trxMasuk->jumlah,
            'tanggal' => $trxMasuk->tanggal->format('Y-m-d'),
            'pemasok' => 'Toko Baru',
            'sumber_dana' => $trxMasuk->sumber_dana,
            'harga_satuan' => $trxMasuk->harga_satuan,
        ])->assertRedirect(route('bhp.masuk.index'));
        $this->assertEquals('Toko Baru', $trxMasuk->fresh()->pemasok);

        // 3. BHP Keluar Edit & Delete
        $trxKeluar = BhpTransaction::create([
            'bhp_item_id' => $item->id,
            'user_id' => $adminTu->id,
            'tipe' => 'keluar',
            'jumlah' => 1,
            'tanggal' => today()->toDateString(),
            'penerima' => 'Guru Uji',
            'keperluan' => 'Uji Edit',
        ]);
        $this->actingAs($adminTu)->get(route('bhp.keluar.edit', $trxKeluar))->assertStatus(200);
        $this->actingAs($adminTu)->delete(route('bhp.keluar.destroy', $trxKeluar))->assertRedirect(route('bhp.keluar.index'));

        // 4. Stock Opname Edit & Delete
        $opname = BhpStockOpname::firstOrFail();
        $this->actingAs($adminTu)->get(route('bhp.stock-opname.edit', $opname))->assertStatus(200);
        $this->actingAs($adminTu)->delete(route('bhp.stock-opname.destroy', $opname))->assertRedirect(route('bhp.stock-opname.index'));

        // 5. Monitoring Surat & Barang Keluar (terpisah halaman, khusus admin_tu)
        $staf = User::where('role', 'staf_tu')->firstOrFail();
        $this->actingAs($staf)->get(route('monitoring.surat'))->assertStatus(403);
        $this->actingAs($staf)->get(route('monitoring.bhp'))->assertStatus(403);

        $this->actingAs($adminTu)->get(route('monitoring.surat'))
            ->assertStatus(200)
            ->assertSee('Dasbor Monitoring Surat');

        $this->actingAs($adminTu)->get(route('monitoring.bhp'))
            ->assertStatus(200)
            ->assertSee('Dasbor Monitoring Barang Keluar BHP');
    }

    public function test_admin_tu_dapat_melihat_icon_hapus_dan_menghapus_data_persuratan(): void
    {
        $adminTu = User::where('role', 'admin_tu')->firstOrFail();
        $stafTu = User::where('role', 'staf_tu')->firstOrFail();

        $incoming = IncomingLetter::firstOrFail();
        $outgoing = OutgoingLetter::firstOrFail();
        $sppd = OfficialTravel::firstOrFail();
        $general = GeneralLetter::firstOrFail();

        // Admin TU melihat tombol/icon hapus pada seluruh daftar menu Aplikasi Persuratan
        $this->actingAs($adminTu)->get(route('surat-masuk.index'))
            ->assertStatus(200)
            ->assertSee(route('surat-masuk.destroy', $incoming), false)
            ->assertSee('data-lucide="trash-2"', false);

        $this->actingAs($adminTu)->get(route('surat-keluar.index'))
            ->assertStatus(200)
            ->assertSee(route('surat-keluar.destroy', $outgoing), false)
            ->assertSee('data-lucide="trash-2"', false);

        $this->actingAs($adminTu)->get(route('sppd.index'))
            ->assertStatus(200)
            ->assertSee(route('sppd.destroy', $sppd), false)
            ->assertSee('data-lucide="trash-2"', false);

        $this->actingAs($adminTu)->get(route('surat-umum.index'))
            ->assertStatus(200)
            ->assertSee(route('surat-umum.destroy', $general), false)
            ->assertSee('data-lucide="trash-2"', false);

        $this->actingAs($adminTu)->get(route('klasifikasi-surat.index'))
            ->assertStatus(200)
            ->assertSee('data-lucide="trash-2"', false);

        // Staf TU tidak melihat tombol hapus dan ditolak jika mencoba menghapus
        $this->actingAs($stafTu)->get(route('surat-masuk.index'))
            ->assertStatus(200)
            ->assertDontSee('Hapus Surat Masuk', false);
        $this->actingAs($stafTu)->get(route('surat-keluar.index'))
            ->assertStatus(200)
            ->assertDontSee('Hapus Surat Keluar', false);
        $this->actingAs($stafTu)->get(route('sppd.index'))
            ->assertStatus(200)
            ->assertDontSee('Hapus SPPD', false);
        $this->actingAs($stafTu)->get(route('surat-umum.index'))
            ->assertStatus(200)
            ->assertDontSee('Hapus Surat Umum', false);
        $this->actingAs($stafTu)->delete(route('surat-masuk.destroy', $incoming))->assertStatus(403);
        $this->actingAs($stafTu)->delete(route('surat-keluar.destroy', $outgoing))->assertStatus(403);
        $this->actingAs($stafTu)->delete(route('sppd.destroy', $sppd))->assertStatus(403);
        $this->actingAs($stafTu)->delete(route('surat-umum.destroy', $general))->assertStatus(403);

        // Admin TU dapat menghapus data dari masing-masing modul persuratan
        $this->actingAs($adminTu)->delete(route('surat-masuk.destroy', $incoming))->assertRedirect(route('surat-masuk.index'));
        $this->actingAs($adminTu)->delete(route('surat-keluar.destroy', $outgoing))->assertRedirect(route('surat-keluar.index'));
        $this->actingAs($adminTu)->delete(route('sppd.destroy', $sppd))->assertRedirect(route('sppd.index'));
        $this->actingAs($adminTu)->delete(route('surat-umum.destroy', $general))->assertRedirect(route('surat-umum.index'));

        $this->assertSoftDeleted('incoming_letters', ['id' => $incoming->id]);
        $this->assertSoftDeleted('outgoing_letters', ['id' => $outgoing->id]);
        $this->assertSoftDeleted('official_travels', ['id' => $sppd->id]);
        $this->assertSoftDeleted('general_letters', ['id' => $general->id]);
    }

    public function test_surat_keluar_format_resmi_dan_cetak(): void
    {
        $stafTu = User::where('role', 'staf_tu')->firstOrFail();
        $cls = LetterClassification::firstOrFail();

        $this->actingAs($stafTu)->post(route('surat-keluar.store'), [
            'nomor_surat' => '400.3.5.6/361/15.4.76',
            'classification_id' => $cls->id,
            'tanggal_surat' => '2026-10-27',
            'sifat' => 'Terbatas',
            'lampiran' => '-',
            'tujuan' => "Kepala Dinas P dan K\nKabupaten Cilacap",
            'tempat_tujuan' => 'CILACAP',
            'perihal' => 'Usulan Data Prioritas Calon Penerima PIP SMP Fase 2 Tahun 2026',
            'isi_surat' => '<p>Dengan hormat, kami sampaikan usulan calon penerima PIP.<script>alert(1)</script></p>',
            'penandatangan_jabatan' => 'Kepala Sekolah',
            'penandatangan_nama' => 'Drs. DIRWANTO',
            'penandatangan_pangkat' => 'Pembina Utama Muda',
            'penandatangan_nip' => '196705121995121002',
        ])->assertRedirect();

        $letter = OutgoingLetter::where('nomor_surat', '400.3.5.6/361/15.4.76')->firstOrFail();

        $this->actingAs($stafTu)->get(route('surat-keluar.index'))
            ->assertStatus(200)
            ->assertSee(route('surat-keluar.cetak', $letter), false);

        $this->actingAs($stafTu)->get(route('surat-keluar.show', $letter))
            ->assertStatus(200)
            ->assertSee(route('surat-keluar.cetak', $letter), false)
            ->assertSee('Terbatas');

        $this->actingAs($stafTu)->get(route('surat-keluar.cetak', $letter))
            ->assertStatus(200)
            ->assertSee('Sampang, 27 Oktober 2026')
            ->assertSee('400.3.5.6/361/15.4.76')
            ->assertSee('Terbatas')
            ->assertSee('Yth. Kepala Dinas P dan K')
            ->assertSee('CILACAP')
            ->assertSee('Drs. DIRWANTO')
            ->assertSee('Pembina Utama Muda')
            ->assertSee('NIP. 196705121995121002')
            ->assertDontSee('<script>', false);
    }
}
