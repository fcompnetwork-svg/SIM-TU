<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas — {{ $officialTravel->nomor_surat_tugas ?? $officialTravel->nomor_sppd }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm 16mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px 0;
            background: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            font-size: 10.5pt;
            line-height: 1.4;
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
            margin: 0 auto;
            background: #fff;
            padding: 12mm 16mm;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .paper { width: 100%; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 70px; text-align: center; vertical-align: middle; }
        .kop-logo img { width: 64px; height: auto; }
        .kop-text { text-align: center; line-height: 1.2; }
        .kop-text .l1 { font-size: 11pt; }
        .kop-text .l2 { font-size: 11.5pt; }
        .kop-text .l3 { font-size: 15pt; font-weight: 700; margin: 2px 0; }
        .kop-text .l4 { font-size: 8.5pt; }
        .kop-line { border-top: 2.5px solid #000; border-bottom: 1px solid #000; height: 2px; margin: 5px 0 12px; }
        .title-wrap { text-align: center; margin-bottom: 16px; }
        .title { font-size: 13pt; font-weight: 700; text-decoration: underline; letter-spacing: 0.5px; }
        .tbl { width: 100%; border-collapse: collapse; }
        .tbl td { vertical-align: top; padding: 2px 0; }
        .menugaskan { text-align: center; font-weight: 700; margin: 14px 0; letter-spacing: 0.5px; }
        .ttd-wrap { margin-top: 24px; display: flex; justify-content: flex-end; }
        .ttd-box { width: 74mm; }
        .ttd-space { height: 18mm; }
    </style>
</head>
<body>
    @php
        $dasar = $officialTravel->dasar_surat ?: 'Surat dari ................ Nomor : ................ Tanggal : ................ Perihal : ................ dengan ini Kepala SMP Negeri 1 Sampang Kabupaten Cilacap.';
    @endphp

    <div class="no-print">
        <span>Pratinjau Cetak Surat Tugas (SPT)</span>
        <button onclick="window.print()" class="btn-print">Cetak Surat Tugas</button>
    </div>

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

        <div class="title-wrap">
            <div class="title">SURAT TUGAS</div>
            <div>NOMOR : {{ $officialTravel->nomor_surat_tugas ?: '000.1.2.3 /       / 15.4.76' }}</div>
        </div>

        <table class="tbl">
            <tr>
                <td style="width: 65px;">Dasar</td>
                <td style="width: 14px;">:</td>
                <td style="text-align: justify;">{{ $dasar }}</td>
            </tr>
        </table>

        <div class="menugaskan">MENUGASKAN :</div>

        <table class="tbl">
            <tr>
                <td style="width: 65px;">Kepada</td>
                <td style="width: 14px;">:</td>
                <td>
                    <table class="tbl">
                        <tr>
                            <td style="width: 105px;">Nama</td>
                            <td style="width: 14px;">:</td>
                            <td style="font-weight: 700;">{{ $officialTravel->pegawai_nama }}</td>
                        </tr>
                        <tr>
                            <td>NIP</td>
                            <td>:</td>
                            <td>{{ $officialTravel->pegawai_nip ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Pangkat/GOL</td>
                            <td>:</td>
                            <td>{{ $officialTravel->pangkat_gol ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Jabatan</td>
                            <td>:</td>
                            <td>{{ $officialTravel->jabatan }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="tbl" style="margin-top: 10px;">
            <tr>
                <td style="width: 65px;">Untuk</td>
                <td style="width: 14px;">:</td>
                <td>
                    <table class="tbl">
                        <tr>
                            <td style="width: 18px;">1.</td>
                            <td>
                                <div style="text-align: justify;">{{ $officialTravel->maksud_perjalanan }}</div>
                                <table class="tbl" style="margin: 6px 0 6px 12px;">
                                    <tr>
                                        <td style="width: 85px;">Hari</td>
                                        <td style="width: 14px;">:</td>
                                        <td>{{ $officialTravel->tanggal_berangkat->translatedFormat('l') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal</td>
                                        <td>:</td>
                                        <td>
                                            {{ $officialTravel->tanggal_berangkat->translatedFormat('d F Y') }}
                                            @if($officialTravel->tanggal_kembali->ne($officialTravel->tanggal_berangkat))
                                                s/d {{ $officialTravel->tanggal_kembali->translatedFormat('d F Y') }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Waktu</td>
                                        <td>:</td>
                                        <td>{{ $officialTravel->waktu_tugas ?: 'Pukul 08.00 WIB s/d Selesai' }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tempat</td>
                                        <td>:</td>
                                        <td>{{ $officialTravel->tempat_tujuan }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Melaporkan hasil setelah selesai melaksanakan tugas kepada Kepala Sekolah.</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="ttd-wrap">
            <div class="ttd-box">
                <div>Dikeluarkan di : S a m p a n g</div>
                <div style="text-decoration: underline;">Pada tanggal : {{ now()->translatedFormat('d F Y') }}</div>
                <div>Kepala SMP Negeri 1 Sampang,</div>
                <div class="ttd-space"></div>
                <div style="font-weight: 700; text-decoration: underline;">Drs.DIRWANTO</div>
                <div>Pembina Utama Muda</div>
                <div>NIP. 19670512 199512 1 002</div>
            </div>
        </div>
    </div>
</body>
</html>
