<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPPD — {{ $officialTravel->nomor_sppd }}</title>
    <style>
        @page { size: A4 portrait; margin: 10mm 14mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px 0;
            background: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            font-size: 9.5pt;
            line-height: 1.3;
        }
        .no-print {
            max-width: 210mm;
            margin: 0 auto 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 12px;
        }
        .btn-print {
            background: #1d4ed8;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 16px;
            background: #fff;
            padding: 10mm 14mm;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .paper { width: 100%; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
            .page-break { page-break-before: always; }
        }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 66px; text-align: center; vertical-align: middle; }
        .kop-logo img { width: 60px; height: auto; }
        .kop-text { text-align: center; line-height: 1.18; }
        .kop-text .l1 { font-size: 10.5pt; }
        .kop-text .l2 { font-size: 11pt; }
        .kop-text .l3 { font-size: 14pt; font-weight: 700; margin: 1px 0; }
        .kop-text .l4 { font-size: 8pt; }
        .kop-line { border-top: 2.5px solid #000; border-bottom: 1px solid #000; height: 2px; margin: 4px 0 8px; }
        .sppd-meta-top { display: flex; justify-content: flex-end; font-size: 9pt; margin-bottom: 6px; }
        .sppd-title { text-align: center; margin-bottom: 10px; }
        .sppd-title .t1 { font-size: 11pt; font-weight: 700; text-decoration: underline; }
        .sppd-grid { width: 100%; border-collapse: collapse; font-size: 9pt; }
        .sppd-grid td, .sppd-grid th { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        .sub-tbl { width: 100%; border-collapse: collapse; font-size: 8.5pt; }
        .sub-tbl td, .sub-tbl th { border: 1px solid #000; padding: 3px 5px; }
        .ttd-wrap { margin-top: 16px; display: flex; justify-content: flex-end; }
        .ttd-box { width: 72mm; font-size: 9pt; }
        .ttd-space { height: 15mm; }
        .p2-tbl { width: 100%; border-collapse: collapse; font-size: 8.8pt; }
        .p2-tbl td { border: 1px solid #000; padding: 5px 7px; vertical-align: top; }
        .line-row { border-bottom: 1px solid #333; height: 21px; }
    </style>
</head>
<body>
    <div class="no-print">
        <span>Pratinjau Cetak SPPD (3 Halaman Resmi)</span>
        <button onclick="window.print()" class="btn-print">Cetak SPPD</button>
    </div>

    <!-- HALAMAN 1 -->
    <div class="paper">
        <table class="kop-table">
            <tr>
                <td class="kop-logo"><img src="{{ asset('images/logo_cilacap.png') }}" alt="Logo Cilacap"></td>
                <td class="kop-text">
                    <div class="l1">PEMERINTAH KABUPATEN CILACAP</div>
                    <div class="l2">DINAS PENDIDIKAN DAN KEBUDAYAAN</div>
                    <div class="l3">SMP NEGERI 1 SAMPANG</div>
                    <div class="l4">Jalan Tugu Timur, Nomor 34, Sampang, Sampang, Cilacap, Jawa Tengah, 53273</div>
                    <div class="l4">Telepon 0282-697072 Faksimale :</div>
                    <div class="l4">Laman : www.smp1sampang.sch.id Pos-el : smp1sampang@gmail.com</div>
                </td>
                <td class="kop-logo"><img src="{{ asset('images/logo_smpn1sampang_kop.png') }}" alt="Logo SMPN 1 Sampang"></td>
            </tr>
        </table>
        <div class="kop-line"></div>

        <div class="sppd-meta-top">
            <table>
                <tr><td>Nomor</td><td>:</td><td>{{ $officialTravel->nomor_sppd }}</td></tr>
                <tr><td>Lembar ke</td><td>:</td><td></td></tr>
            </table>
        </div>

        <div class="sppd-title">
            <div class="t1">SURAT PERINTAH PERJALANAN DINAS</div>
            <div>( SPPD )</div>
        </div>

        <table class="sppd-grid">
            <tr>
                <td style="width: 24px; text-align: center;">1.</td>
                <td style="width: 215px;">Pejabat yang memberi perintah</td>
                <td style="width: 10px; text-align: center;">:</td>
                <td>Kepala Sekolah SMP Negeri 1 Sampang</td>
            </tr>
            <tr>
                <td style="text-align: center;">2.</td>
                <td>Nama/NIP Pegawai diperintah mengadakan perjalanan dinas</td>
                <td style="text-align: center;">:</td>
                <td>
                    <div>{{ $officialTravel->pegawai_nama }}</div>
                    <div>NIP. {{ $officialTravel->pegawai_nip ?? '-' }}</div>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">3.</td>
                <td>a. Pangkat dan Golongan</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->pangkat_gol ?? '-' }}</td>
            </tr>
            <tr>
                <td></td>
                <td>b. Jabatan / Instansi</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->jabatan }} / SMP Negeri 1 Sampang</td>
            </tr>
            <tr>
                <td></td>
                <td>c. Tingkat Biaya Perjalanan Dinas</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->sumber_dana }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">4.</td>
                <td>Maksud Perjalanan Dinas</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->maksud_perjalanan }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">5.</td>
                <td>Alat angkutan yang digunakan</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->alat_angkut }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">6.</td>
                <td>a. Tempat berangkat</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->tempat_berangkat }}</td>
            </tr>
            <tr>
                <td></td>
                <td>b. Tempat Tujuan</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->tempat_tujuan }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">7.</td>
                <td>a. Lamanya Perjalanan Dinas</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->lama_hari }} hari</td>
            </tr>
            <tr>
                <td></td>
                <td>b. Tanggal Berangkat</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->tanggal_berangkat->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td></td>
                <td>c. Tanggal harus kembali / tiba di tempat baru</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->tanggal_kembali->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">8.</td>
                <td>Pengikut :</td>
                <td style="text-align: center;"></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="3" style="padding: 0;">
                    <table class="sub-tbl">
                        <tr>
                            <th style="width: 34%; text-align: left; font-weight: 400;">Nama / NIP</th>
                            <th style="width: 28%; text-align: left; font-weight: 400;">PANGKAT/GOL/JAB</th>
                            <th style="width: 20%; text-align: left; font-weight: 400;">TGL. LAHIR</th>
                            <th style="width: 18%; text-align: left; font-weight: 400;">KET</th>
                        </tr>
                        <tr style="height: 22px;">
                            <td></td><td></td><td></td><td></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">9.</td>
                <td>Pembebanan Anggaran</td>
                <td style="text-align: center;">:</td>
                <td>{{ $officialTravel->sumber_dana }} (Estimasi: Rp {{ number_format($officialTravel->estimasi_biaya, 0, ',', '.') }})</td>
            </tr>
            <tr>
                <td></td>
                <td>a. SKPD / Unit Kerja</td>
                <td style="text-align: center;">:</td>
                <td>SMP Negeri 1 Sampang</td>
            </tr>
            <tr>
                <td></td>
                <td>b. Pasal Anggaran</td>
                <td style="text-align: center;">:</td>
                <td>-</td>
            </tr>
            <tr>
                <td style="text-align: center;">10</td>
                <td>Keterangan lain-lain</td>
                <td style="text-align: center;">:</td>
                <td>-</td>
            </tr>
        </table>

        <div class="ttd-wrap">
            <div class="ttd-box">
                <div>Sampang, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Kepala SMP Negeri 1 Sampang,</div>
                <div class="ttd-space"></div>
                <div style="font-weight: 700; text-decoration: underline;">Drs.DIRWANTO</div>
                <div>Pembina Utama Muda</div>
                <div>NIP. 19670512 199512 1 002</div>
            </div>
        </div>
    </div>

    <!-- HALAMAN 2 -->
    <div class="paper page-break">
        <table class="p2-tbl">
            <tr>
                <td style="width: 22px; text-align: center;">I</td>
                <td style="width: 47%;"></td>
                <td style="width: 48%;">
                    <div>Berangkat dari : {{ $officialTravel->tempat_berangkat }}</div>
                    <div>(Tempat Kedudukan) : Sampang</div>
                    <div>Ke : {{ $officialTravel->tempat_tujuan }}</div>
                    <div>Pada Tanggal : {{ $officialTravel->tanggal_berangkat->translatedFormat('d F Y') }}</div>
                    <div style="text-align: center; margin-top: 6px;">Kepala SMP N 1 Sampang</div>
                    <div style="height: 16mm;"></div>
                    <div style="text-align: center;">
                        <div style="font-weight: 700;">Drs. DIRWANTO</div>
                        <div>Pembina Utama Muda</div>
                        <div>NIP. 19670512 199512 1 002</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">II</td>
                <td>
                    <div>Tiba di : {{ $officialTravel->tempat_tujuan }}</div>
                    <div>Pada Tanggal : {{ $officialTravel->tanggal_berangkat->translatedFormat('d F Y') }}</div>
                    <div>Kepala</div>
                    <div style="height: 18mm;"></div>
                    <div>(.................................................)</div>
                    <div>NIP.</div>
                </td>
                <td>
                    <div>Berangkat dari : {{ $officialTravel->tempat_tujuan }}</div>
                    <div>Ke : {{ $officialTravel->tempat_berangkat }}</div>
                    <div>Pada Tanggal : {{ $officialTravel->tanggal_kembali->translatedFormat('d F Y') }}</div>
                    <div>Kepala</div>
                    <div style="height: 14mm;"></div>
                    <div>(.................................................)</div>
                    <div>NIP.</div>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">III</td>
                <td>
                    <div>Tiba di :</div>
                    <div>Pada Tanggal :</div>
                    <div>Kepala</div>
                    <div style="height: 16mm;"></div>
                    <div>(.................................................)</div>
                    <div>NIP.</div>
                </td>
                <td>
                    <div>Tiba di :</div>
                    <div>Ke :</div>
                    <div>Pada Tanggal :</div>
                    <div>Kepala</div>
                    <div style="height: 13mm;"></div>
                    <div>(.................................................)</div>
                    <div>NIP.</div>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">IV</td>
                <td>
                    <div>Tiba di :</div>
                    <div>Pada Tanggal :</div>
                    <div>Kepala</div>
                    <div style="height: 16mm;"></div>
                    <div>(.................................................)</div>
                    <div>NIP.</div>
                </td>
                <td>
                    <div>Tiba di :</div>
                    <div>Pada Tanggal :</div>
                    <div>Kepala</div>
                    <div style="height: 16mm;"></div>
                    <div>(.................................................)</div>
                    <div>NIP.</div>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">V</td>
                <td>
                    <div>Tiba di : {{ $officialTravel->tempat_berangkat }}</div>
                    <div>(Tempat Kedudukan) : Sampang</div>
                    <div>Pada Tanggal : {{ $officialTravel->tanggal_kembali->translatedFormat('d F Y') }}</div>
                    <div style="text-align: center; margin-top: 12px;">Kepala SMP Negeri 1 Sampang</div>
                    <div style="height: 14mm;"></div>
                    <div style="text-align: center;">
                        <div style="font-weight: 700;">Drs. DIRWANTO</div>
                        <div>Pembina Utama Muda</div>
                        <div>NIP. 19670512 199512 1 002</div>
                    </div>
                </td>
                <td>
                    <div style="text-align: justify;">Telah diperiksa dengan keterangan bahwa perjalanan tersebut atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.</div>
                    <div style="text-align: center; margin-top: 8px;">Kepala SMP N 1 Sampang</div>
                    <div style="height: 14mm;"></div>
                    <div style="text-align: center;">
                        <div style="font-weight: 700;">Drs. DIRWANTO</div>
                        <div>Pembina Utama Muda</div>
                        <div>NIP. 19670512 199512 1 002</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">VI</td>
                <td colspan="2">Catatan Lain-lain</td>
            </tr>
            <tr>
                <td style="text-align: center;">VII</td>
                <td colspan="2" style="text-align: justify;">
                    <div>PERHATIAN :</div>
                    <div>Pejabat yang berwenang menertibkan SPPD, pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba, serta bendarawan bertanggungjawab berdasarkan peraturan-peraturan keuangan Negara, apabila Negara menderita rugi akibat kesalahan, kelalaian dan kealpannya.</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- HALAMAN 3 -->
    <div class="paper page-break">
        <div style="font-weight: 700; margin-bottom: 10px;">III. HASIL PERJALANAN DINAS :</div>
        @for($i = 0; $i < 27; $i++)
            <div class="line-row"></div>
        @endfor

        <div class="ttd-wrap" style="margin-top: 24px;">
            <div class="ttd-box">
                <div>Yang diberi Tugas</div>
                <div class="ttd-space"></div>
                <div style="border-top: 1px solid #000; padding-top: 2px; font-weight: 700;">{{ $officialTravel->pegawai_nama }}</div>
                <div>NIP. {{ $officialTravel->pegawai_nip ?? '' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
