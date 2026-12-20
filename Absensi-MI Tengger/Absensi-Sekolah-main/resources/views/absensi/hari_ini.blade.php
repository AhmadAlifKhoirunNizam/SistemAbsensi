<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Hari Ini - {{ $kelas->nama_kelas }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> {{-- Pastikan path CSS sesuai --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 100%;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .header h1 {
            margin: 0;
            font-size: 1.5rem;
        }
        .date-info {
            text-align: right;
        }
        .date-info p {
            margin: 0;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        th {
            background-color: #f1f3f5;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .status-hadir {
            color: #28a745;
            font-weight: bold;
        }
        .status-sakit {
            color: #ffc107;
            font-weight: bold;
        }
        .status-izin {
            color: #17a2b8;
            font-weight: bold;
        }
        .status-alfa {
            color: #dc3545;
            font-weight: bold;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-warning {
            background-color: #ffc107;
            color: black;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .btn-sm {
            padding: 4px 8px;
            font-size: 0.8rem;
        }
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Absensi Hari Ini</h1>
                <p>Kelas: <strong>{{ $kelas->nama_kelas }}</strong></p>
            </div>
            <div class="date-info">
                <p>Tanggal: {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                <p>Waktu: {{ \Carbon\Carbon::now()->format('H:i:s') }}</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Status Kehadiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kelas->getSiswa as $index => $siswa)
                        @php
                            // Cari apakah ada data absensi untuk siswa ini hari ini
                            $absensiHariIni = $siswa->getAbsensi->firstWhere('tanggal', \Carbon\Carbon::today()->format('Y-m-d'));
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>
                                @if($absensiHariIni)
                                    <span class="status-{{ strtolower($absensiHariIni->status) }}">
                                        {{ $absensiHariIni->status }}
                                    </span>
                                @else
                                    <span class="status-alfa">Alfa</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if($absensiHariIni)
                                        <form action="{{ route('absensi.update', $siswa->nis) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-control" style="width: auto; display: inline-block;">
                                                <option value="Hadir" {{ $absensiHariIni->status === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                                <option value="Sakit" {{ $absensiHariIni->status === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                                <option value="Izin" {{ $absensiHariIni->status === 'Izin' ? 'selected' : '' }}>Izin</option>
                                                <option value="Alfa" {{ $absensiHariIni->status === 'Alfa' ? 'selected' : '' }}>Alfa</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                                        </form>
                                        <form action="{{ route('absensi.destroy', $siswa->nis) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data absensi siswa ini?')">Hapus</button>
                                        </form>
                                    @else
                                        <form action="{{ route('absensi.store') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="nis" value="{{ $siswa->nis }}">
                                            <input type="hidden" name="tanggal" value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                                            <select name="status" class="form-control" style="width: auto; display: inline-block;">
                                                <option value="Hadir">Hadir</option>
                                                <option value="Sakit">Sakit</option>
                                                <option value="Izin">Izin</option>
                                                <option value="Alfa">Alfa</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada siswa di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('kelas.show', $kelas->id_kelas) }}" class="btn btn-primary">Kembali ke Detail Kelas</a>
        </div>
    </div>
</body>
</html>