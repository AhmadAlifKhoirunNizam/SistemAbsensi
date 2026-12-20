<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Rekap Kehadiran - {{ $className }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="kelas-page">
        <header class="kelas-header">
            <div class="logo">
                <img src="{{ asset('img/LOGO MI Tengger.jpg') }}" alt="logo" />
                <span>SistemAbsensi</span>
            </div>
            <div class="logout">
                <span><a href="{{ route('logout') }}">Logout</a></span>
            </div>
        </header>

        <div class="kelas-title">
            <h1>Rekap Kehadiran Kelas {{ $className }}</h1>
            <p>Periode: {{ $period }}</p>
            <a href="{{ route('rekap.download', ['classId' => request('class_id'), 'startDate' => request('start_date'), 'endDate' => request('end_date')]) }}" class="btn primary">Unduh PDF</a>
        </div>

        <div class="card">
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Total Kehadiran</th>
                        <th>Hadir</th>
                        <th>Persentase Kehadiran (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $data)
                        <tr>
                            <td>{{ $data['student_name'] }}</td>
                            <td>{{ $data['total_presences'] }}</td>
                            <td>{{ $data['present_count'] }}</td>
                            <td>{{ $data['percentage'] }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Tidak ada data kehadiran untuk periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>