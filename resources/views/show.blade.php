<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Absensi Kelas - {{ $kelas->nama_kelas }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --danger: #dc2626;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-body); 
            color: var(--text-main);
        }

        .navbar-custom {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-wrapper img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
        }

        .logo-wrapper span {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-main);
        }

        .custom-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        /* Styling Tombol Baru */
        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-outline-custom {
            border: 1px solid #e2e8f0;
            background: white;
            color: var(--text-main);
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-outline-custom:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: var(--text-main);
        }

        /* Tombol Ganti Guru */
        .btn-change-guru {
    background: #eef2ff;
    color: var(--primary);
    border: 1px solid #e0e7ff;
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    cursor: pointer; /* Pastiin kursor pointer */
}

.btn-change-guru:hover {
    background: var(--primary);
    color: white;
}

/* EFEK BLUR PREMIUM */
.modal-backdrop.show {
    backdrop-filter: blur(8px);
    background-color: rgba(0, 0, 0, 0.3);
}

.modal.fade .modal-dialog {
    transition: transform 0.2s ease-out;
    transform: scale(0.9);
}

.modal.show .modal-dialog {
    transform: scale(1);
}

        /* Tombol Kosongkan Kelas */
        .btn-danger-soft {
            background: #fff1f2;
            color: var(--danger);
            border: 1px solid #fecdd3;
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .btn-danger-soft:hover {
            background: var(--danger);
            color: white;
        }

        .btn-logout {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Tombol Import Excel ala Ganti Guru (Nuansa Hijau) */
        .btn-excel {
            background: #ecfdf5; /* Hijau sangat muda */
            color: #059669;      /* Hijau Excel tajam */
            border: 1px solid #d1fae5;
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-excel:hover {
            background: #059669;
            color: white;
            border-color: #059669;
        }

        /* Table Style */
        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table td {
            background: white;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
            padding: 16px 12px;
            vertical-align: middle;
        }
        
        .table td:first-child { border-left: 1px solid #f1f5f9; border-radius: 12px 0 0 12px; }
        .table td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 12px 12px 0; }
    </style>
</head>

<body>

<nav class="navbar-custom">
    <a href="{{ route('dashboard') }}" class="logo-wrapper">
        <img src="{{ asset('img/LOGO MI Tengger.jpg') }}" alt="logo">
        <span>SistemAbsensi</span>
    </a>

    <div class="d-flex align-items-center gap-2">
        @if(auth()->user()->role == 'admin')
            <a href="{{ route('dashboard') }}" class="btn-outline-custom">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Keluar</button>
        </form>
    </div>
</nav>

<div class="container py-5">
    
    <div class="custom-card">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold mb-1">{{ $kelas->nama_kelas }}</h2>
            <div class="d-flex align-items-center gap-2 mb-2">
                <p class="text-muted mb-0">Wali Kelas: <span class="fw-semibold text-dark">{{ $kelas->getWaliKelas->nama ?? 'Belum ditentukan' }}</span></p>
                
                @if(auth()->user()->role == 'admin')
                    {{-- Ganti <a> jadi <button> buat pemicu Modal --}}
                    <button type="button" class="btn-change-guru" data-bs-toggle="modal" data-bs-target="#modalGantiWali">
                        <i class="fas fa-edit me-1"></i> Ganti
                    </button>
                @endif
            </div>
            <p class="text-muted small">Total Siswa: {{ $kelas->getSiswa->count() }} orang</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="{{ route('absensi.hari_ini', $kelas->id_kelas) }}" class="btn btn-primary me-2">
                <i class="fas fa-calendar-check me-2"></i>Absensi Hari Ini
            </a>
            <a href="{{ route('kelas.rekap.download', $kelas->id_kelas) }}" class="btn-outline-custom" target="_blank">
                <i class="fas fa-download"></i> Rekap
            </a>
        </div>
    </div>
</div>

<div class="modal fade" id="modalGantiWali" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold mt-2 ms-2">Ganti Wali Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('guru.update_kelas', $kelas->id_kelas) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body py-4 px-4">
                    <label class="form-label text-muted small fw-bold">PILIH WALI KELAS BARU</label>
                    <select name="id_guru" class="form-select form-select-lg" style="border-radius: 12px; font-size: 1rem; border: 1px solid #e0e7ff;">
                        @foreach($guruList as $guru)
                            <option value="{{ $guru->id_guru }}"
                            {{ $kelas->id_guru == $guru->id_guru ? 'selected' : '' }}>
                            {{ $guru->nama }} (NIP: {{ $guru->nip ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" style="border-radius: 10px; font-weight: 600;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="custom-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0">Daftar Siswa</h5>
            <div class="d-flex gap-2">
                @if(auth()->user()->role == 'admin')
                    <a href="{{ route('siswa.download_template') }}" class="btn-outline-custom">
                        <i class="fas fa-download"></i> Template Excel
                    </a>
                    <a href="{{ route('siswa.import.form', $kelas->id_kelas) }}" class="btn-excel">
                        <i class="fas fa-file-import"></i> Import Excel
                    </a>
                    <a href="{{ route('siswa.create', ['kelas_id' => $kelas->id_kelas]) }}" class="btn btn-primary btn-sm px-3">
                        <i class="fas fa-plus me-1"></i> Tambah Siswa
                    </a>
                @endif
            </div>
        </div>

        @if ($kelas->getSiswa->count() == 0)
            <div class="text-center py-5">
                <i class="fas fa-users-slash fa-3x text-light mb-3"></i>
                <p class="text-muted">Belum ada siswa pada kelas ini.</p>
            </div>
        @else
            <form action="{{ route('absensi.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tanggal" value="{{ now()->format('Y-m-d') }}">

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr class="text-muted small uppercase">
                                <th class="ps-3">NIS</th>
                                <th>Nama Lengkap</th>
                                <th>L/P</th>
                                <th>Status Kehadiran</th>
                                @if(auth()->user()->role == 'admin') <th class="text-center">Aksi</th> @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kelas->getSiswa as $siswa)
                            @php $absensiHariIni = $siswa->getAbsensi->firstWhere('tanggal', now()->format('Y-m-d')); @endphp
                            <tr>
                                <td class="fw-bold ps-3">{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td><span class="badge bg-light text-dark">{{ $siswa->jenis_kelamin }}</span></td>
                                <td style="width: 220px;">
                                    <select name="status[{{ $siswa->nis }}]" class="form-select" required>
                                        <option value="">Pilih</option>
                                        <option value="Hadir" {{ $absensiHariIni?->status=='Hadir'?'selected':'' }}>Hadir</option>
                                        <option value="Izin" {{ $absensiHariIni?->status=='Izin'?'selected':'' }}>Izin</option>
                                        <option value="Sakit" {{ $absensiHariIni?->status=='Sakit'?'selected':'' }}>Sakit</option>
                                        <option value="Alfa" {{ $absensiHariIni?->status=='Alfa'?'selected':'' }}>Alfa</option>
                                    </select>
                                </td>
                                @if(auth()->user()->role == 'admin')
                                <td class="text-center">
                                    <button type="button" class="btn btn-link text-danger p-0" 
                                            onclick="if(confirm('Hapus siswa ini?')) document.getElementById('hapus-{{ $siswa->nis }}').submit();">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center">
                    @if(auth()->user()->role == 'admin')
                        <button type="button" class="btn-danger-soft" 
                                onclick="if(confirm('Yakin ingin menghapus SEMUA siswa?')) document.getElementById('hapus-semua').submit();">
                            <i class="fas fa-trash-alt me-1"></i> Kosongkan Kelas
                        </button>
                    @else
                        <div></div>
                    @endif
                    
                    <button type="submit" class="btn btn-primary px-5 shadow-sm">
                        <i class="fas fa-save me-2"></i> Simpan Absensi
                    </button>
                </div>
            </form>

            {{-- Hidden Forms --}}
            <form id="hapus-semua" action="{{ route('kelas.deleteAllSiswa', $kelas->id_kelas) }}" method="POST" style="display:none;">
                @csrf @method('DELETE')
            </form>
            @foreach ($kelas->getSiswa as $siswa)
                <form id="hapus-{{ $siswa->nis }}" action="{{ route('siswa.destroy', $siswa->nis) }}" method="POST" style="display:none;">
                    @csrf @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>