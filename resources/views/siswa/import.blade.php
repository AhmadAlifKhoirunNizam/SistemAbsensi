<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Import Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .container-main {
            max-width: 600px;
            margin: 60px auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .page-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
        }

        .info-box {
            background-color: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #075985;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .info-box ul {
            padding-left: 18px;
            margin: 8px 0 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.1);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #7f1d1d;
            border: 1px solid #fecaca;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
        }

        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }
    </style>
</head>

<body>

<div class="container-main">
    <h2 class="page-title">Import Siswa dari Excel</h2>
    <p class="page-subtitle">
        Silakan unggah file Excel untuk menambahkan data siswa ke dalam kelas.
    </p>

    <div class="info-box">
        <strong>Catatan:</strong>
        <ul>
            <li>File harus berupa <strong>.xls</strong> atau <strong>.xlsx</strong></li>
            <li>Format kolom: <strong>NIS, Nama, Jenis Kelamin, ID Kelas</strong></li>
            <li>Contoh: <code>123456789, Budi Santoso, Laki-laki, 1</code></li>
        </ul>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('siswa.import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="file">Pilih File Excel</label>
            <input type="file" name="file" id="file" class="form-control" required accept=".xls,.xlsx">
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="id_kelas" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach ($kelasList as $k)
                    <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="action-buttons">
            <button type="submit" class="btn btn-primary">
                Import Siswa
            </button>
            <a href="{{ route('kelas.show', $kelasId) }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

</body>
</html>
