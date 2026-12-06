<?php

namespace Database\Seeders;

use App\Models\BhpItem;
use App\Models\BhpStockOpname;
use App\Models\BhpTransaction;
use App\Models\Disposition;
use App\Models\Employee;
use App\Models\GeneralLetter;
use App\Models\Guest;
use App\Models\IncomingLetter;
use App\Models\LetterClassification;
use App\Models\OfficialTravel;
use App\Models\OutgoingLetter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() && ! ($this->command?->hasOption('force') && $this->command?->option('force'))) {
            $this->command?->error('DatabaseSeeder diblokir pada environment production demi keamanan. Gunakan --force jika benar-benar diperlukan.');

            return;
        }

        // 1. 4 Akun Uji Coba (password: password)
        $kepsek = User::create([
            'name' => 'Drs. H. Ahmad Fauzi, M.Pd.',
            'email' => 'kepsek@smpn1sampang.sch.id',
            'nip' => '196805121994031008',
            'jabatan' => 'Kepala Sekolah',
            'role' => 'kepala_sekolah',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $adminTu = User::create([
            'name' => 'Siti Aminah, S.Sos.',
            'email' => 'admintu@smpn1sampang.sch.id',
            'nip' => '197508172000032005',
            'jabatan' => 'Kepala Tata Usaha',
            'role' => 'admin_tu',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $stafTu = User::create([
            'name' => 'Budi Santoso, A.Md.',
            'email' => 'staftu@smpn1sampang.sch.id',
            'nip' => '198903212015021002',
            'jabatan' => 'Staf Administrasi & Persuratan',
            'role' => 'staf_tu',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $piket = User::create([
            'name' => 'Rina Wahyuni',
            'email' => 'piket@smpn1sampang.sch.id',
            'nip' => null,
            'jabatan' => 'Petugas Resepsionis & Piket',
            'role' => 'piket',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        // 2. Master Klasifikasi Surat
        $classifications = [
            ['kode' => '005', 'nama' => 'Undangan', 'keterangan' => 'Surat undangan rapat, acara dinas, dan kegiatan sekolah'],
            ['kode' => '421', 'nama' => 'Pendidikan', 'keterangan' => 'Kurikulum, kesiswaan, ujian, dan kegiatan belajar mengajar'],
            ['kode' => '422', 'nama' => 'Administrasi Sekolah', 'keterangan' => 'Tata usaha sekolah, kalender akademik, dan laporan bulanan'],
            ['kode' => '800', 'nama' => 'Kepegawaian', 'keterangan' => 'Mutasi, kenaikan pangkat, cuti, dan pembinaan GTK'],
            ['kode' => '900', 'nama' => 'Keuangan / BOS', 'keterangan' => 'Anggaran, SPJ Dana BOS, APBD, dan pelaporan keuangan'],
        ];

        $classMap = [];
        foreach ($classifications as $item) {
            $classMap[$item['kode']] = LetterClassification::create($item);
        }

        // 3. Contoh Data Buku Tamu
        $guests = [
            [
                'nama_lengkap' => 'H. Moh. Ridwan',
                'kategori' => 'Wali Murid',
                'instansi_alamat' => 'Jl. Panglima Sudirman No. 45, Sampang',
                'no_hp' => '081234567890',
                'pihak_dituju' => 'Wali Kelas VIII-A / BK',
                'keperluan' => 'Konsultasi perkembangan belajar siswa atas nama Ananda Raka Pratama',
                'check_in' => now()->subHours(2),
                'check_out' => null,
            ],
            [
                'nama_lengkap' => 'Dra. Nurul Hidayati, M.Si.',
                'kategori' => 'Dinas Pendidikan',
                'instansi_alamat' => 'Dinas Pendidikan Kabupaten Sampang',
                'no_hp' => '081330112233',
                'pihak_dituju' => 'Kepala Sekolah',
                'keperluan' => 'Monitoring dan Evaluasi Persiapan ANBK',
                'check_in' => now()->subHours(3)->subMinutes(15),
                'check_out' => now()->subHours(1)->subMinutes(10),
                'checked_out_by' => $piket->id,
            ],
            [
                'nama_lengkap' => 'Andi Kurniawan',
                'kategori' => 'Mitra/Vendor',
                'instansi_alamat' => 'CV. Karya Mandiri Sampang',
                'no_hp' => '085231998877',
                'pihak_dituju' => 'Kepala Tata Usaha / Bendahara BOS',
                'keperluan' => 'Pengiriman ATK dan penagihan nota pembelian triwulan',
                'check_in' => now()->subHours(1),
                'check_out' => null,
            ],
            [
                'nama_lengkap' => 'Sulastri',
                'kategori' => 'Umum',
                'instansi_alamat' => 'Kelurahan Dalpenang, Sampang',
                'no_hp' => '087850123456',
                'pihak_dituju' => 'Staf Tata Usaha',
                'keperluan' => 'Legalisir ijazah alumni tahun kelulusan 2021',
                'check_in' => now()->subDays(1)->setTime(9, 20),
                'check_out' => now()->subDays(1)->setTime(10, 5),
                'checked_out_by' => $piket->id,
            ],
        ];

        foreach ($guests as $g) {
            Guest::create($g);
        }

        // 4. Contoh Surat Masuk & Disposisi
        $sm1 = IncomingLetter::create([
            'nomor_agenda' => 'SM/' . now()->format('Y') . '/001',
            'nomor_surat' => '421.3/112/434.202/' . now()->format('Y'),
            'tanggal_surat' => now()->subDays(5)->toDateString(),
            'tanggal_diterima' => now()->subDays(4)->toDateString(),
            'pengirim' => 'Dinas Pendidikan Kabupaten Sampang',
            'perihal' => 'Undangan Rapat Koordinasi Kepala Sekolah Persiapan ANBK',
            'classification_id' => $classMap['005']->id,
            'sifat' => 'Penting',
            'created_by' => $stafTu->id,
        ]);

        Disposition::create([
            'incoming_letter_id' => $sm1->id,
            'user_id' => $kepsek->id,
            'tujuan_disposisi' => 'Waka Kurikulum & Proktor ANBK',
            'isi_instruksi' => 'Segera siapkan data kesiapan perangkat lab komputer dan jadwalkan simulasi.',
            'batas_waktu' => now()->addDays(2)->toDateString(),
            'status' => 'Diproses',
            'catatan_tindak_lanjut' => 'Sedang dilakukan pengecekan 40 unit PC di Lab Komputer 1 dan 2.',
        ]);

        $sm2 = IncomingLetter::create([
            'nomor_agenda' => 'SM/' . now()->format('Y') . '/002',
            'nomor_surat' => '800/045/BKPSDM/' . now()->format('Y'),
            'tanggal_surat' => now()->subDays(3)->toDateString(),
            'tanggal_diterima' => now()->subDays(2)->toDateString(),
            'pengirim' => 'BKPSDM Kabupaten Sampang',
            'perihal' => 'Permintaan Pemutakhiran Data Kepegawaian ASN & PPPK',
            'classification_id' => $classMap['800']->id,
            'sifat' => 'Biasa',
            'created_by' => $stafTu->id,
        ]);

        Disposition::create([
            'incoming_letter_id' => $sm2->id,
            'user_id' => $kepsek->id,
            'tujuan_disposisi' => 'Kepala Tata Usaha (Siti Aminah)',
            'isi_instruksi' => 'Koordinasikan dengan seluruh guru ASN/PPPK untuk mengumpulkan berkas SK terbaru.',
            'batas_waktu' => now()->addDays(5)->toDateString(),
            'status' => 'Belum Diproses',
        ]);

        IncomingLetter::create([
            'nomor_agenda' => 'SM/' . now()->format('Y') . '/003',
            'nomor_surat' => '900/204/BOS-SMP/' . now()->format('Y'),
            'tanggal_surat' => now()->subDays(1)->toDateString(),
            'tanggal_diterima' => now()->toDateString(),
            'pengirim' => 'Tim Manajemen BOS Kab. Sampang',
            'perihal' => 'Batas Akhir Rekonsiliasi Laporan Realisasi Dana BOS Tahap II',
            'classification_id' => $classMap['900']->id,
            'sifat' => 'Rahasia',
            'created_by' => $stafTu->id,
        ]);

        // 5. Contoh Surat Keluar
        OutgoingLetter::create([
            'nomor_surat' => '421/015/434.202.1/' . now()->format('Y'),
            'classification_id' => $classMap['421']->id,
            'tanggal_surat' => now()->subDays(4)->toDateString(),
            'tujuan' => 'Orang Tua / Wali Murid Kelas VII, VIII, IX',
            'perihal' => 'Pemberitahuan Pelaksanaan Penilaian Tengah Semester (PTS) Ganjil',
            'ringkasan' => 'Surat edaran jadwal PTS Ganjil dan tata tertib peserta ujian.',
            'created_by' => $stafTu->id,
        ]);

        OutgoingLetter::create([
            'nomor_surat' => '422/016/434.202.1/' . now()->format('Y'),
            'classification_id' => $classMap['422']->id,
            'tanggal_surat' => now()->toDateString(),
            'tujuan' => 'Kepala Dinas Pendidikan Kabupaten Sampang',
            'perihal' => 'Laporan Bulanan Keadaan Siswa dan Guru SMP Negeri 1 Sampang',
            'ringkasan' => 'Penyampaian data rekapitulasi absensi dan jumlah rombel bulan berjalan.',
            'created_by' => $adminTu->id,
        ]);

        // 6. Contoh Surat Perjalanan Dinas (SPPD)
        OfficialTravel::create([
            'nomor_sppd' => 'SPPD/' . now()->format('Y') . '/001',
            'nomor_surat_tugas' => '800/021/434.202.1/' . now()->format('Y'),
            'pegawai_nama' => 'Siti Aminah, S.Sos.',
            'pegawai_nip' => '197508172000032005',
            'jabatan' => 'Kepala Tata Usaha',
            'maksud_perjalanan' => 'Menghadiri Rapat Koordinasi Pengelolaan Dana BOS dan SPJ Elektronik Tingkat Provinsi',
            'tempat_berangkat' => 'SMP Negeri 1 Sampang',
            'tempat_tujuan' => 'Dinas Pendidikan Provinsi Jawa Timur, Surabaya',
            'tanggal_berangkat' => now()->addDays(2)->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'lama_hari' => 2,
            'alat_angkut' => 'Kendaraan Dinas / Umum',
            'sumber_dana' => 'BOS Reguler',
            'estimasi_biaya' => 850000,
            'status' => 'Disetujui',
            'approved_by' => $kepsek->id,
            'approved_at' => now(),
            'created_by' => $stafTu->id,
        ]);

        OfficialTravel::create([
            'nomor_sppd' => 'SPPD/' . now()->format('Y') . '/002',
            'nomor_surat_tugas' => '800/022/434.202.1/' . now()->format('Y'),
            'pegawai_nama' => 'Budi Santoso, A.Md.',
            'pegawai_nip' => '198903212015021002',
            'jabatan' => 'Staf Administrasi & Persuratan',
            'maksud_perjalanan' => 'Bimbingan Teknis Pengelolaan Arsip Digital & Dapodik Kab. Sampang',
            'tempat_berangkat' => 'SMP Negeri 1 Sampang',
            'tempat_tujuan' => 'Aula Dinas Pendidikan Kabupaten Sampang',
            'tanggal_berangkat' => now()->addDays(5)->toDateString(),
            'tanggal_kembali' => now()->addDays(5)->toDateString(),
            'lama_hari' => 1,
            'alat_angkut' => 'Sepeda Motor Pribadi',
            'sumber_dana' => 'BOS Reguler',
            'estimasi_biaya' => 150000,
            'status' => 'Draft',
            'created_by' => $stafTu->id,
        ]);

        // 7. Contoh Surat Umum
        GeneralLetter::create([
            'nomor_surat' => '421/018/434.202.1/' . now()->format('Y'),
            'jenis_surat' => 'Surat Keterangan',
            'classification_id' => $classMap['421']->id,
            'tanggal_surat' => now()->toDateString(),
            'pihak_terkait' => 'Ananda Raka Pratama (Kelas VIII-A / NISN: 0102345678)',
            'perihal' => 'Surat Keterangan Siswa Aktif',
            'isi_surat' => "Yang bertanda tangan di bawah ini Kepala SMP Negeri 1 Sampang menerangkan dengan sesungguhnya bahwa:\n\nNama: Raka Pratama\nKelas: VIII-A\nNISN: 0102345678\n\nAdalah benar peserta didik aktif pada SMP Negeri 1 Sampang Tahun Pelajaran berjalan. Surat keterangan ini dibuat untuk keperluan pengurusan Program Indonesia Pintar (PIP).",
            'created_by' => $stafTu->id,
        ]);

        GeneralLetter::create([
            'nomor_surat' => '422/019/434.202.1/' . now()->format('Y'),
            'jenis_surat' => 'Surat Edaran',
            'classification_id' => $classMap['422']->id,
            'tanggal_surat' => now()->subDays(1)->toDateString(),
            'pihak_terkait' => 'Seluruh Guru, Staf TU, dan Siswa SMP Negeri 1 Sampang',
            'perihal' => 'Edaran Kebersihan Lingkungan Sekolah & Jumat Bersih',
            'isi_surat' => 'Dalam rangka menjaga kebersihan dan kenyamanan lingkungan belajar, seluruh warga sekolah diharapkan berpartisipasi aktif dalam kegiatan Jumat Bersih mulai pukul 07.00 WIB.',
            'created_by' => $adminTu->id,
        ]);

        // 8. 10 Item ATK/BHP & Riwayat Transaksi
        $bhpItems = [
            ['kode_barang' => 'ATK-001', 'nama_barang' => 'Kertas HVS A4 70gsm (Sidu)', 'kategori' => 'ATK', 'satuan' => 'Rim', 'lokasi_penyimpanan' => 'Lemari TU Rak A1', 'stok_saat_ini' => 24, 'stok_minimum' => 10],
            ['kode_barang' => 'ATK-002', 'nama_barang' => 'Kertas HVS F4 70gsm (Sidu)', 'kategori' => 'ATK', 'satuan' => 'Rim', 'lokasi_penyimpanan' => 'Lemari TU Rak A2', 'stok_saat_ini' => 6, 'stok_minimum' => 10],
            ['kode_barang' => 'ATK-003', 'nama_barang' => 'Spidol Whiteboard Snowman Hitam', 'kategori' => 'ATK', 'satuan' => 'Dus', 'lokasi_penyimpanan' => 'Lemari TU Rak B1', 'stok_saat_ini' => 15, 'stok_minimum' => 5],
            ['kode_barang' => 'ATK-004', 'nama_barang' => 'Tinta Printer Epson 003 Hitam', 'kategori' => 'ATK', 'satuan' => 'Botol', 'lokasi_penyimpanan' => 'Laci Meja Staf TU', 'stok_saat_ini' => 3, 'stok_minimum' => 4],
            ['kode_barang' => 'ATK-005', 'nama_barang' => 'Bolpoin Standard AE7 Hitam', 'kategori' => 'ATK', 'satuan' => 'Pack', 'lokasi_penyimpanan' => 'Lemari TU Rak B2', 'stok_saat_ini' => 12, 'stok_minimum' => 5],
            ['kode_barang' => 'ATK-006', 'nama_barang' => 'Map Snellhecter Plastik Folio', 'kategori' => 'ATK', 'satuan' => 'Pcs', 'lokasi_penyimpanan' => 'Lemari TU Rak C1', 'stok_saat_ini' => 45, 'stok_minimum' => 20],
            ['kode_barang' => 'KBR-001', 'nama_barang' => 'Cairan Pembersih Lantai (Wipol 780ml)', 'kategori' => 'Kebersihan', 'satuan' => 'Botol', 'lokasi_penyimpanan' => 'Gudang Kebersihan', 'stok_saat_ini' => 4, 'stok_minimum' => 6],
            ['kode_barang' => 'KBR-002', 'nama_barang' => 'Sabun Cuci Tangan Cair (500ml)', 'kategori' => 'Kebersihan', 'satuan' => 'Botol', 'lokasi_penyimpanan' => 'Gudang Kebersihan', 'stok_saat_ini' => 18, 'stok_minimum' => 8],
            ['kode_barang' => 'LAB-001', 'nama_barang' => 'Kertas Lakmus Merah & Biru', 'kategori' => 'Lab', 'satuan' => 'Box', 'lokasi_penyimpanan' => 'Lemari Lab IPA', 'stok_saat_ini' => 8, 'stok_minimum' => 3],
            ['kode_barang' => 'UKS-001', 'nama_barang' => 'Kasa Steril & Plester Luka', 'kategori' => 'UKS', 'satuan' => 'Box', 'lokasi_penyimpanan' => 'Kotak P3K Ruang UKS', 'stok_saat_ini' => 2, 'stok_minimum' => 5],
        ];

        $createdItems = [];
        foreach ($bhpItems as $item) {
            $createdItems[$item['kode_barang']] = BhpItem::create($item);
        }

        $transactions = [
            ['bhp_item_id' => $createdItems['ATK-001']->id, 'user_id' => $stafTu->id, 'tipe' => 'masuk', 'jumlah' => 30, 'tanggal' => now()->subDays(12)->toDateString(), 'pemasok' => 'CV. Karya Mandiri Sampang', 'sumber_dana' => 'BOS Reguler', 'harga_satuan' => 48000, 'total_harga' => 1440000],
            ['bhp_item_id' => $createdItems['ATK-001']->id, 'user_id' => $stafTu->id, 'tipe' => 'keluar', 'jumlah' => 6, 'tanggal' => now()->subDays(5)->toDateString(), 'penerima' => 'Panitia PTS Ganjil', 'keperluan' => 'Pencetakan naskah soal dan lembar jawab siswa'],
            ['bhp_item_id' => $createdItems['ATK-002']->id, 'user_id' => $stafTu->id, 'tipe' => 'masuk', 'jumlah' => 15, 'tanggal' => now()->subDays(12)->toDateString(), 'pemasok' => 'CV. Karya Mandiri Sampang', 'sumber_dana' => 'BOS Reguler', 'harga_satuan' => 54000, 'total_harga' => 810000],
            ['bhp_item_id' => $createdItems['ATK-002']->id, 'user_id' => $stafTu->id, 'tipe' => 'keluar', 'jumlah' => 9, 'tanggal' => now()->subDays(3)->toDateString(), 'penerima' => 'Tata Usaha & Kurikulum', 'keperluan' => 'Pembuatan modul ajar dan administrasi kelas'],
            ['bhp_item_id' => $createdItems['KBR-001']->id, 'user_id' => $stafTu->id, 'tipe' => 'masuk', 'jumlah' => 10, 'tanggal' => now()->subDays(8)->toDateString(), 'pemasok' => 'Swalayan Sumber Rezeki', 'sumber_dana' => 'APBD', 'harga_satuan' => 22000, 'total_harga' => 220000],
            ['bhp_item_id' => $createdItems['KBR-001']->id, 'user_id' => $stafTu->id, 'tipe' => 'keluar', 'jumlah' => 6, 'tanggal' => now()->subDays(1)->toDateString(), 'penerima' => 'Petugas Kebersihan Sekolah', 'keperluan' => 'Pembersihan rutin ruang kelas dan aula'],
            ['bhp_item_id' => $createdItems['UKS-001']->id, 'user_id' => $stafTu->id, 'tipe' => 'masuk', 'jumlah' => 5, 'tanggal' => now()->subDays(7)->toDateString(), 'pemasok' => 'Apotek Sehat Sampang', 'sumber_dana' => 'BOS Reguler', 'harga_satuan' => 35000, 'total_harga' => 175000],
            ['bhp_item_id' => $createdItems['UKS-001']->id, 'user_id' => $stafTu->id, 'tipe' => 'keluar', 'jumlah' => 3, 'tanggal' => now()->toDateString(), 'penerima' => 'Pembina UKS', 'keperluan' => 'Persiapan P3K kegiatan upacara & olahraga'],
        ];

        foreach ($transactions as $trx) {
            BhpTransaction::create($trx);
        }

        BhpStockOpname::create([
            'bhp_item_id' => $createdItems['ATK-004']->id,
            'user_id' => $stafTu->id,
            'tanggal_opname' => now()->toDateString(),
            'stok_sistem' => 3,
            'stok_fisik' => 2,
            'selisih' => -1,
            'catatan' => '1 botol sudah dibuka dan terpasang di printer TU',
            'status' => 'Draft',
        ]);

        // 9. Data Guru & Karyawan (sesuai Template Pegawai)
        $employees = [
            ['nama_lengkap' => 'Drs. DIRWANTO', 'nip' => '19670512 199512 1 002', 'pangkat_golongan' => 'Pembina Utama Muda / IV-c', 'jabatan' => 'Kepala SMP Negeri 1 Sampang', 'peran' => 'pimpinan', 'status_kepegawaian' => 'PNS', 'tempat_lahir' => 'Cilacap', 'tanggal_lahir' => '1967-05-12', 'no_hp' => '081234567890'],
            ['nama_lengkap' => 'NUR KHAEFI', 'nip' => '19820901202521 1 035', 'pangkat_golongan' => 'PPPK / V', 'jabatan' => 'Pengadministrasi Perkantoran', 'peran' => 'staf', 'status_kepegawaian' => 'PPPK', 'tempat_lahir' => 'Cilacap', 'tanggal_lahir' => '1982-09-01', 'no_hp' => '085712345678'],
            ['nama_lengkap' => 'SUHARIYADI, S.Pd., M.M.', 'nip' => '19710314 199802 1 003', 'pangkat_golongan' => 'Pembina Tk. I / IV-b', 'jabatan' => 'Waka Kurikulum & Guru Matematika', 'peran' => 'guru', 'status_kepegawaian' => 'PNS', 'tempat_lahir' => 'Banyumas', 'tanggal_lahir' => '1971-03-14', 'no_hp' => '081398765432'],
            ['nama_lengkap' => 'SRI MULYANI, S.Pd.', 'nip' => '19740620 200003 2 004', 'pangkat_golongan' => 'Pembina / IV-a', 'jabatan' => 'Waka Kesiswaan & Guru Bahasa Indonesia', 'peran' => 'guru', 'status_kepegawaian' => 'PNS', 'tempat_lahir' => 'Cilacap', 'tanggal_lahir' => '1974-06-20', 'no_hp' => '081298765432'],
            ['nama_lengkap' => 'SITI FATIMAH, A.Md.', 'nip' => '19850410 201101 2 015', 'pangkat_golongan' => 'Pengatur Tk. I / II-d', 'jabatan' => 'Koordinator Tata Usaha & Kepegawaian', 'peran' => 'staf', 'status_kepegawaian' => 'PNS', 'tempat_lahir' => 'Cilacap', 'tanggal_lahir' => '1985-04-10', 'no_hp' => '087812345678'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }
    }
}
