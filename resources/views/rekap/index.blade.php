<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generate Rekap Kehadiran</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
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
            <h1>Rekap Kehadiran Siswa</h1>
        </div>

        <form action="{{ route('rekap.show') }}" method="GET" class="card">
            <div class="login-input-group">
                <label for="class_id">Pilih Kelas:</label>
                <select name="class_id" id="class_id" class="login-input-box" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $kelas)
                        <option value="{{ $kelas->id }}">{{ $kelas->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="login-input-group">
                <label for="start_date">Tanggal Mulai:</label>
                <input type="date" name="start_date" id="start_date" class="login-input-box" required>
            </div>
            <div class="login-input-group">
                <label for="end_date">Tanggal Akhir:</label>
                <input type="date" name="end_date" id="end_date" class="login-input-box" required>
            </div>
            <button type="submit" class="login-btn primary">Tampilkan Rekap</button>
        </form>
    </div>
</body>
</html>