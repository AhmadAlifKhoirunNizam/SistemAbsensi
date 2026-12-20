<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>DAFTAR HADIR PESERTA DIDIK - {{ $className }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 9pt;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            position: relative;
        }
        .header img {
            height: 50px;
            position: absolute;
            left: 0;
            top: 0;
        }
        .header h1 {
            font-size: 14pt;
            margin: 0;
            text-transform: uppercase;
        }
        .info-row {
            margin-bottom: 10px;
            width: 100%;
        }
        .info-left { float: left; }
        .info-right { float: right; }
        .clearfix { clear: both; }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.main-table th, table.main-table td {
            border: 1px solid black;
            padding: 3px;
            text-align: center;
        }
        table.main-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 8pt;
        }

        /* --- PERBAIKAN FOOTER & TANDA TANGAN --- */
        .footer-section {
            width: 100%;
            margin-top: 20px;
            page-break-inside: avoid; /* Biar gak kepotong beda halaman */
        }
        
        .table-signature {
            width: 100%;
            border: none !important; /* Hapus kotak */
            border-collapse: collapse;
        }
        
        .table-signature td {
            border: none !important; /* Pastikan sel tabel gak ada garis */
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .text-underline {
            text-decoration: underline;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <table class="kop-table" width="100%" style="border-bottom: 3px solid black; margin-bottom: 10px;">
    <tr>
        <td width="15%" style="text-align: center;">
            <img src="{{ public_path('img/LOGO MI Tengger.jpg') }}" style="height: 80px;">
        </td>

        <td width="70%" style="text-align: center;" >
            <div style="font-size: 16pt; font-weight: bold;">
                LEMBAGA PENDIDIKAN ISLAM
            </div>
            <div style="font-size: 18pt; font-weight: bold;">
                MADRASAH IBTIDAIYAH ROUDLOTUT THOLIBIN
            </div>
            <div style="font-size: 12pt;">
                DESA TENGGER KECAMATAN NGASEM KABUPATEN BOJONEGORO
            </div>
            <div style="font-size: 10pt;">
                NPSN : 60718108 | NSM : 111235220223
            </div>
        </td>

        <td width="15%"></td>
    </tr>
</table>

        <div class="judul-daftar-hadir" style="font: size 18px; text-align: center; font-weight:bold;" >REKAP DAFTAR HADIR PESERTA DIDIK</div>

        <div class="info-row">
            <div>Kelas: {{ $className }}</div>
            <div>Tahun Pelajaran: 2025/2026</div>
        </div>


        <table class="main-table">
            <thead>
                <tr>
                    <th rowspan="2" width="3%">No</th>
                    <th rowspan="2" width="20%">NAMA SISWA</th>
                    <th colspan="{{ count($dates) }}">Tanggal</th>
                    <th colspan="4">Absensi</th>
                    <th rowspan="2" width="5%">Jml</th>
                    <th rowspan="2" width="5%">%</th>
                </tr>
                <tr>
                    @foreach($dates as $date)
                        <th width="2%">{{ Carbon\Carbon::parse($date)->format('d') }}</th>
                    @endforeach
                    <th width="2%">H</th>
                    <th width="2%">S</th>
                    <th width="2%">I</th>
                    <th width="2%">A</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align: left; padding-left: 5px;">{{ $data['student_name'] }}</td>
                        @foreach($data['daily_status'] as $status)
                            <td>{{ $status }}</td>
                        @endforeach
                        <td>{{ $data['total_hadir'] }}</td>
                        <td>{{ $data['total_sakit'] }}</td>
                        <td>{{ $data['total_izin'] }}</td>
                        <td>{{ $data['total_alfa'] }}</td>
                        <td>{{ $data['total_hadir'] + $data['total_sakit'] + $data['total_izin'] + $data['total_alfa'] }}</td>
                        <td>{{ $data['percentage'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="font-weight: bold; background-color: #f9f9f9;">
                    <td colspan="2">TOTAL</td>
                    @for($i = 0; $i < count($dates); $i++)
                        <td></td>
                    @endfor
                    <td>{{ $totalHadirKelas }}</td>
                    <td>{{ $totalSakitKelas }}</td>
                    <td>{{ $totalIzinKelas }}</td>
                    <td>{{ $totalAlfaKelas }}</td>
                    <td>{{ $totalHadirKelas + $totalSakitKelas + $totalIzinKelas + $totalAlfaKelas }}</td>
                    <td>{{ $attendancePercentageKelas }}%</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer-section">
            <table class="table-signature">
                <tr>
                    <td style="text-align: left;">
                        <p>Ngasem, {{ $period_end_formatted ?? now()->translatedFormat('d F Y') }}</p>
                        <p>Guru Kelas,</p>
                        <br><br><br><br>
                        <span class="text-underline">{{ $waliKelas }}</span><br>
                        <span>NIP. {{ $nipWaliKelas ?? '-' }}</span>
                    </td>

                    <td style="text-align: right;">
                        <p>Mengetahui,</p>
                        <p><strong>Kepala MI Roudlotut Tholibin</strong></p>
                        <br><br><br><br>
                        <span class="text-underline">M. GHOZALI, S.Ag</span><br>
                        <span>NIP. -</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>