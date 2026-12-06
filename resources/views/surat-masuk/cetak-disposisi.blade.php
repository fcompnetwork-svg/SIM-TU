<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Disposisi (A5) — {{ $incomingLetter->nomor_agenda }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 8mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 16px 0;
            background: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            font-size: 9pt;
            line-height: 1.3;
        }
        .no-print {
            width: 148mm;
            margin: 0 auto 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 8px 12px;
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
            font-size: 12px;
        }
        .a5-sheet {
            width: 148mm;
            min-height: 205mm;
            margin: 0 auto;
            background: #fff;
            padding: 6mm 7mm;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .a5-sheet {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-logo {
            width: 48px;
            text-align: center;
            vertical-align: middle;
        }
        .kop-logo img {
            width: 42px;
            height: auto;
        }
        .kop-text {
            text-align: center;
            line-height: 1.18;
        }
        .kop-text .l1 { font-size: 8.5pt; font-weight: 700; }
        .kop-text .l2 { font-size: 9pt; font-weight: 700; }
        .kop-text .l4 { font-size: 12pt; font-weight: 800; letter-spacing: 0.3px; margin: 1px 0; }
        .kop-text .l5 { font-size: 6.8pt; }
        .kop-line {
            border-top: 2px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
            margin-top: 4px;
            margin-bottom: 5px;
        }
        .box {
            border: 1.5px solid #000;
        }
        .box-title {
            text-align: center;
            font-size: 12pt;
            font-weight: 700;
            padding: 4px 0;
            border-bottom: 1px solid #000;
            letter-spacing: 0.5px;
        }
        .meta-section {
            padding: 6px 8px;
            border-bottom: 1px solid #000;
        }
        .meta-grid {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }
        .meta-grid td {
            padding: 2px 2px;
            vertical-align: top;
        }
        .lbl { width: 64px; white-space: nowrap; }
        .sep { width: 10px; text-align: center; }
        .val {
            border-bottom: 1px dotted #444;
            padding-bottom: 1px;
        }
        .sifat-row {
            margin-top: 6px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            font-size: 8pt;
        }
        .chk-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .chk-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 13px;
            border: 1px solid #000;
            font-size: 9pt;
            font-weight: 700;
        }
        .perihal-section {
            padding: 6px 8px;
            min-height: 22mm;
            border-bottom: 1px solid #000;
            font-size: 8.5pt;
        }
        .body-section {
            padding: 10px 10px 8px;
            font-size: 8.5pt;
        }
        .cols-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cols-table td {
            width: 50%;
            vertical-align: top;
        }
        .opt-list {
            list-style: none;
            margin: 0;
            padding: 0 0 0 6px;
            line-height: 1.65;
        }
        .opt-list li {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .opt-box {
            display: inline-block;
            width: 11px;
            height: 11px;
            border: 1px solid #000;
            flex-shrink: 0;
        }
        .dots-block {
            margin-top: 12px;
            padding-left: 10px;
            line-height: 1.75;
        }
        .dot-line {
            border-bottom: 1px dotted #444;
            min-height: 15px;
        }
        .catatan-box {
            margin-top: 12px;
            padding-left: 10px;
            min-height: 22mm;
        }
        .ttd-wrap {
            margin-top: 10px;
            display: flex;
            justify-content: flex-end;
        }
        .ttd-box {
            width: 62mm;
            text-align: left;
            font-size: 8.5pt;
        }
        .ttd-space {
            height: 16mm;
        }
    </style>
</head>
<body>
    @php
        $lastDisp = $incomingLetter->dispositions->first();
        $isRahasia = $incomingLetter->sifat === 'Rahasia';
        $isPenting = $incomingLetter->sifat === 'Penting';
    @endphp

    <div class="no-print">
        <span>Format Cetak: <strong>Kertas A5 (148 × 210 mm)</strong></span>
        <button onclick="window.print()" class="btn-print">Cetak Lembar Disposisi (A5)</button>
    </div>

    <div class="a5-sheet">
        <!-- Kop Surat Resmi Baru (2 Logo) -->
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    <img src="{{ asset('images/logo_cilacap.png') }}" alt="Logo Cilacap">
                </td>
                <td class="kop-text">
                    <div class="l1">PEMERINTAH KABUPATEN CILACAP</div>
                    <div class="l2">DINAS PENDIDIKAN DAN KEBUDAYAAN</div>
                    <div class="l4">SMP NEGERI 1 SAMPANG</div>
                    <div class="l5">Jalan Tugu Timur, Nomor 34, Sampang, Sampang, Cilacap, Jawa Tengah, 53273</div>
                    <div class="l5">Telepon 0282-697072 &bull; Laman: www.smp1sampang.sch.id &bull; Pos-el: smp1sampang@gmail.com</div>
                </td>
                <td class="kop-logo">
                    <img src="{{ asset('images/logo_smpn1sampang_kop.png') }}" alt="Logo SMPN 1 Sampang">
                </td>
            </tr>
        </table>
        <div class="kop-line"></div>

        <!-- Kotak Lembar Disposisi -->
        <div class="box">
            <div class="box-title">LEMBAR DISPOSISI</div>

            <div class="meta-section">
                <table class="meta-grid">
                    <tr>
                        <td class="lbl">Surat dari</td>
                        <td class="sep">:</td>
                        <td class="val" style="width: 38%;">{{ $incomingLetter->pengirim }}</td>
                        <td style="width: 10px;"></td>
                        <td class="lbl">Diterima Tgl</td>
                        <td class="sep">:</td>
                        <td class="val">{{ $incomingLetter->tanggal_diterima->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">No.Surat</td>
                        <td class="sep">:</td>
                        <td class="val">{{ $incomingLetter->nomor_surat }}</td>
                        <td></td>
                        <td class="lbl">No.Agenda</td>
                        <td class="sep">:</td>
                        <td class="val">{{ $incomingLetter->nomor_agenda }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Tgl Surat</td>
                        <td class="sep">:</td>
                        <td class="val">{{ $incomingLetter->tanggal_surat->format('d/m/Y') }}</td>
                        <td></td>
                        <td class="lbl">Sifat</td>
                        <td class="sep">:</td>
                        <td class="val">{{ $incomingLetter->sifat }}</td>
                    </tr>
                </table>

                <div class="sifat-row">
                    <span class="chk-item">
                        <span class="chk-box"></span>
                        <span>Sangat Segera</span>
                    </span>
                    <span class="chk-item">
                        <span class="chk-box">{{ $isPenting ? '✓' : '' }}</span>
                        <span>Segera</span>
                    </span>
                    <span class="chk-item">
                        <span class="chk-box">{{ $isRahasia ? '✓' : '' }}</span>
                        <span>Rahasia</span>
                    </span>
                </div>
            </div>

            <div class="perihal-section">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td class="lbl" style="vertical-align: top;">Perihal</td>
                        <td class="sep" style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;">{{ $incomingLetter->perihal }}</td>
                    </tr>
                </table>
            </div>

            <div class="body-section">
                <table class="cols-table">
                    <tr>
                        <td>
                            <ul class="opt-list">
                                <li><span class="opt-box"></span><span>Waka Akademik</span></li>
                                <li><span class="opt-box"></span><span>Waka Non Akademik</span></li>
                                <li><span class="opt-box"></span><span>Waka Sarpras</span></li>
                                <li><span class="opt-box"></span><span>Urusan <span style="border-bottom: 1px dotted #444; display: inline-block; width: 90px;"></span></span></li>
                                <li><span class="opt-box"></span><span>Urusan <span style="border-bottom: 1px dotted #444; display: inline-block; width: 90px;"></span></span></li>
                            </ul>

                            <div class="dots-block">
                                <div>Sdr. <span style="border-bottom: 1px dotted #444; display: inline-block; width: 135px;">{{ $lastDisp?->tujuan_disposisi ?? '' }}</span></div>
                                <div>Sdr. <span style="border-bottom: 1px dotted #444; display: inline-block; width: 135px;"></span></div>
                                <div>Sdr. <span style="border-bottom: 1px dotted #444; display: inline-block; width: 135px;"></span></div>
                            </div>
                        </td>
                        <td>
                            <ul class="opt-list">
                                <li><span class="opt-box"></span><span>Untuk di selesaikan</span></li>
                                <li><span class="opt-box"></span><span>Untuk dikoordinasikan</span></li>
                                <li><span class="opt-box"></span><span>Untuk ditindaklanjuti</span></li>
                                <li><span class="opt-box"></span><span>Ikuti Kegiatan</span></li>
                                <li><span class="opt-box"></span><span>Untuk diketahui/digunakan seperlunya</span></li>
                            </ul>

                            <div class="dots-block">
                                @if($lastDisp?->isi_instruksi)
                                    <div style="font-size: 8pt; line-height: 1.4; border-bottom: 1px dotted #444; padding-bottom: 2px;">
                                        {{ $lastDisp->isi_instruksi }}
                                    </div>
                                @else
                                    <div class="dot-line"></div>
                                    <div class="dot-line"></div>
                                    <div class="dot-line"></div>
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>

                <div class="catatan-box">
                    <span>Catatan :</span>
                    @if($lastDisp?->catatan_tindak_lanjut)
                        <div style="margin-top: 3px; font-size: 8pt;">{{ $lastDisp->catatan_tindak_lanjut }}</div>
                    @endif
                </div>

                <div class="ttd-wrap">
                    <div class="ttd-box">
                        <div>KEPALA SMP NEGERI 1 SAMPANG</div>
                        <div class="ttd-space"></div>
                        <div>Drs. DIRWANTO</div>
                        <div>NIP. 19670512 199512 1 002</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
