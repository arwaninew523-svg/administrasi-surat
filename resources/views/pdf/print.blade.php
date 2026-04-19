<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    @php
        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $tanggal = \Carbon\Carbon::parse($surat->created_at);
        
        // Logika nomor surat sesuai format lama kamu
        $nomorFull = '0828/' . str_pad($surat->id, 2, '0', STR_PAD_LEFT) . '/' . 
                     \Illuminate\Support\Str::before($surat->kategori, '-') . '/' . 
                     $tanggal->isoFormat('DD.MM.YY') . '/071.095/' . 
                     $bulanRomawi[(int)$tanggal->format('m')] . '/' . 
                     $tanggal->isoFormat('Y');
    @endphp
    <title>{{ $surat->namasurat }}</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
            color: #000;
        }
        .kop {
            text-align: center;
            margin-top: 10px;
        }
        .kop img {
            width: 100%;
            max-width: 749px;
            height: auto;
        }
        .hal {
            width: 85%;
            margin: 20px auto 10px auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            vertical-align: top;
            padding: 2px 0;
        }
        .label { width: 60px; }
        .colon { width: 10px; }
        
        .isisurat {
            width: 85%;
            margin: 20px auto;
            text-align: justify;
            line-height: 1.5;
        }
        .paragraf {
            text-indent: 45px;
            margin-bottom: 12px;
        }
        .ttd-container {
            width: 85%;
            margin: 40px auto;
        }
        .ttd-table {
            float: right;
            width: 300px;
            text-align: left;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: left;
        }
        .footer-images {
            margin-left: 25px;
            margin-bottom: 10px;
        }
        .footer img.main-footer {
            width: 100%;
            height: auto;
        }
        .footer img.ttd-elektronik-bg {
            width: 50%;
            height: auto;
            margin-left: 20px;
            display: block;
        }
        /* Style untuk barcode agar tidak berantakan di PDF */
        .barcode-box {
            margin-top: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="kop">
        <img src="{{ public_path('galery/ibrahimy/header.png') }}" alt="Kop Surat">
    </div>

    <div class="hal">
        <table>
            <tr>
                <td class="label">Nomor</td>
                <td class="colon">:</td>
                <td>{{ $nomorFull }}</td>
                <td style="text-align: right;">Sukorejo, {{ $tanggal->isoFormat('D MMMM Y') }}</td>
            </tr>
            <tr>
                <td class="label">Lamp</td>
                <td class="colon">:</td>
                <td>{{ $surat->lampiran ?? '-' }}</td>
                <td></td>
            </tr>
            <tr>
                <td class="label">Hal</td>
                <td class="colon">:</td>
                <td style="font-weight: bold;">{{ $surat->namasurat }}</td>
                <td></td>
            </tr>
        </table>
    </div>

    <div class="hal" style="margin-top: 20px;">
        Kepada Yth.<br>
        <strong>{{ $surat->tujuan_nama }}</strong><br>
        {{ $surat->tujuan_jabatan }}<br>
        di {{ $surat->tempat }}
    </div>
    


    <div class="isisurat">
        <!-- salam pembuka begin -->
        <div class="text-sm text-gray-600 space-y-1">
            <p class="italic font-semibold text-gray-800">Assalâmu’alaikum Warahmatullâhi Wabarakâtuh.</p>
            <p>Salam Silaturrahim, semoga kita semua selalu dalam lindungan...</p>
        </div>
        <!-- salam pembuka end -->
        @if(is_array($surat->isi_paragraf))
            @foreach($surat->isi_paragraf as $p)
                <div class="paragraf">
                    {{ $p['teks'] ?? $p }}
                </div>
            @endforeach
        @else
            <div class="paragraf">{{ $surat->isi_paragraf }}</div>
        @endif

         <!-- salam penutup begin:: -->
        <div class="text-sm text-gray-600 space-y-1 border-t pt-6">
            <p>Demikian permohonan kami... Jazâ kumullâhu ahsanal jazâ’.</p>
            <p class="italic font-semibold text-gray-800">Wassalâmu’alaikum Warahmatullâhi Wabarakâtuh.</p>
        </div>
        <!-- salam penutup end:: -->
    </div>
   


    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td>Kepala Perpustakaan,</td>
            </tr>
            <tr>
                <td style="height: 20px;"></td>
            </tr>
            <tr>
                <td>
                    @if($surat->status === 'approved')
                        <table>
                            <tr>
                                <td style="width: 70px;">
                                    <div style="text-align: center; margin-top: 20px;">
                                    <p style="font-size: 10px;">Verifikasi Dokumen:</p>
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url('/administrasi/surat-keluar/print/' . $surat->id)) }}" 
                                        alt="QR Code Surat" 
                                        style="width: 80px; height: 80px;">
                                    </div>
                                </td>
                                <td style="vertical-align: middle;">
                                    <img src="{{ public_path('galery/ibrahimy/ttdelektronik.png') }}" style="width: 120px; height: auto; margin-left: 10px;">
                                </td>
                            </tr>
                        </table>
                    @else
                        <div style="height: 80px;"></div>
                    @endif
                </td>
            </tr>
            <tr>
                <td style="font-weight: bold; text-decoration: underline;">
                    Muhammad Ali Ridla, M.Kom.
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <div class="footer-images">
            <img src="{{ public_path('galery/ibrahimy/ttdelektronik1.png') }}" class="ttd-elektronik-bg">
        </div>
        <img src="{{ public_path('galery/ibrahimy/footer.png') }}" class="main-footer">
    </div>
</body>
</html>