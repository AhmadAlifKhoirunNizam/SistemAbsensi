<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Absensi Sekolah</title>
<link rel="stylesheet" href="css/app.css">
<script src="js/app.js"></script>

</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <div class="brand">
        <img src="img/LOGO MI Tengger.jpg" alt="logo" class="brand-img">
        <div class="brand-title">Absensi Sekolah</div>
      </div>

      <div class="sidebar-section">
        <h4>Kelas</h4>
        <div class="class-list" id="class-list">
          <!-- buttons inserted by JS -->
        </div>
      </div>
    </aside>

    <main class="main">
      <header class="main-header">
        <div>
          <h2 id="page-title">Ambil Absensi</h2>
          <p class="muted">Klik dropdown pada kolom status untuk memilih (Hadir / Izin / Sakit / Alfa)</p>
        </div>

        <div class="header-actions">
          <input id="search" placeholder="Cari nama / NIS" class="input-search" />
          <button id="mark-all" class="btn primary">Mark All Hadir</button>
        </div>
      </header>

      <section class="card">
        <table class="attendance-table">
          <thead>
            <tr>
              <th style="width:48px">No.</th>
              <th>Nama</th>
              <th>NIS</th>
              <th>Kelas</th>
              <th style="width:150px">Status</th>
            </tr>
          </thead>
          <tbody id="tbody-students">
            <!-- rows from JS -->
          </tbody>
        </table>

        <div class="card-actions">
          <div></div>
          <div class="action-right">
            <button class="btn">Simpan Draft</button>
            <button class="btn primary">Simpan & Kirim</button>
          </div>
        </div>
      </section>
    </main>
  </div>

@section('content')
<div class="container mt-4">

    {{-- Informasi Kelas --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h3 class="mb-2">{{ $kelas->nama_kelas }}</h3>

            <p class="text-muted mb-1">
                Wali Kelas :
                <strong>{{ $kelas->guru->nama ?? 'Belum ditentukan' }}</strong>
            </p>

            <p class="text-muted">
                Jumlah Siswa :
                <strong>{{ $kelas->getSiswa->count() }}</strong>
            </p>

            <a href="/absensi/kelas/{{ $kelas->id_kelas }}" class="btn btn-success mt-2">
                Absensi Hari Ini
            </a>
        </div>
    </div>

    {{-- Daftar Siswa --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">Daftar Siswa</h4>

            @if ($kelas->getSiswa->count() == 0)
                <p class="text-muted">Belum ada siswa pada kelas ini.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead class="table-success">
                        <tr>
                            <th style="width: 80px;">NIS</th>
                            <th>Nama</th>
                            <th style="width: 80px;">JK</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelas->getSiswa as $siswa)
                            <tr>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->jenis_kelamin }}</td>
                                <td>
                                    <a href="/absensi/siswa/{{ $siswa->nis }}" class="btn btn-primary btn-sm">
                                        Lihat Absensi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

        </div>
    </div>

</div>
@endsection

</body>
</html>
