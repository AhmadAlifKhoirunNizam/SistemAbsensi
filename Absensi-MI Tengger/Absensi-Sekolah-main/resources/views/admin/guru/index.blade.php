<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Guru | Modern Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

   <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        /* Header */
        .navbar-custom {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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
            color: #1e293b;
        }

        .container-fluid {
            max-width: 100%;
        }

        .main-card {
            border-radius: 24px;
            margin: 0 auto;
            width: 100%;
        }

        /* Bikin Tabel Lebih Lega */
        .table td {
            padding: 24px 20px;
        }

        .table thead th {
            padding: 20px;
            background-color: #f8fafc;
        }

        /* Responsive Fixes */
        .table-responsive {
            border-radius: 0 0 24px 24px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Desktop Column Widths */
        @media (min-width: 992px) {
            .table th:nth-child(1), .table td:nth-child(1) { width: 30%; }
            .table th:nth-child(2), .table td:nth-child(2) { width: 25%; }
            .table th:nth-child(3), .table td:nth-child(3) { width: 15%; }
            .table th:nth-child(4), .table td:nth-child(4) { width: 30%; }
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .container-fluid { px: 15px !important; }
            .card-header { flex-direction: column; gap: 15px; text-align: center; }
            .table td { padding: 15px 10px; min-width: 150px; }
            .form-control-custom { width: 100px !important; }
            .btn-action { width: 35px; height: 35px; }
        }

        /* Custom Width buat Kolom Aksi */
        th:last-child, td:last-child {
            min-width: 250px;
        }

        /* Animasi Hover Baris Tabel */
        .table tbody tr:hover {
            background-color: rgba(241, 245, 249, 0.5);
            transform: scale(1.001);
        }

        /* Avatar & Badge */
        .guru-name {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0;
        }
        .role-badge {
            font-size: 0.7rem;
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 700;
            background: #e0f2fe;
            color: #0369a1;
        }
        .no-account-badge {
            font-size: 0.7rem;
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 700;
            background: #fee2e2;
            color: #dc2626;
        }

        /* Input & Button Custom */
        .form-control-custom {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 8px 15px;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .form-control-custom:focus {
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
        }
        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            border: none;
        }
        .btn-reset { background: #fef3c7; color: #d97706; }
        .btn-reset:hover { background: #fde68a; transform: translateY(-2px); }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-delete:hover { background: #fecaca; transform: translateY(-2px); }

        .btn-back {
            background: #ffffff;
            color: #64748b;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-back:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
    </style>
</head>
<body>
<nav class="navbar-custom d-flex justify-content-between align-items-center">
        <a href="#" class="logo-wrapper">
            <img src="{{ asset('img/LOGO MI Tengger.jpg') }}" alt="logo">
            <span>SistemAbsensi</span>
        </a>
</nav>
<div class="container-fluid px-md-5 py-5">
    <div class="main-card">
        <div class="card-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 text-black fw-bold">Manajemen Akun Guru</h4>
        <p class="mb-0 text-black-50 small">Total: {{ count($guruList) }} Guru terdaftar</p>
    </div>
    <a href="{{ route('admin.guru.create', ['from' => 'index']) }}" class="btn btn-light btn-sm fw-bold px-3 py-2 rounded-3 shadow-sm">
        <i class="fas fa-plus-circle me-1 text-primary"></i> Tambah Guru
    </a>
</div>
        
        <div class="card-body p-0">
            @if(session('success'))
                <div class="m-4 alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Identitas Guru</th>
                            <th>Akses Login</th>
                            <th>Role Akun</th>
                            <th class="text-center">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guruList as $guru)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <p class="guru-name">{{ $guru->nama }}</p>
                                        <small class="text-muted">ID Guru: #{{ $guru->id_guru }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($guru->user)
                                    <span class="fw-medium text-slate-700">{{ $guru->user->email }}</span>
                                @else
                                    <span class="no-account-badge"><i class="fas fa-exclamation-triangle me-1"></i> Akun belum dibuat</span>
                                @endif
                            </td>
                            <td>
                                <span class="role-badge">
                                    {{ strtoupper($guru->user->role ?? 'NON-AKTIF') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-3 justify-content-center align-items-center">
                                    @if($guru->user)
                                    <form action="{{ route('admin.guru.reset', $guru->user->id) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <input type="password" name="new_password" class="form-control form-control-custom" placeholder="Sandi baru" style="width: 140px;">
                                        <button type="submit" class="btn-action btn-reset" title="Reset Password" onclick="return confirm('Ganti password guru ini?')">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <form action="{{ route('admin.destroyGuru', $guru->id_guru) }}" method="POST" onsubmit="return confirm('Hapus total data guru & akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Hapus Data">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white border-0 p-4">
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="fas fa-chevron-left me-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>